<template>
  <div class="mb-4">
    <div class="row form-group items-center">
      <div class="col-12">
        <div class="text-right relative">
          <input
            v-model="filter.search.value"
            autocomplete="off"
            class="form-control w-full box mr-2"
            placeholder="Быстрый поиск по наименованию сделки, компании, ИНН, КПП"
            type="text"
            @input="filterOnChange"
            @click="isShow = !isShow"
          >
          <i
            v-show="!!filter.search.value"
            class="pi pi-times absolute"
            @click="filterSearchClear"
          />
          <template v-if="isShow">
            <div class="filter-content box mt-2 p-6 text-left">
              <button class="pi pi-times filter-closed" v-tooltip="'Закрыть'" @click="isShow = false"/>
              <div class="grid grid-cols-2 gap-8">
                <div class="col-span-1">
                  <deals-filter-section title="Сделка" :filter="dealFilter" @change="filterOnChange"/>
                </div>
                <div class="col-span-1">
                  <deals-filter-section title="Компания" :filter="companyFilter" @change="filterOnChange"/>
                  <deals-filter-section title="Задачи" :filter="tasksFilter" class="mt-2" @change="filterOnChange"/>
                </div>
              </div>
            </div>
            <div class="filter-wrapper" @click="isShow = false"></div>
          </template>
        </div>
      </div>
      <div class="col-6 mt-2">
        <yo-select
          v-model="filter.board.value"
          :list="filter.board.options"
          option-key="label"
          value-key="value"
          @change="filterOnChange"
          selectClass="form-control-sm"
        />
      </div>
      <div class="col-6 mt-2">
        <div class="flex justify-end items-center gap-2">
          <user-multi-select
            v-model="filter.managers.value"
            :options="userGroupByDepartment"
            @input="filterOnChange"
          />
          <date-range
            v-model="filter.createdAt.value"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            @input="filterOnChange"
            position-from="right"
            position-to="right"
          />
        </div>
      </div>
    </div>
  </div>
</template>
<script>

import DateRange from "@app/components/_ui/DateRange.vue";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import MultiSelect from "@/js/api/components/MultiSelect.vue";
import moment from "moment/moment";
import ApiUserService from "@/js/api/UserService";
import {forget, objectStorage, remember} from "@/js/api/utils/storage";
import {DealClientType, DealProductType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import YoSelect from "@/js/api/components/YoSelect.vue";
import CrmService from "@/js/api/CRM/CrmService";
import CurrencyRange from "@app/components/_ui/CurrencyRange.vue";
import DealsFilterSection from "@app/modules/CRM/Deals/DealList/DealsFilterSection.vue";
import {TaskStatus} from "@/js/api/Enums/EnumList";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import _ from "lodash";
import {mapActions, mapGetters} from "vuex";

export default {
  name: "DealsFilter",
  components: {DealsFilterSection, CurrencyRange, YoSelect, UserMultiSelect, DateRange, MultiSelect},
  async mounted() {
    this.$loader.show()
    Promise.all([
      this.loadBoards(),
      this.loadStates(),
      this.loadEmployees(),
      this.loadDepartments(),
      this.loadManagers(),
      this.loadCurators(),
    ]).then(async () => {
      this.$loader.hide()
      this.init()
    })
  },
  computed: {
    ...mapGetters({
      boards: 'list/boards',
      boardStates: 'list/boardStates',
      userEmployees: 'list/userEmployees',
      userCurators: 'list/userCurators',
      departments: 'list/departments',
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    query() {
      return this.$route.query
    },
    params() {
      return this.$route.params
    },
    hasQuery() {
      return Object.values(this.query).length !== 0
    },
    dealFilter() {
      return Object.values(this.filter).filter(item => item.section === 'deal')
    },
    companyFilter() {
      return Object.values(this.filter).filter(item => item.section === 'company')
    },
    tasksFilter() {
      return Object.values(this.filter).filter(item => item.section === 'tasks')
    },
    prepareFilter() {
      const filter = {};
      Object.keys(this.filter).filter(key => {
        return this.filter[key].type === 'UserMultiSelect'
          || (this.filter[key].type === 'DateRange' && (this.filter[key].value.from || this.filter[key].value.to))
          || (this.filter[key].type === 'CurrencyRange' && (this.filter[key].value.from || this.filter[key].value.to))
          || (this.filter[key].type === 'MultiSelect' && this.filter[key].value && this.filter[key].value.length > 0)
          || (this.filter[key].type === 'String' && this.filter[key].value)
          || (this.filter[key].type === 'Select' && this.filter[key].value)
      }).forEach(key => {
        if (this.filter[key].type === 'MultiSelect') {
          filter[key] = this.filter[key].value.map(item => item.value)
        } else {
          filter[key] = this.filter[key].value
        }
      })
      return filter
    },
    statePaid() {
      return this.boardStates.find(state => state.name === 'PAID');
    },
  },
  data() {
    const defaultFilter = {
      search: {
        value: null,
        type: 'String',
        section: 'main',
      },
      managers: {
        value: {type: 'all', selected: []},
        type: 'UserMultiSelect',
        options: [],
        section: 'main',
      },
      createdAt: {
        value: {from: null, to: null},
        type: 'DateRange',
        section: 'main',
      },
      board: {value: null, type: 'Select', options: [], section: 'main', label: 'Доски'},
      title: {value: null, type: 'String', section: 'deal', label: 'Наименование сделки'},
      states: {value: [], type: 'MultiSelect', options: [], section: 'deal', label: 'Статусы'},
      statesNot: {value: [], type: 'MultiSelect', options: [], section: 'deal', label: 'Все статусы, кроме'},
      departments: {value: [], type: 'MultiSelect', options: [], section: 'deal', label: 'Отдел'},
      clientTypes: {
        value: [],
        type: 'MultiSelect',
        options: Object.values(DealClientType).map(item => {
          return {label: item.title, value: item.id};
        }),
        section: 'deal',
        label: 'Тип клиента'
      },
      productTypes: {
        value: [],
        type: 'MultiSelect',
        options: Object.values(DealProductType).map(item => {
          return {label: item.title, value: item.id};
        }),
        section: 'deal',
        label: 'Тип продукта'
      },
      sourceTypes: {
        value: [],
        type: 'MultiSelect',
        options: Object.values(DealSourceType).map(item => {
          return {label: item.title, value: item.id};
        }),
        section: 'deal',
        label: 'Источник'
      },
      sourceChannels: {
        value: [],
        type: 'MultiSelect',
        options: Object.values(DealSourceChannel).map(item => {
          return {label: item.title, value: item.id};
        }),
        section: 'deal',
        label: 'Канал источника'
      },
      budgetCompany: {
        value: {from: null, to: null},
        type: 'CurrencyRange',
        section: 'deal',
        label: 'бюджет компании',
      },
      sum: {
        value: {from: null, to: null},
        type: 'CurrencyRange',
        section: 'deal',
        label: 'сумма',
      },
      paidFor: {
        value: {from: null, to: null},
        type: 'DateRange',
        section: 'deal',
        label: 'сделка оплачена',
      },
      isBudgetPaidFor: {
        value: null,
        type: 'MultiSelect',
        section: 'deal',
        label: 'Ананас оплачен?',
        options: [
          {label: 'Оплачен', value: 'true'},
          {label: 'Не оплачен', value: 'false'},
        ],
      },
      budgetPaidFor: {
        value: {from: null, to: null},
        type: 'DateRange',
        section: 'deal',
        label: 'ананас оплачен',
      },
      companyInn: {value: null, type: 'String', section: 'company', label: 'ИНН'},
      companyOgrn: {value: null, type: 'String', section: 'company', label: 'ОГРН'},
      companyName: {value: null, type: 'String', section: 'company', label: 'Наименование'},
      tasksCreatedAt: {
        value: {from: null, to: null},
        type: 'DateRange',
        section: 'tasks',
        label: 'создана'
      },
      tasksClosedAt: {
        value: {from: null, to: null},
        type: 'DateRange',
        section: 'tasks',
        label: 'закрыта'
      },
      tasksAuthor: {
        value: [],
        type: 'MultiSelect',
        options: [],
        section: 'tasks',
        label: 'Автор'
      },
      tasksResponsible: {
        value: [],
        type: 'MultiSelect',
        options: [],
        section: 'tasks',
        label: 'Исполнитель'
      },
      tasksCurator: {
        value: [],
        type: 'MultiSelect',
        options: [],
        section: 'tasks',
        label: 'Куратор'
      },
      tasksStatuses: {
        value: [],
        type: 'MultiSelect',
        options: Object.values(TaskStatus).map(item => {
          return {label: item.title, value: item.id};
        }),
        section: 'tasks',
        label: 'Статусы'
      },
    }
    return {
      defaultFilter,
      filter: _.cloneDeep(defaultFilter),
      isShow: false,
    }
  },
  methods: {
    init() {
      this.setFilterByParams();
      this.hasQuery
        ? this.setFilterByQuery()
        : this.setFilterByStorage()
      this.filterOnChange()
    },
    setFilterByParams() {
      const filter = { ...this.filter }
      filter.board.value = this.params.board ?? null;
      this.filter = {...filter}
    },
    setFilterByStorage() {
      let filter = _.cloneDeep(this.filter)
      filter = {
        ...filter,
        managers: { ...filter.managers, value: {type: 'my', selected: []}},
        statesNot: {
          ...filter.statesNot,
          value: [{label: this.statePaid.title, value: this.statePaid.name}]
        },
      }
      const values = objectStorage('crm.deals.filter2');
      Object.keys(values).forEach(key => {
        if (filter[key].type === 'MultiSelect') {
          filter[key].value = filter[key].options.filter(option => values[key].includes(option.value))
        } else {
          filter[key].value = values[key]
        }
      })
      this.filter = { ...filter, search: {value: null, type: 'String', section: 'main',} }
    },
    setFilterByQuery() {
      const filter = { ...this.filter }
      Object.keys(this.query).filter(key => !!this.filter[key]).forEach(key => {
        filter[key].value = this.query[key];
        if (this.filter[key].type === 'DateRange') {
          const options = this.query[key].split(';')
          filter[key].value = {
            from: options[0] ?? null,
            to: options[1] ?? null
          }
        } else if (this.filter[key].type === 'CurrencyRange') {
          const options = this.query[key].split(';')
          filter[key].value = {
            from: options[0] ?? null,
            to: options[1] ?? null
          }
        } else if (this.filter[key].type === 'UserMultiSelect') {
          filter[key].value = {
            type: 'list',
            selected: this.query[key].split(','),
          }
        } else if (this.filter[key].type === 'MultiSelect') {
          const options = this.query[key].split(',')
          filter[key].value = this.filter[key].options.filter(option => options.includes(option.value))
        }
      });
      this.filter = {...filter}
    },
    filterOnChange() {
      remember('crm.deals.filter2', this.prepareFilter)
      remember('crm.deals.filter', this.prepareFilter)
      this.$emit('change', this.prepareFilter)
    },
    filterSearchClear() {
      this.filter = { ...this.filter, search: {...this.filter.search, value: null }}
      this.filterOnChange()
    },
    clear() {
      forget('crm.deals.filter2')
      forget('crm.deals.filter')
      if (this.hasQuery) {
        this.$router.push({name: 'crm-deals'})
      }
      this.filter = _.cloneDeep(this.defaultFilter)
      this.setFilterByStorage()
      this.filterOnChange()
    },
    async loadBoards() {
      await this.$store.dispatch('list/loadBoards')
      let options = this.boards.map(board => {
        return {label: board.title, value: board.id};
      })
      options.push({label: 'Все доски', value: null})
      this.filter.board = { ...this.filter.board, options }
      this.defaultFilter.board = { ...this.defaultFilter.board, options }
    },
    async loadStates() {
      await this.$store.dispatch('list/loadBoardStates')
      const options = this.boardStates.map(item => {
        return {label: item.title, value: item.name};
      });
      this.filter.states = { ...this.filter.states, options }
      this.filter.statesNot = { ...this.filter.statesNot, options }
      this.defaultFilter.states = { ...this.defaultFilter.states, options }
      this.defaultFilter.statesNot = { ...this.defaultFilter.statesNot, options }
    },
    async loadEmployees() {
      await this.$store.dispatch('list/loadUserEmployees')
      const options = this.userEmployees.map(item => {
        return {label: item.fio, value: item.id};
      })
      this.filter.tasksAuthor = { ...this.filter.tasksAuthor, options }
      this.filter.tasksResponsible = { ...this.filter.tasksResponsible, options }
      this.defaultFilter.tasksAuthor = { ...this.defaultFilter.tasksAuthor, options }
      this.defaultFilter.tasksResponsible = { ...this.defaultFilter.tasksResponsible, options }
    },
    async loadDepartments() {
      await this.$store.dispatch('list/loadDepartments')
      const options = this.departments.map(item => {
        return {label: item.title, value: item.id};
      })
      this.filter.departments = { ...this.filter.departments, options }
      this.defaultFilter.departments = { ...this.defaultFilter.departments, options }
    },
    async loadManagers() {
      this.filter.managers = { ...this.filter.managers, options: this.userGroupByDepartment }
      this.defaultFilter.managers = { ...this.defaultFilter.managers, options: this.userGroupByDepartment }
    },
    async loadCurators() {
      await this.$store.dispatch('list/loadUserCurators')
      const options = this.userCurators.map(item => {
        return {label: item.fio, value: item.id};
      })
      this.filter.tasksCurator = { ...this.filter.tasksCurator, options }
      this.defaultFilter.tasksCurator = { ...this.defaultFilter.tasksCurator, options }
    },
  },
  watch: {
    query: {
      deep: true,
      handler() {
        this.setFilterByQuery()
        this.filterOnChange()
      }
    },
    params: {
      deep: true,
      handler() {
        this.setFilterByParams()
        this.filterOnChange()
      }
    }
  }
}
</script>

<style scoped lang="scss">
.form-control {
  font-family: 'Inter', sans-serif;
  font-size: 0.95rem;
  padding: 0.5rem 1rem;
  border-radius: 12px;
  border: 1px solid #ddd;
  background-color: #fff;
  color: #1a1a1a;
  box-shadow: 0 1px 2px rgba(0, 0, 0, 0.03);

  &:focus {
    border-color: #4caf50;
    outline: none;
  }
}

.pi-times {
  top: 50%;
  right: 16px;
  margin-top: -9px;
  cursor: pointer;
  color: #999;

  &.disabled {
    opacity: 0.5;
    cursor: default;
  }
}

.filter-wrapper {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgba(0, 0, 0, 0.1);
  z-index: 1111;
}

.filter-content {
  position: absolute;
  background-color: #f8f9fb;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  padding: 1.5rem;
  max-width: calc(90vw);
  min-width: 300px;
  z-index: 1112;
}

.filter-closed {
  position: absolute;
  top: -28px;
  right: -28px;
  cursor: pointer;
  width: 32px;
  height: 32px;
  z-index: 10;
  border-radius: 50%;
  transition: opacity 0.1s ease-out;
  color: #fff;

  &:hover {
    opacity: 0.5;
  }
}

</style>

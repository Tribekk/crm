<template>
  <div>
    <line-loader v-if="loading" />
    <template v-else>
      <div v-if="isEmpty" class="alert alert-secondary">
        Не найдено ни одной сделки для заданных параметров фильтрации. Вы можете
        <yo-button
          class="btn btn-sm mx-2"
          label="добавить новую сделку"
          @click="$emit('add')"
        />
        или
        <yo-button
          class="btn btn-sm mx-2"
          label="очистить фильтр"
          @click="$emit('clear')"
        />
      </div>

      <template v-else>
        <!-- Статистика -->
        <div class="text-right text-muted mb-2">
          {{ priceFilter(stat.count) }} сделок на {{ priceFilter(stat.budgetCompany) }}
        </div>

        <!-- Таблица -->
        <div class="overflow-x-auto px-2">
          <table class="table table-report table-agents sm:mt-2">
            <thead>
              <tr>
                <th v-for="column in columns" :key="column.label">
                  {{ column.label }}
                </th>
                <th></th>
              </tr>
            </thead>
            <tbody>
                <!-- class="cursor-pointer hover:bg-hover" -->
              <tr
                v-for="(deal, index) in deals"
                :key="deal.id"
                :class="['cursor-pointer hover:bg-hover', getRowClass(deal)]"
                @click="openDeal(deal)"
              >
                <td v-for="column in columns" :key="column.label">
                  <span v-if="!!column.map" v-html="column.map(deal)" />
                </td>
                <td>{{ deal.state?.title }}</td>
                <td>
                  <div v-if="taskCount(deal)">
                    <div
                      v-tooltip="taskTooltip(deal)"
                      :class="['badge badge-circle', taskStyle(deal)]"
                      class="cursor-pointer"
                    >
                      {{ taskCount(deal) }}
                    </div>
                  </div>
                </td>
              </tr>
            </tbody>
          </table>
        </div>

        <!-- Пагинация -->
        <div class="flex flex-col sm:flex-row justify-between items-center gap-2 mt-4">
          <yo-pagination
            v-model="page"
            :pageCount="pagination.lastPage"
            class="intro-y"
            @input="pageChange"
          />
          <yo-number-items-per-page
            v-model="itemsPerPage"
            @input="perPageChange"
          />
        </div>
      </template>
    </template>
  </div>
</template>

<script>

import CrmService from "@/js/api/CRM/CrmService";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import {mapGetters} from "vuex";
import _ from "lodash";
import {integerStorage, remember} from "@/js/api/utils/storage";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import {priceFilter} from "@/js/api/filters/filters";


export default {
  name: "DealsTableView",
  components: {
    YoPagination,
    YoNumberItemsPerPage,
    LineLoader,
  },
  props: {
    columns: {
      type: Array,
      default: () => []
    },
    filter: {
      type: Object,
      default: () => {
      }
    },
  },
  data() {
    return {
      deals: [],
      stat: {
        budgetCompany: 0,
        preliminaryBudget: 0,
        count: 0,
      },
      loading: false,
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      debounce: _.debounce(this.loadDeals, 500, {trailing: true}),
    }
  },
  async mounted() {
    this.itemsPerPage = integerStorage('crm.deals.itemsPerPage', this.itemsPerPage)
    await this.debounce()
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    isEmpty() {
      return !this.loading && this.deals.length === 0;
    },
  },
  methods: {
    async loadDeals() {
      this.loading = true
      this.$loader.show()
      await CrmService.getDeals(this.filter, this.page, this.itemsPerPage).then((response) => {
        this.deals = response.items;
        this.pagination = {
          total: response.total,
          lastPage: response.lastPage
        };
        this.stat = {...response.stat}
      });
      this.$loader.hide()
      this.loading = false
    },
    taskCount(deal) {
      const count = (deal.tasks ?? []).filter(task => task.responsible_id === this.userId).length;
      return count >= 100 ? '99+' : count;
    },
    taskStyle(deal) {
      const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      return {
        'badge-info': newTasks.length === 0,
        'badge-primary': newTasks.length > 0,
      };
    },
    taskTooltip(deal) {
      const tasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      const newTasks = deal.tasks.filter(task => task.responsible_id === this.userId);
      return {
        content: 'Назначено задач: ' + tasks.length + (newTasks.length > 0 ? ('<br/>' + 'Новых: ' + newTasks.length) : ''),
        html: true
      }
    },
    priceFilter(v) {
      return priceFilter(v)
    },
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
    },
    pageChange(value) {
      this.debounce();
      remember('crm.deals.page', value);
    },
    perPageChange(value) {
      this.page = 1;
      this.debounce();
      remember('crm.deals.itemsPerPage', value);
      remember('crm.deals.page', this.page);
    },
getRowClass(deal) {
  const status = deal.state?.title?.toLowerCase() || '';
  let result = '';

  switch (status) {
    case 'новая заявка':
      result = 'bg-sky';
      break;
    case 'документы у клиента запросили':
    case 'уже есть документы':
      result = 'bg-yellow';
      break;
    case 'документы от клиента получили':
    case 'был в отделе аналитики':
      result = 'bg-pink';
      break;
    case 'заявка в отделе аналитики':
      result = 'bg-violet';
      break;
    case 'заявка в банк отправлена':
      result = 'bg-indigo';
      break;
    case 'одобрено':
      result = 'bg-red';
      break;
    case 'оплачено':
      result = 'bg-green';
      break;
    default:
      result = '';
  }

  console.log(`STATUS: "${status}" -> CLASS: "${result}"`);
  return result;
}
  },
  watch: {
    filter: {
      deep: true,
      handler() {
        this.debounce()
      },
    }
  },
}
</script>

<style lang="scss">
.text-muted {
  color: #999; // $text-muted
}

.hover\:bg-hover:hover {
  background-color: rgba(0, 0, 0, 0.03); // $hover
}

.bg-sky    { background-color: #e0f7fa !important; } // голубой
.bg-yellow { background-color: #fff9c4 !important; } // жёлтый
.bg-pink   { background-color: #f8bbd0 !important; } // розовый
.bg-violet { background-color: #e1bee7 !important; } // сиреневый
.bg-indigo { background-color: #c5cae9 !important; } // фиолетово-синий
.bg-red    { background-color: #ffcdd2 !important; } // красный
.bg-green  { background-color: #c8e6c9 !important; } // зелёный


</style>


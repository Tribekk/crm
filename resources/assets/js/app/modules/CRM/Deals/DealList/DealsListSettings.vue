<template>
  <div class="relative">
    <button
      class="btn btn-sm btn-primary"
      v-tooltip="'Настройка внешнего вида'"
      @click="isShow = !isShow"
    >
      <i class="pi pi-ellipsis-v" />
    </button>

    <template v-if="isShow">
      <div class="setting-content bg-white rounded-xl shadow-lg p-4 text-left">
        <button
          class="pi pi-times pi-times-close setting-closed"
          v-tooltip="'Закрыть'"
          @click="isShow = false"
        />
        <div class="text-sm text-muted font-medium mb-2">Формат списка</div>
        <div class="py-3 flex gap-2 items-center">
          <button
            class="btn btn-sm btn-primary"
            :class="{ 'btn-primary': viewType === 'table' }"
            @click="viewOnChange('table')"
          >
            Таблица
          </button>
          <button
            class="btn btn-sm btn-primary"
            :class="{ 'btn-primary': viewType === 'kanban' }"
            @click="viewOnChange('kanban')"
          >
            Канбан
          </button>
        </div>

        <div class="text-sm text-muted font-medium mt-4">Отображаемые данные</div>
        <div class="py-3 w-full">
          <draggable v-model="columns" @end="columnsOnChange">
            <transition-group class="flex flex-wrap gap-2 items-center">
              <div
                v-for="(element, i) in columns"
                :key="element.value"
                class="draggable-item draggable-item-primary flex items-center gap-2 px-3 py-1 rounded bg-blue-soft text-main text-sm"
              >
                <span>{{ element.label }}</span>
                <i class="pi pi-times cursor-pointer text-xs" @click="remove(i)" v-tooltip="'Скрыть данные'"></i>
              </div>
            </transition-group>
          </draggable>
        </div>

        <div class="text-sm text-muted font-medium mt-4">Доступные для отображения данные</div>
        <div class="py-3 w-full flex flex-wrap items-center gap-2">
          <div
            v-for="(element, i) in availableColumnList"
            :key="element.value"
            class="draggable-item cursor-pointer px-3 py-1 rounded bg-green-soft text-main text-sm flex items-center gap-2"
            @click="add(i)"
          >
            {{ element.label }}
            <i class="pi pi-plus text-xs" v-tooltip="'Отобразить данные'"></i>
          </div>
        </div>
      </div>

      <div class="setting-wrapper" @click="isShow = false"></div>
    </template>
  </div>
</template>

<script>

import DealsFilterSection from "@app/modules/CRM/Deals/DealList/DealsFilterSection.vue";
import Draggable from 'vuedraggable'
import moment from "moment/moment";
import {priceFilter, phoneFilter} from "@/js/api/filters/filters";
import {DealClientType} from "@app/modules/CRM/Enum/EnumList";
import {objectStorage, remember, storage} from "@/js/api/utils/storage";

export default {
  name: "DealListSettings",
  components: {DealsFilterSection, Draggable},
  data() {
    return {
      isShow: false,
      viewType: 'table',
      columns: [
        {label: 'Наименование сделки', value: 'title'},
        {label: 'Дата и время', value: 'createdAt'},
        {label: 'Статус', value: 'state'},
        {label: 'ИНН организации', value: 'entityInn'},
        {label: 'ОГРН организации', value: 'entityOgrn'},
        {label: 'Ответственный по сделке', value: 'responsibleFio'},
      ],
      availableColumns: {
        title: {
          label: 'Наименование сделки', value: 'title', map: deal => deal.title, style: {
            showLabel: false,
            class: 'text-gray-600 text-base',
          }
        },
        createdAt: {
          label: 'Дата и время',
          value: 'createdAt',
          map: deal => moment(deal.createdAt).format('DD.MM.YYYY HH:mm:ss')
        },
        state: {
          label: 'Статус', value: 'state', map: deal => {
            return `<div class="deal-state" style="background-color:${deal.state.color}">${deal.state.title}</div>`;
          }
        },
        responsibleFio: {
          label: 'Ответственный по сделке',
          value: 'responsibleFio',
          map: deal => deal.responsibleUser.fio
        },
        responsibleEmail: {
          label: 'Email ответственного',
          value: 'responsibleEmail',
          map: deal => deal.responsibleUser.email
        },
        budgetCompany: {
          label: 'Бюджет на компанию',
          value: 'budgetCompany',
          map: deal => priceFilter(deal.budgetCompany),
          class: 'nowrap',
        },
        preliminaryBudget: {
          label: 'Предварительный бюджет',
          value: 'preliminaryBudget',
          map: deal => priceFilter(deal.preliminaryBudget),
          class: 'nowrap',
        },
        clientType: {
          label: 'Тип клиента',
          value: 'clientType',
          map: deal => !!deal.clientType ? DealClientType[deal.clientType].title : null
        },
        execSum: {label: 'Сумма БГ', value: 'execSum', map: deal => priceFilter(deal.execSum), class: 'nowrap'},
        creditSum: {label: 'Сумма кредита', value: 'creditSum', map: deal => priceFilter(deal.creditSum), class: 'nowrap'},
        productType: {label: 'Вид БГ', value: 'productType', map: deal => deal.productTypeTitle},
        sourceType: {label: 'Источник', value: 'sourceType', map: deal => deal.sourceTypeTitle},
        sourceChannel: {label: 'Канал источника', value: 'sourceChannel', map: deal => deal.sourceChannelTitle},
        managerFio: {label: 'Менеджер', value: 'managerFio', map: deal => deal.manager?.fio ?? ''},
        managerDepartment: {label: 'Отдел', value: 'managerDepartment', map: deal => deal.managerDepartment ?? ''},
        hasBeenInAnalytics: {
          label: 'Была в отделе аналитики',
          value: 'hasBeenInAnalytics',
          map: deal => deal.hasBeenInAnalytics ? 'Да' : 'Нет'
        },
        refusalReason: {label: 'Причина отказа', value: 'refusalReason', map: deal => deal.refusalReason},
        entityShortName: {
          label: 'Наименование организации',
          value: 'entityFullName',
          map: deal => deal.company?.entity?.shortName ?? null
        },
        entityInn: {label: 'ИНН организации', value: 'entityInn', map: deal => deal.company?.entity?.inn ?? null},
        entityOgrn: {label: 'ОГРН организации', value: 'entityOgrn', map: deal => deal.company?.entity?.ogrn ?? null},
        entityEmail: {
          label: 'Email организации',
          value: 'entityEmail',
          map: deal => deal.company?.entity?.contactEmail ?? null
        },
        phones: {
          label: 'Телефоны',
          value: 'phones',
          map: deal => deal.phones.slice(0, 3).map(phone => phoneFilter(phone)).join('<br/>'),
          class: 'nowrap'
        },
        entityContactFio: {
          label: 'ФИО контактного лица',
          value: 'entityContactFio',
          map: deal => deal.company?.entity?.contacts[0]?.fio ?? ''
        },
        entityContactEmail: {
          label: 'Email контактного лица', value: 'entityContactEmail', map: deal => {
            return deal.company?.entity?.contacts[0]?.email ?? '';
          }
        },
        agentsName: {
          label: 'Агент', value: 'agentsName', map: deal => {
            return deal.agents.length !== 0
              ? deal.agents.map(item => item.name).join('<br/>')
              : '';
          }
        },
        agentsPlatformTypes: {
          label: 'Источник агента', value: 'agentsPlatformTypes', map: deal => {
            return deal.agents.length !== 0
              ? deal.agents.map(item => item.platform).join('<br/>')
              : '';
          }
        },
      },
    }
  },
  computed: {
    selectedList() {
      return this.columns.map(item => item.value)
    },
    prepareColumns() {
      return Object.values(this.availableColumns)
        .filter(item => this.selectedList.includes(item.value))
        .sort((a, b) => {
          return this.selectedList.indexOf(a.value) - this.selectedList.indexOf(b.value)
        })
    },
    availableColumnList() {
      return Object.values(this.availableColumns).filter(item => !this.selectedList.includes(item.value))
    },
  },
  mounted() {
    this.columns = objectStorage('crm.deals.columns', this.columns)
    this.viewType = storage('crm.deals.viewType', this.viewType)
    this.onChange()
  },
  methods: {
    viewOnChange(viewType) {
      this.viewType = viewType
      remember('crm.deals.viewType', this.viewType)
      this.onChange()
    },
    remove(i) {
      this.columns.splice(i, 1)
      this.columnsOnChange()
    },
    add(i) {
      this.columns.push(this.availableColumnList[i])
      this.columnsOnChange()
    },
    columnsOnChange() {
      remember('crm.deals.columns', this.columns)
      this.onChange()
    },
    onChange() {
      this.$emit('change', {
        viewType: this.viewType,
        columns: this.prepareColumns
      })
    },
  }
}
</script>

<style scoped lang="scss">
@import "@/scss/redesign/variables";
@import "@/scss/redesign/components/dropdown";

.pi-times-close {
  top: 50%;
  right: 16px;
  margin-top: -9px;
  cursor: pointer;

  &.disabled {
    opacity: .5;
    cursor: default;
  }
}

.setting-wrapper {
  position: fixed;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background: rgb(var(--color-black));
  opacity: .1;
  z-index: 1111;
}

.setting-content {
  position: fixed;
  top: 50%;
  left: 50%;
  transform: translate(-50%, -50%);
  max-width: calc(70vw);
  min-width: 300px;
  width: max-content;
  z-index: 1112;
}

.setting-closed {
  position: absolute;
  top: -28px;
  right: -28px;
  cursor: pointer;
  width: 32px;
  height: 32px;
  z-index: 10;
  border-radius: 50%;
  transition: opacity .1s ease-out;
  color: rgb(var(--color-white));

  &:hover {
    opacity: .5;
  }
}

.text-muted {
  color: $text-muted !important;
}

.draggable-item {
  font-family: $font-main;
  font-weight: 500;
  transition: background 0.2s ease;
  cursor: pointer;

  &:hover {
    background-color: rgba(0, 0, 0, 0.03);
  }

  i {
    color: #999;
  }
}

</style>

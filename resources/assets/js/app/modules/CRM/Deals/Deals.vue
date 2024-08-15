<template>
  <div class="content">
    <smart-filter
      :list="filterList"
      :disabled="loading"
      name="crm.deals"
      @change="filterChange"
    />
    <div class="overflow-x-auto -mx-2 px-3 mt-6">
      <div v-if="!loading">
        <div
          v-for="(deal) in deals"
          :key="deals.id"
          class="box p-5 mb-6 relative"
        >
          <div class="flex justify-space-between items-center">
            <div class="text-lg text-inherit">
              {{ deal.title }}
            </div>
            <div class="flex">
              <div v-for="(tag, i) in deal.tags" :key="i" class="badge badge-info">
                {{ tag }}
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-building mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.company.entity.fullName }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.fullName"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
            </div>
            <div>
              <div class="mt-1">
                <small class="text-gray-400">ИНН</small>
                <small class="ml-1">
                  {{ deal.company.entity.inn }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.inn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
                <small class="ml-2 text-gray-400">ОГРН</small>
                <small class="ml-1">
                  {{ deal.company.entity.ogrn }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.ogrn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-user mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.responsibleUser.fio }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.responsibleUser.fio"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
            </div>
            <div>
              <div class="mt-1">
                <small class="ml-1">
                  <i class="pi pi-at text-gray-400 inline-block vertical-align-middle" />
                  <a :href="`mailto:${deal.responsibleUser.email}`" class="text-black text-underline inline-block vertical-align-middle">
                    <span class="ml-1">{{ deal.responsibleUser.email }}</span>
                  </a>
                  <i
                    class="ml-1 pi pi-copy text-gray-400 cursor-pointer inline-block vertical-align-middle"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.responsibleUser.email"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-money-bill mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.sum | priceFilter }}
              </span>
            </div>
          </div>
        </div>
      </div>
      <line-loader v-else />
    </div>
  </div>
</template>
<script>
import {priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import CrmService from "@/js/api/CRM/CrmService";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";

export default {
  name: "Deals",
  components: {SmartFilter, LineLoader},
  filters: {
    priceFilter,
  },
  data() {
    return {
      deals: [],
      loading: false,
      filter: [],
      filterList: {
        boards: {
          label: 'Доски',
          value: 'boards',
          type: 'multiselect',
          options: [],
        },
        states: {
          label: 'Статусы',
          value: 'states',
          type: 'multiselect',
          options: [],
        },
        title: {label: 'Наименование лида', value: 'title'},
        inn: {label: 'ИНН компании', value: 'inn'},
        ogrn: {label: 'ОГРН компании', value: 'ogrn'},
        company_name: {label: 'Наименование компании', value: 'company_name'},
        responsible: {label: 'Ответственный', value: 'responsible'},
        sum_from: {
          label: 'Сумма (руб.), от',
          value: 'sum_from',
          type: 'price',
        },
        sum_to: {
          label: 'Сумма (руб.), до',
          value: 'sum_to',
          type: 'price',
        },
      }
    }
  },
  mounted() {
    this.loadBoards();
    this.loadDeals();
  },
  methods: {
    async loadBoards() {
      await CrmService.getBoards().then((response) => {
        this.filterList.boards.options = response.map(board => {
          return {
            label: board.title,
            value: board.id,
          };
        });
        response.forEach(board => {
          this.filterList.states.options = this.filterList.states.options.concat(board.states.map(state => {
            return {
              label: state.title,
              value: state.id,
            };
          }));
        });

        console.log(this.filterList.states.options);
      });
    },
    async loadDeals() {
      this.loading = true;
      await CrmService.deals(this.filter).then((response) => this.deals = response);
      this.loading = false;
    },
    filterChange(value) {
      if (JSON.stringify({...value}) === JSON.stringify(this.filter)) {
        return;
      }
      this.filter = {...value};
      this.loadDeals();
    },
  },
}
</script>

<style scoped lang="scss">

</style>

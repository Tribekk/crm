<template>
  <div>
    <div class="p-4 mt-2">
      <div v-if="!deals.length" class="alert alert-secondary">
        Сделок с данным клиентом не обнаружено
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-sm">
          {{ dealCount }} сделок на
          <span v-tooltip="{content: getPriceFilter(dealsSum), trigger: 'hover'}">
            {{ dealsSum | humanPriceStringFilter }}
          </span>
        </div>
        <div class="text-right text-gray-400 text-sm">
          бюджет по компании:
          <span v-tooltip="{content: getPriceFilter(dealsBudget), trigger: 'hover'}">
            {{ dealsBudget | humanPriceStringFilter }}
          </span>
        </div>
<div v-for="deal in deals" :key="deal.id" class="mt-4">
  <div class="flex flex-col rounded-xl border border-gray-200 p-4 bg-white shadow-sm">
    <div class="flex justify-between items-start">
      <router-link :to="{name:'crm-deal', params: {id: deal.id}}" class="text-black text-decoration-none">
        <div class="text-base font-medium">{{ deal.title }}</div>
      </router-link>
      <div class="text-sm text-gray-400">{{ deal.createdAt | dateFormat }}</div>
    </div>

    <div class="flex justify-between items-center text-sm mt-2">
      <div class="text-gray-400">Бюджет по сделке:</div>
      <div class="text-gray-800 font-medium">₽ {{ deal.budgetCompany | priceFilter }}</div>
    </div>

    <div class="mt-2 text-sm text-gray-400 flex items-center">
      <i class="pi pi-user mr-2" />
      {{ deal.responsibleUser.fio }}
    </div>

    <div class="mt-3 flex flex-wrap items-center gap-2">
      <router-link :to="{name:'crm-deals', query: {board: deal.board.id}}" class="badge badge-secondary text-white">
        {{ deal.board.title }}
      </router-link>
      <div :class="`deal-badge__${deal.state.color}`" class="badge badge-secondary ml-1">
        {{ deal.state.title }}
      </div>
      <div v-if="deal.paidFor" v-tooltip="'Дата выдачи'" class="text-sm text-gray-400">
        {{ deal.paidFor | dateFormat }}
      </div>
    </div>

    <div class="mt-3 text-sm text-gray-400">
      {{ deal.hasTasks ? 'Есть задачи по сделке' : 'Задач по сделке нет' }}
    </div>
  </div>
</div>

      </template>
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {humanPriceStringFilter, priceFilter} from "@/js/api/filters/filters";
import {format, parseISO} from "date-fns";
import ApiContactService from "@/js/api/ContactService";

export default {
  name: "CompanyDocumentsSection",
  components: {YoSelect},
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      deals: [],
    };
  },
  filters: {
    priceFilter,
    humanPriceStringFilter,
    dateFormat(v) {
      if (!v) return '-';
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    dealCount() {
      return this.deals.length
    },
    dealsSum() {
      return this.deals.reduce((partialSum, a) => partialSum + a.sum, 0);
    },
    dealsBudget() {
      return this.deals.filter(d => d.state === 'PAID').reduce((partialSum, a) => partialSum + a.budgetCompany, 0);
    },
  },
  mounted() {
    this.loadDeals()
  },
  methods: {
    loadDeals() {
      return ApiContactService.getDeals(this.contact.id).then(response => this.deals = response)
    },
    getPriceFilter(v) {
      return priceFilter(v)
    }
  },
}
</script>

<style lang="scss" scoped>
.deal-badge {
  &__blue {
    background: #00b2ff;
  }

  &__green {
    background: green;
  }

  &__red {
    background: #ff0c0c;
  }

  &__yellow {
    background: #ffd91b;
  }

  &__yellow-light {
    background: rgba(255, 217, 27, 0.4);
  }

  &__pink {
    background: #f5dcd8;
  }

  &__purple {
    background: #e3b9ec;
  }

  &__purple-light {
    background: #d6d4f0;
  }

  &__orange {
    background: #f0b0b0;
  }

  &__gray {
    background: #bfbfbf;
  }
}
</style>

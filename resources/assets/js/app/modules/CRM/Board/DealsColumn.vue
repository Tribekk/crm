<template>
  <div>
    <div class="leads-column-head" :class="stateStyle">
      {{ state.title }}
      <div class="text-gray-500 font-light text-sm">
        {{ stateCount }} заявок на
        <span v-tooltip="{content: priceFilter(stateSum), trigger: 'hover'}">
          {{ stateSum | humanPriceStringFilter }}
        </span>
      </div>
    </div>
    <div
      v-for="(deal, key) in deals"
      :key="key"
      @click="openDeal(deal)"
      class="box deal-box p-3 mb-2 text-sm"
    >
      <div class="flex text-gray-600">
        <div class=" font-light flex items-center">
          {{ deal.title }}
        </div>
      </div>
      <div class="mt-2 flex gap-1">
        <div v-for="(tag, i) in deal.tags" :key="i" class="badge badge-info">
          {{ tag }}
        </div>
      </div>
      <div class="mt-2">
        <i class="pi pi-building mr-1 inline-block vertical-align-middle"/>
        <span>{{ deal.company.entity.fullName }}</span>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">ИНН</small>
        <small class="ml-1">{{ deal.company.entity.inn }}</small>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">ОГРН</small>
        <small class="ml-1">{{ deal.company.entity.ogrn }}</small>
      </div>
      <div class="mt-4">
        <i class="pi pi-user mr-1 inline-block vertical-align-middle"/>
        <span>{{ deal.responsibleUser.fio }}</span>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">EMAIL</small>
        <a :href="`mailto:${deal.responsibleUser.email}`" class="text-black text-underline">
          <small class="ml-1">{{ deal.responsibleUser.email }}</small>
        </a>
      </div>
      <div class="mt-4">
        <i class="pi pi-money-bill mr-1 inline-block vertical-align-middle"/>
        {{ deal.execSum | priceFilter }}
      </div>
    </div>

  </div>

</template>
<script>
import {humanPriceStringFilter, priceFilter} from "@app/util/filters";
import {mapGetters} from "vuex";

export default {
  name: "DealsColumn",
  props: {
    state: {
      required: true,
      type: Object,
    }
  },
  filters: {
    humanPriceStringFilter,
    priceFilter,
  },
  computed: {
    ...mapGetters({
      boardDeals: 'crm/deals',
    }),
    deals() {
      return this.boardDeals.filter(deal => deal.state === this.state.id);
    },
    stateStyle() {
      return 'leads-column-head__' + (this.state.color ?? 'blue');
    },
    stateCount() {
      return this.deals.length;
    },
    stateSum() {
      return this.deals.reduce((sum, deal) => sum + parseInt(deal.sum, 10), 0);
    },
  },
  methods: {
    priceFilter,
    openDeal(lead) {
      this.$emit('openDeal', lead.id)
    },
  }
}
</script>


<style scoped lang="scss">
.leads-column {
  display: flex;
  flex-direction: column;
  gap: 10px;

  .leads-column-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 50px;

    &__blue {
      border-bottom: 2px solid #00b2ff;
    }

    &__green {
      border-bottom: 2px solid green;
    }

    &__red {
      border-bottom: 2px solid #ff0c0c;
    }
  }
}

.box__warning {
  background-color: rgb(255 162 0 / 27%);
  box-shadow: 1px 3px 14px 3px rgba(240, 176, 13, 0.4);
  border-color: rgb(255 162 0);
}

.leads-column {
  display: flex;
  flex-direction: column;
  gap: 10px;
  width: 350px;
  min-width: 350px;

  .leads-column-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 50px;

    &__blue {
      border-bottom: 2px solid #00b2ff;
    }

    &__green {
      border-bottom: 2px solid green;
    }

    &__red {
      border-bottom: 2px solid #ff0c0c;
    }

    &__yellow {
      border-bottom: 2px solid #ffd91b;
    }

    &__yellow-light {
      border-bottom: 2px solid rgba(255, 217, 27, 0.4);
    }

    &__pink {
      border-bottom: 2px solid #f5dcd8;
    }

    &__purple {
      border-bottom: 2px solid #e3b9ec;
    }

    &__purple-light {
      border-bottom: 2px solid #d6d4f0;
    }

    &__orange {
      border-bottom: 2px solid #f0b0b0;
    }

    &__gray {
      border-bottom: 2px solid #bfbfbf;
    }
  }

  .leads-column-head-description {
    text-align: center;
    font-weight: 300;
    color: rgb(var(--color-gray-500));
    min-height: 60px;
  }
}
</style>

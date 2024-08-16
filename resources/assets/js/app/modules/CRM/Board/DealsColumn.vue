<template>
  <div>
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
        <i class="pi pi-building mr-1 inline-block vertical-align-middle" />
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
        <i class="pi pi-user mr-1 inline-block vertical-align-middle" />
        <span>{{ deal.responsibleUser.fio }}</span>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">EMAIL</small>
        <a :href="`mailto:${deal.responsibleUser.email}`" class="text-black text-underline">
          <small class="ml-1">{{ deal.responsibleUser.email }}</small>
        </a>
      </div>
      <div class="mt-4">
        <i class="pi pi-money-bill mr-1 inline-block vertical-align-middle" />
        {{ deal.execSum | priceFilter }}
      </div>
    </div>

  </div>

</template>
<script>
import {humanPriceStringFilter, priceFilter} from "@app/util/filters";

export default {
  name: "DealsColumn",
  props: ['deals'],
  filters: {
    humanPriceStringFilter,
    priceFilter,
  },
  methods: {
    openDeal(lead) {
      this.$emit('openDeal', lead.id)
    }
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

</style>

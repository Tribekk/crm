<template>
  <div class="flex leads-column mt-4">
    <div :class="stateStyle" class="leads-column-head">
      {{ value.state.title }}
      <div class="text-gray-500 font-light text-sm">
        {{ (statGroupByStatuses[value.state.id]?.count || 0) }} сделок на
        <span v-tooltip="{content: priceFilter(statGroupByStatuses[value.state.id]?.sum ?? 0), trigger: 'hover'}">
          {{ (statGroupByStatuses[value.state.id]?.sum || 0) | humanPriceStringFilter }}
        </span>
      </div>
    </div>
    <div
      v-for="(deal, key) in deals"
      :key="key"
      class="box deal-box p-3 mb-2 text-sm"
      @click="openDeal(deal)"
    >
      <div class="flex text-gray-600 justify-space-between">
        <div class="font-light flex items-center">
          {{ deal.title }}
        </div>
        <div v-if="taskCount(deal)">
          <div v-tooltip="taskTooltip(deal)" :class="taskStyle(deal)" class="badge badge-circle cursor-pointer">
            {{ taskCount(deal) }}
          </div>
        </div>
      </div>
      <div class="mt-2 flex gap-1">
        <div v-for="(tag, i) in deal.tags" :key="i" class="badge badge-info">
          {{ tag }}
        </div>
      </div>
      <div class="mt-2">
        <i class="pi pi-building mr-1 inline-block vertical-align-middle"/>
        <span>{{ (deal.company?.entity?.fullName ?? '') }}</span>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">ИНН</small>
        <small class="ml-1">{{ (deal.company?.entity?.inn ?? '') }}</small>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">ОГРН</small>
        <small class="ml-1">{{ (deal.company?.entity?.ogrn ?? '') }}</small>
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
import {humanPriceStringFilter, priceFilter} from "@/js/api/filters/filters";
import {mapActions, mapGetters} from "vuex";

export default {
  name: "DealsColumn",
  props: {
    value: {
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
      boardDeals: 'deals/deals',
      boardStat: 'deals/boardStat',
      userId: 'user/id',
    }),
    statGroupByStatuses() {
      return this.boardStat.items ?? [];
    },
    deals() {
      return this.value.deals;
    },
    stateStyle() {
      return 'leads-column-head__' + (this.value.state.color ?? 'blue');
    },
  },
  created() {
    window.addEventListener('scroll', (event) => {
      this.checkScroll()
    });
  },
  destroyed() {
    window.onscroll = window.onresize = null
  },
  methods: {
    priceFilter,
    openDeal(deal) {
      this.$emit('openDeal', deal.id)
    },
    taskCount(deal) {
      const count = deal.tasks.filter(task => task.responsible_id === this.userId).length;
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
    checkScroll() {
      if (this.value.on_last_page) return
      const items = document.getElementsByClassName('deal-box');
      if (items.length === 0) return
      const lastItem = items[items.length - 1]
      if ((document.body.clientHeight + document.body.scrollTop) >= lastItem.offsetTop) {
        this.$emit('scroll', this.value)
      }
    },
  }
}
</script>


<style lang="scss" scoped>
.leads-column {
  display: flex;
  flex-direction: column;
  gap: 10px;
  width: 18rem;
  min-width: 18rem;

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
.deal-box {
  transition: all .1s ease-in-out;
  cursor: pointer;
  &:hover {
    transform: translate(0, 1px);
    box-shadow: 0 0 5px 2px rgba(0, 0, 0, 0.06);
  }
}

@media (max-width: 480px) {
  .leads-column {
    width: 100%;
    min-width: 100%;
  }
}
</style>

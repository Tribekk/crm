<template>
  <div class="flex leads-column mt-4">
    <div :class="`leads-column-head__${value.state.color}`" class="leads-column-head">
      {{ value.state.title }}
      <div class="text-gray-500 font-light text-sm">
        {{ priceFilter(value.stat.count) }} сделок на {{ priceFilter(value.stat.budgetCompany) }}
      </div>
    </div>
    <div
      v-for="(deal, key) in value.deals"
      :key="key"
      class="box deal-box p-3 mb-2 text-sm"
      @click="openDeal(deal)"
    >
      <div class="mt-2 flex items-center gap-1" v-for="column in columns">
        <small v-if="column.style?.showLabel ?? true" class="text-gray-400">
          {{ column.label }}
        </small>
        <small :class="column.style?.class ?? ''">
          <span v-if="!!column.map" v-html="column.map(deal)" :class="column.class ?? ''"/>
          <span v-else></span>
        </small>
      </div>
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import {priceFilter} from "@/js/api/filters/filters";

export default {
  name: "DealsKanbanColumn",
  props: {
    value: {
      required: true,
      type: Object,
    },
    columns: {
      type: Array,
      default: () => []
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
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
    openDeal(lead) {
      this.$router.push({name: 'crm-deal', params: {id: lead.id}})
    },
    checkScroll() {
      if (!this.value.next) return
      const items = document.getElementsByClassName('deal-box');
      if (items.length === 0) return
      const lastItem = items[items.length - 1]
      if ((document.body.clientHeight + document.body.scrollTop) >= lastItem.offsetTop) {
        this.$emit('scroll', this.value)
      }
    },
  },
}
</script>

<style lang="scss">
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
    box-shadow: 0 0 5px 2px rgba(0, 0, 0, 0.1);
  }
}

@media (max-width: 480px) {
  .leads-column {
    width: 100%;
    min-width: 100%;
  }
}

</style>

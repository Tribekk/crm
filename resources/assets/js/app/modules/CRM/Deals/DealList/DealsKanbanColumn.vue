<template>
  <div class="flex flex-col gap-2 w-72 min-w-72 mt-4">
    <div :class="['kanban-head', `kanban-head--${value.state.color}`]">
      <div class="font-medium">{{ value.state.title }}</div>
      <div class="text-muted text-sm font-light">
        {{ priceFilter(value.stat.count) }} сделок на {{ priceFilter(value.stat.budgetCompany) }}
      </div>
    </div>

    <div
      v-for="(deal, key) in value.deals"
      :key="key"
      class="kanban-card p-3 mb-2 text-sm"
      @click="openDeal(deal)"
    >
      <div class="flex flex-col gap-1 mt-1" v-for="column in columns">
        <small v-if="column.style?.showLabel ?? true" class="text-muted">{{ column.label }}</small>
        <small :class="column.style?.class ?? ''">
          <span v-if="!!column.map" v-html="column.map(deal)" />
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
.text-muted {
  color: #999;
}

.kanban-head {
  display: flex;
  flex-direction: column;
  align-items: center;
  justify-content: center;
  padding-bottom: 0.5rem;
  border-bottom: 2px solid #ccc;
  font-size: 1rem;

  &--blue {
    border-color: #00b2ff;
  }
  &--green {
    border-color: green;
  }
  &--red {
    border-color: #ff0c0c;
  }
  &--yellow {
    border-color: #ffd91b;
  }
  &--yellow-light {
    border-color: rgba(255, 217, 27, 0.4);
  }
  &--pink {
    border-color: #f5dcd8;
  }
  &--purple {
    border-color: #e3b9ec;
  }
  &--purple-light {
    border-color: #d6d4f0;
  }
  &--orange {
    border-color: #f0b0b0;
  }
  &--gray {
    border-color: #bfbfbf;
  }
}

.kanban-card {
  background-color: #fff;
  border-radius: 10px;
  border: 1px solid #eee;
  transition: all 0.1s ease-in-out;
  cursor: pointer;

  &:hover {
    box-shadow: 0 2px 6px rgba(0, 0, 0, 0.1);
  }
}

@media (max-width: 480px) {
  .w-72,
  .min-w-72 {
    width: 100% !important;
    min-width: 100% !important;
  }
}
</style>


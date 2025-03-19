<template>
  <div class="flex tasks-column mt-4">
    <div :class="statusStyle" class="tasks-column-head">
      {{ value.status.title }}
      <div class="text-gray-500 font-light text-sm">
        всего задач: {{ count }}
      </div>
    </div>
    <div
      v-for="(task, key) in tasks"
      :key="key"
      class="box task-box p-3 mb-2 text-sm cursor-pointer"
      @click="openTask(task)"
    >
      <div class="flex text-gray-600 justify-space-between">
        <div class="font-light flex items-center">
          {{ task.author }}
        </div>
      </div>
      <div v-if="task.dealTitle" class="mt-2">
        <small class="text-gray-400">Сделка</small>
        <small class="ml-1">{{ task.dealTitle }} с {{ task.companyTitle }}</small>
      </div>
      <div class="mt-2">
        <small class="text-gray-400">Исполнитель</small>
        <small class="ml-1">{{ task.responsible }}</small>
      </div>
    </div>
  </div>
</template>
<script>
import {humanPriceStringFilter, priceFilter} from "@/js/api/filters/filters";
import {mapGetters} from "vuex";

export default {
  name: "TasksColumn",
  props: {
    value: {
      required: true,
      type: Object,
    },
    stats: {
      required: false,
      type: Object,
    },
  },
  filters: {
    humanPriceStringFilter,
    priceFilter,
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    count() {
      return this.stats[this.value.status.id]?.count ?? 0;
    },
    tasks() {
      return this.value.tasks;
    },
    statusStyle() {
      return (this.value.status.color ?? 'gray');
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
    openTask(task) {
      this.$emit('openTask', task.id)
    },
    checkScroll() {
      if (this.value.on_last_page) return
      const items = document.getElementsByClassName('task-box');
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
.tasks-column {
  display: flex;
  flex-direction: column;
  gap: 10px;
  width: 18rem;
  min-width: 18rem;

  .tasks-column-head {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    height: 50px;

    &.gray {
      border-bottom: 2px solid #bfbfbf;
    }

    &.blue {
      border-bottom: 2px solid #00b2ff;
    }

    &.green {
      border-bottom: 2px solid green;
    }

    &.yellow {
      border-bottom: 2px solid #ffd91b;
    }

    &.orange {
      border-bottom: 2px solid #f0b0b0;
    }
  }

  .tasks-column-head-description {
    text-align: center;
    font-weight: 300;
    color: rgb(var(--color-gray-500));
    min-height: 60px;
  }
}

@media (max-width: 480px) {
  .tasks-column {
    width: 100%;
    min-width: 100%;
  }
}
</style>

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
      class="box task-box p-2 mb-2 text-sm cursor-pointer"
      @click="openTask(task)"
    >
      <div v-if="task.dealTitle" class="mt-1 flex gap-1">
        <small class="text-gray-400 flex gap-2 items-center">
          <i class="pi pi-bolt text-warning" v-if="task.isUrgency" v-tooltip="'Срочно'"/>
          Сделка
        </small>
        <small class="ml-1">{{ task.dealTitle }} с {{ task.companyTitle }}</small>
      </div>
      <div class="mt-1">
        <small class="text-gray-400">Автор</small>
        <small class="ml-1">{{ task.author }}</small>
      </div>
      <div>
        <small class="text-gray-400">Исполнитель</small>
        <small class="ml-1">{{ task.responsible }}</small>
      </div>
      <div class="mt-1 flex items-center justify-space-between">
        <small>{{ task.type }}</small>
        <small class="text-gray-400">{{ task.estimate }}</small>
      </div>
      <div class="text-gray-400 border-l-2 pl-1 mt-2 mr-2">
        <small>{{ moreTextFilter(task.message) }}</small>
      </div>
    </div>
  </div>
</template>
<script>
import {humanPriceStringFilter, priceFilter, moreTextFilter} from "@/js/api/filters/filters";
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
    moreTextFilter(v) {
      return moreTextFilter(v, 100);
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
.task-box {
  transition: all .1s ease-in-out;
  &:hover {
    transform: translate(0, 1px);
    box-shadow: 0 0 5px 2px rgba(0, 0, 0, 0.06);
  }
}

@media (max-width: 480px) {
  .tasks-column {
    width: 100%;
    min-width: 100%;
  }
}
</style>

<template>
  <div class="search-engine-item p-2">
    <div class="flex items-center justify-space-between gap-2">
      <div class="flex items-center gap-2">
        <div class="badge badge-info">
          {{ value.type | typeFilter }}
        </div>
        <div class="text-sm text-gray-400 nowrap">
          {{ value.created_at | dateTimeFilterAwesome }}
        </div>
      </div>
      <div v-if="!!value.user_fio" class="flex items-center items-start gap-2 text-sm text-gray-400">
        <i class="pi pi-user" />
        {{ value.user_fio }}
      </div>
    </div>
    <div class="flex items-center items-start gap-2 mt-1">
      <div class="font-bold white-space-nowrap">
        {{ value.title | moreTextFilter }}
      </div>
      <div v-if="value.state" :class="`badge badge-color__${value.color}`">
        {{ value.state_title }}
      </div>
      <div v-if="value.description" class="search-engine-item-description text-sm text-gray-400 word-break-all flex items-center gap-2">
        {{ value.description | moreTextFilter150 }}
      </div>
      <div v-if="!!value.comment" class="text-sm ml-2 nowrap flex items-center gap-2">
        <i class="pi pi-comment" />
        {{ value.comment | moreTextFilter }}
      </div>
    </div>
  </div>
</template>

<script>

import {dateTimeFilterAwesome, moreTextFilter} from "@/js/api/filters/filters";

export default {
  name: 'SearchEngineItem',
  props: {
    value: {
      type: Object,
      required: true,
    }
  },
  filters: {
    dateTimeFilterAwesome,
    moreTextFilter(v) {
      return moreTextFilter(v, 30)
    },
    moreTextFilter150(v) {
      return moreTextFilter(v, 150)
    },
    typeFilter(v) {
      switch (v) {
        case 'deal': return 'сделка'
        case 'company': return 'компания'
        case 'task': return 'задача'
        case 'comment': return 'примечание'
        case 'egrul': return 'ЕГРЮЛ'
      }
    }
  },
};
</script>

<style lang="scss" scoped>
.search-engine-item-description {
  max-width: 60%;
}
.badge-color__blue {
  background-color: #00b2ff;
}
.badge-color__green {
  background-color: green;
}
.badge-color__red {
  background-color: #ff0c0c;
}
.badge-color__yellow {
  background-color: #ffd400;
}
.badge-color__yellow-light {
  background-color: rgba(161, 136, 11, 0.4);
}
.badge-color__pink {
  background-color: #ff3ac7;
}
.badge-color__purple {
  background-color: #d200ff;
}
.badge-color__purple-light {
  background-color: #e982ff;
}
.badge-color__orange {
  background-color: #fda600;
}
.badge-color__gray {
  background-color: #939393;
}
</style>


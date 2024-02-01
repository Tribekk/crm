<template>
  <div
    :class="cardClass"
    class="intro-y box mb-4"
  >
    <div
      v-if="!!title"
      @click="toggleExpanded"
      class="p-5 border-b border-gray-100"
    >
      <div class="flex flex-row items-center justify-space-between">
        <div>
          <h2 class="text-2xl font-medium ">{{ title }}</h2>
          <div
            v-if="description"
            class="text-base font-normal text-gray-700 dark:text-gray-400"
          >
            {{ description }}
          </div>
        </div>
        <div class="form-check form-switch w-auto sm:ml-auto mt-3 sm:mt-0">
          <slot name="actions"></slot>
        </div>
      </div>

    </div>

    <div
      v-show="expanded"
      class="p-5"
    >
      <div class="card-row __between">
        <div class="col-12">
          <slot></slot>
        </div>
      </div>
    </div>

  </div>
</template>
<script>
import { SectionsStateEnum } from "@/js/api/Enums/EnumList";

export default {
  name: "Accordion",
  props: {
    title: {
      required: false,
      default: null,
    },
    description: {
      required: false,
    },
    state: {
      required: false,
      default: SectionsStateEnum.DEFAULT.getId(),
    },
    isExpanded: {
      required: false,
      default: false,
    }
  },
  computed: {
    cardClass() {
      return {
        '__hover': !this.expanded,
        '__error': this.state === SectionsStateEnum.FAIL.getId(),
        '__success': this.state === SectionsStateEnum.ACCEPTED.getId(),
      };
    }
  },
  data() {
    return {
      expanded: false
    }
  },
  created() {
    this.expanded = this.isExpanded;
  },
  methods: {
    toggleExpanded() {
      this.expanded = !this.expanded;
      if (this.expanded) {
        this.$emit('expanded');
      }
    }
  }
}
</script>
<style lang="scss" scoped>
.box {
  border-top-width: 6px;

  &.__error {
    border-top-color: rgb(var(--color-red-600));
  }

  &.__success {
    border-top-color: rgb(var(--color-green-600));
  }
}
</style>

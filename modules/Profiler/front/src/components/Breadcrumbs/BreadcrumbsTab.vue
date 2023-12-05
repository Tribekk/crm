<template>
  <div class="breadcrumbs-list main-branch">
    <branch-breadcrumbs
      v-if="activeUrlData"
      :activeUrl="activeUrl"
      :node="activeUrlData.debug.breadcrumbs.main"
    />
  </div>
</template>

<script>
import { ProfilerService } from '../ProfilerService';
import BranchBreadcrumbs from './BranchBreadcrumbs.vue';

export default {
  name: 'BreadcrumbsTab',
  components: {
    BranchBreadcrumbs,
  },
  props: {
    activeUrl: {
      default: null,
    },
  },
  data() {
    return {
      profiler: ProfilerService.instance
    };
  },
  computed: {
    breadcrumbs() {
      return this.profiler.httpRequests;
    },
    activeUrlData() {
      return this.profiler.httpRequests[this.activeUrl];
    },
  },
};
</script>

<style lang="scss">

</style>

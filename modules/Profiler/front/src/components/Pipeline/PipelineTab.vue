<template>
  <div v-if="activeUrl !== null" class="http-data">
    <pipeline-branch
      v-if="activeUrlData"
      :activeUrl="activeUrl"
      :root="true"
      :node="activeUrlData.debug.breadcrumbs.main"
    />
  </div>
</template>

<script>
import { ProfilerService } from '../ProfilerService';
import PipelineBranch from './PipelineBranch.vue';

export default {
  name: 'PipelineTab',
  components: { PipelineBranch },
  props: {
    activeUrl: {
      default: null,
    },
  },
  data() {
    return {
      profiler: ProfilerService.instance,
    };
  },
  computed: {
    activeUrlData() {
      return this.profiler.httpRequests[this.activeUrl];
    },
  },
};
</script>

<style lang="scss" scoped>
</style>

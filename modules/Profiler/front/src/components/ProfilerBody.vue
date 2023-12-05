<template>
  <div class="profiler-body">
    <request-list/>
    <request-body/>
  </div>
</template>

<script>
import { ProfilerService } from './ProfilerService';
import RequestList from './RequestList.vue';
import RequestBody from './RequestBody.vue';

export default {
  name: 'ProfilerBody',
  components: { RequestBody, RequestList },
  data() {
    return {
      profiler: ProfilerService.instance,
      activeTab: 1,
      activeUrl: null,
    };
  },
};
</script>

<style lang="scss">

.profiler-body {
  display: flex;
  height: 100%;
}

</style>

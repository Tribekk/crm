<template>
  <div class="debug-block full-size">
    <div class="debug-header">
      <div class="debug-button">
        Profiler
      </div>
    </div>
    <div
      class="debug-body"
      id="debug-body"
    >
      <profiler-body/>
    </div>
  
  </div>
</template>

<script>
import ProfilerBody from './ProfilerBody.vue';

export default {
  name: 'ProfilerApp',
  components: {
    ProfilerBody,
  },
  data() {
    return {
    };
  },
  mounted() {
  },
  
  methods: {
  },
}
;
</script>

<style scoped lang="scss">
.debug-block {
  display: flex;
  flex-direction: column;
  color: white;
  position: fixed;
  top: 0;
  left: 0;
  right: 0;
  z-index: 999999;
  height: 100vh;
}

.debug-header {
  background-color: #2b2d33;
  display: flex;
  height: 50px;
  justify-content: space-between;
  border-bottom: 1px solid #34373e;
}

.debug-body {
  height: 100%;
  overflow: auto;
  transition: height .3s;
  background-color: #1c1e23;
  
  &_hide {
    height: 0 !important;
  }
}

.debug-block-resize-handle {
  display: block !important;
  height: 8px;
  margin-bottom: -4 px;
  width: 100%;
  background: none;
  cursor: ns-resize;
  border-top: none;
  border-bottom: 0px;
  background-color: #fa5661;
}

::v-deep .font-code{
  font-family: monospace;
  color: #20b568;
}

::v-deep .font-monospace{
  font-family: monospace;
}

</style>

<template>
  <div v-if="activeUrl !== null" class="http-data">
    <div v-for="(log, id) in logs" :key="id">
      <div
        :class="{'log-error':log.level === 'error','log-debug':log.level === 'debug','log-warning':log.level === 'warning'}"
        class="log-row"
      >
        <div class="log-row-level">{{ log.level }}</div>
        <div class="log-row-message">{{ log.message }}</div>
        <div class="log-row-context">{{ log.context }}</div>
      </div>
    </div>
  
  </div>
</template>

<script>
import { ProfilerService } from '../ProfilerService';

export default {
  name: 'LogTab',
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
    logs() {
      return this.activeUrlData.debug.logs;
    },
    
  },
};
</script>

<style lang="scss" scoped>

.log-row {
  border: 1px solid #5b86f7;
  border-radius: 3px;
  background-color: rgba(91, 134, 247, 0.3);
  color: #adadad;
  padding: 15px;
  display: flex;
  margin-top: 15px;
  text-decoration: none;
  
  
  &:hover {
    background-color: rgba(91, 134, 247, 0.6);
  }
  
  &.log-error {
    border: 1px solid #aa1f00;
    background-color: #aa1f0080;
  
    &:hover {
      background-color: rgba(170, 31, 0, 0.7);
    }
  }
  
  &.log-warning {
    border: 1px solid #bf9116;
    background-color: #ffce424d;
    
    &:hover {
      background-color: rgba(255, 206, 66, 0.5);
    }
  }
  
  .log-row-level {
    margin-right: 15px;
    font-weight: 900;
  }
  
  .log-row-value {
  }
}
</style>

<template>
  <div class="http-data mt-4">
    <div class="http-data-tabs">
      <div
        @click="activeTab = 1"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 1}"
      >
        Log
      </div>
      <div
        v-if="node.stacktrace.length > 0"
        @click="activeTab = 2"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 2}"
      >
        Stack Trace
      </div>
    </div>
    <div class="http-data-body">
      <div v-if="activeTab === 1" class="full-data-table">
        <div
          :class="{'log-error':node.meta.level === 'error','log-debug':node.meta.level === 'debug','log-warning':node.meta.level === 'warning'}"
          class="log-row"
        >
          <div class="log-row-level">{{ node.meta.level }}</div>
          <div class="log-row-message">{{ node.meta.message }}</div>
          <div class="log-row-context">{{ node.meta.context }}</div>
        </div>
      </div>
      
      <div v-if="activeTab === 2" class="full-data-table">
        <stack-trace-table
          :activeUrl="activeUrl"
          :stacktrace="node.stacktrace"
        />
      </div>
    </div>
  
  </div>
</template>

<script>
import StackTraceTable from '../../_components/StackTraceTable.vue';

export default {
  name: 'LogUnit',
  components: { StackTraceTable },
  props: ['node', 'activeUrl'],
  data() {
    return {
      activeTab: 1,
    };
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

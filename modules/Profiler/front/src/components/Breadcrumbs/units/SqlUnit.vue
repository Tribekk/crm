<template>
  <div class="http-data mt-4">
    <div class="http-data-tabs">
      <div
        @click="activeTab = 1"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 1}"
      >
        Request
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
        <div class="font-code">
          {{ node.meta.query }}
        </div>
        <div v-if="node.meta.bindings" class="font-code">
          {{ node.meta.bindings }}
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
  name: 'SqlUnit',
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
table {
  width: 100%;
  border: 1px solid black;
  
  td {
    padding: 10px 15px;
  }
  
  thead tr {
    background: #445688;
  }
  
  tbody tr {
    
    &:nth-child(even) {
      background-color: #292a31;
    }
    
  }
}

</style>

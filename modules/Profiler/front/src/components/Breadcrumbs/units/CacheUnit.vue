<template>
  <div class="http-data mt-4">
    <div class="http-data-tabs">
      <div
        @click="activeTab = 1"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 1}"
      >
        Info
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
        <h5>Data</h5>
        <table>
          <thead>
            <tr>
              <td>Key</td>
              <td>Value</td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dataKey, id) in Object.keys(node.meta)" :key="id">
              <td>{{ dataKey }}</td>
              <td>{{ node.meta[dataKey] }}</td>
            </tr>
          </tbody>
        </table>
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
  name: 'CacheUnit',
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

.sql-query{
  color: #bf9116;
}
</style>

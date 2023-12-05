<template>
  <div class="http-data mt-4">
    <span class="http-badge">
      {{ node.method }}
    </span>
    <div class="font-code">
      {{ node.meta.url }}
    </div>
    <div class="http-data-tabs">
      <div
        v-if="node.meta.data.query"
        @click="activeTab = 1"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 1}"
      >
        Query params
      </div>
      <div
        v-if="node.meta.data.body"
        @click="activeTab = 2"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 2}"
      >
        Body
      </div>
      <div
        v-if="node.meta.data.form_params"
        @click="activeTab = 3"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 3}"
      >
        Form params
      </div>
      <div
        v-if="node.meta.response"
        @click="activeTab = 4"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 4}"
      >
        Response
      </div>
      <div
        v-if="node.stacktrace && node.stacktrace.length > 0"
        @click="activeTab = 5"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 5}"
      >
        Stack Trace
      </div>
    </div>
    <div class="http-data-body">
      <div v-if="activeTab === 1" class="full-data-table">
        <h5>Query params</h5>
        <table>
          <thead>
            <tr>
              <td>Key</td>
              <td>Value</td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dataKey, id) in Object.keys(node.meta.data.query)" :key="id">
              <td>{{ dataKey }}</td>
              <td>{{ node.meta.data.query[dataKey] }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="activeTab === 2" class="full-data-table">
        <h5>Body</h5>
        <table>
          <thead>
            <tr>
              <td>Key</td>
              <td>Value</td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dataKey, id) in Object.keys(node.meta.data.body)" :key="id">
              <td>{{ dataKey }}</td>
              <td>{{ node.meta.data.body[dataKey] }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="activeTab === 3" class="full-data-table">
        <h5>Form params</h5>
        <table>
          <thead>
            <tr>
              <td>Key</td>
              <td>Value</td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dataKey, id) in Object.keys(node.meta.data.form_params)" :key="id">
              <td>{{ dataKey }}</td>
              <td>{{ node.meta.data.form_params[dataKey] }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      
      <div v-if="activeTab === 4" class="full-data-table">
        <h5>Response</h5>
        <table>
          <thead>
            <tr>
              <td>Key</td>
              <td>Value</td>
            </tr>
          </thead>
          <tbody>
            <tr v-for="(dataKey, id) in Object.keys(node.meta.response)" :key="id">
              <td>{{ dataKey }}</td>
              <td>{{ node.meta.response[dataKey] }}</td>
            </tr>
          </tbody>
        </table>
      </div>
      <div v-if="activeTab === 5" class="full-data-table">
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
  name: 'HttpUnit',
  components: { StackTraceTable },
  props: ['node', 'activeUrl'],
  data() {
    return {
      activeTab: 0,
    };
  },
  created() {
    console.log(this.node);
  }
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

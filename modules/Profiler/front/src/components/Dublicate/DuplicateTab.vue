<template>
  <div v-if="activeUrl !== null" class="http-data">
    <p>Дублирующиеся HTTP/SQL Запросы</p>
    <div class="http-data-tabs">
      <div
        @click="activeTab = 1"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 1}"
      >
        HTTP
      </div>
      <div
        @click="activeTab = 2"
        class="http-tabs-item"
        :class="{'http-tabs-item__active' : activeTab === 2}"
      >
        SQL
      </div>
    </div>
    <div class="http-data-body">
      <div v-if="activeTab === 1" class="full-data-table">
        <table>
          <thead>
            <tr>
              <td>Count</td>
              <td>URL</td>
            </tr>
          </thead>
          <tbody>
            <template
              v-for="(http, key) in httpRequests"
            >
              
              <tr :key="'row1-'+key">
                <td>
                  <button
                    @click="http.open = !http.open"
                    class="button-full-data"
                  >
                    <template v-if="!http.open">
                      Open
                    </template>
                    <template v-else>
                      Hide
                    </template>
                  </button>
                  
                  {{ http.count }}
                </td>
                <td class="item-title">{{ http.url }}</td>
              </tr>
              <tr v-if="http.open" :key="'row2-'+key">
                <td colspan="2">
                  <template v-for="(node, key) in http.items">
                    <http-unit
                      :key="key"
                      :node="node"
                      :activeUrl="activeUrl"
                    />
                  </template>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
      
      <div v-if="activeTab === 2" class="full-data-table">
        <table>
          <thead>
            <tr>
              <td>Count</td>
              <td>Query</td>
            </tr>
          </thead>
          <tbody>
            <template
              v-for="(sql, key) in sqlRequests"
            >
              
              <tr :key="'row1-'+key">
                <td>
                  <button
                    @click="sql.open = !sql.open"
                    class="button-full-data"
                  >
                    <template v-if="!sql.open">
                      Open
                    </template>
                    <template v-else>
                      Hide
                    </template>
                  </button>
                  
                  {{ sql.count }}
                </td>
                <td class="item-title">{{ sql.query }}</td>
              </tr>
              <tr v-if="sql.open" :key="'row2-'+key">
                <td colspan="2">
                  <template v-for="(node, key) in sql.items">
                    <sql-unit
                      :key="key"
                      :node="node"
                      :activeUrl="activeUrl"
                    />
                  </template>
                </td>
              </tr>
            </template>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</template>

<script>
import { ProfilerService } from '../ProfilerService';
import HttpUnit from '../Breadcrumbs/units/HttpUnit.vue';
import SqlUnit from '../Breadcrumbs/units/SqlUnit.vue';

export default {
  name: 'DuplicateTab',
  components: {
    SqlUnit,
    HttpUnit,
  },
  props: {
    activeUrl: {
      default: null,
    },
  },
  data() {
    return {
      activeTab: 1,
      httpRequests: {},
      sqlRequests: {},
      profiler: ProfilerService.instance,
    };
  },
  created() {
    this.findDuplicates(this.activeUrlData.debug.breadcrumbs.main);
    
    let httpRequests = Object.values(this.httpRequests);
    httpRequests.sort((x, y) => y.count - x.count);
    this.httpRequests = httpRequests;
  
    let sqlRequests = Object.values(this.sqlRequests);
    sqlRequests.sort((x, y) => y.count - x.count);
    this.sqlRequests = sqlRequests;
    
  },
  computed: {
    activeUrlData() {
      return this.profiler.httpRequests[this.activeUrl];
    },
  },
  methods: {
    findDuplicates(node) {
      if (node.breadcrumbs) {
        node.breadcrumbs.forEach(item => {
          this.findDuplicates(item);
        });
        return;
      }
      if (node.type === 'sql') {
        let hash = node.meta.query;
        if (!this.sqlRequests[node.meta.query]) {
          this.$set(this.sqlRequests, hash,
            {
              count: 0,
              query: node.meta.query,
              items: [],
              hash: hash,
              open: false,
            });
        }
        this.sqlRequests[hash].count++;
        this.sqlRequests[hash].items.push(node);
      }
      
      if (node.type === 'http') {
        let hash = node.meta.url + JSON.stringify(node.meta.data.query);
        if (!this.httpRequests[hash]) {
          this.$set(this.httpRequests, hash,
            {
              count: 0,
              url: node.meta.url,
              items: [],
              hash: hash,
              open: false,
            });
        }
        
        this.httpRequests[hash].count++;
        this.httpRequests[hash].items.push(node);
      }
    },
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

.button-full-data {
  border: 1px solid #74b666;
  border-radius: 3px;
  background-color: rgba(116, 182, 102, 0.3);
  color: #d7d7d7;
  padding: 3px 15px;
  margin-right: 10px;
  
  &_hide {
    border: 1px solid #bf9116;
    border-radius: 3px;
    background-color: #ffce424d;
    color: white;
    
    &:hover {
      background-color: #bf9116;
    }
  }
  
  &:hover {
    color: white;
    background-color: rgba(116, 182, 102, 1);
  }
}

.item-title {
  color: #20b568;
  font-size: 16px;
  font-family: monospace;
  max-width: 500px;
  text-overflow: ellipsis;
  white-space: nowrap;
  overflow: hidden;
}
</style>

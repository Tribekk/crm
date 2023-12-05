<template>
  <div class="request-body">
    <div class="http-data">
      <div class="http-data-header">
        <template v-if="activeUrl !== null">
          <div class="http-header-badges">
            <span class="http-badge" v-html="getSvgTime(activeUrlData?.debug?.executedTime, true)"/>
            <span class="http-badge" v-html="getSvgMemory(activeUrlData?.debug?.memoryPeakUsage, true)"/>
          </div>
          <div class="http-header-badges">
            <span class="http-badge">PHP {{ activeUrlData.debug.php }}</span>
            <span class="http-badge">Laravel {{ activeUrlData.debug.laravel }}</span>
          </div>
          <div class="http-header-badges">
            <span class="http-badge">{{ activeUrlData.debug.request?.method }}</span>
            <span> {{ activeUrlData.debug.request?.path }}</span>
          </div>
        </template>
      </div>
      
      <template v-if="activeUrl !== null">
        <div class="http-data-tabs">
          <div v-if="activeUrlData.exception" @click="activeTab = 0" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 0}">Exception</div>
          <div @click="activeTab = 1" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 1}">Breadcrumbs</div>
          <div @click="activeTab = 2" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 2}">Pipeline</div>
          <div @click="activeTab = 3" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 3}">Server</div>
          <div @click="activeTab = 4" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 4}">Request</div>
          <!--<div @click="activeTab = 5" class="http-tabs-item"  :class="{'http-tabs-item__active' : activeTab === 5}">Session</div>-->
          <div @click="activeTab = 6" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 6}">Auth</div>
          <div @click="activeTab = 7" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 7}">Git</div>
          <div @click="activeTab = 8" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 8}">Logs</div>
          <div @click="activeTab = 9" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 9}">Duplicate</div>
          <div @click="activeTab = 100" class="http-tabs-item" :class="{'http-tabs-item__active' : activeTab === 100}">Export</div>
        </div>
        <div class="http-data-body">
          <exception-tab v-if="activeTab === 0" :activeUrl="activeUrl"/>
          <breadcrumbs-tab v-if="activeTab === 1" :activeUrl="activeUrl"/>
          <pipeline-tab v-if="activeTab === 2" :activeUrl="activeUrl"/>
          <server-tab v-if="activeTab === 3" :activeUrl="activeUrl"/>
          <request-tab v-if="activeTab === 4" :activeUrl="activeUrl"/>
          <auth-tab v-if="activeTab === 6" :activeUrl="activeUrl"/>
          <git-tab v-if="activeTab === 7" :activeUrl="activeUrl"/>
          <log-tab v-if="activeTab === 8" :activeUrl="activeUrl"/>
          <duplicate-tab v-if="activeTab === 9" :activeUrl="activeUrl"/>
          <export-tab v-if="activeTab === 100" :activeUrl="activeUrl"/>
        </div>
      </template>
      <div v-else class="http-data-empty">
        <h3>URL not selected</h3>
      </div>
    </div>
  </div>
</template>

<script>
import { ProfilerService } from './ProfilerService';
import BreadcrumbsTab from './Breadcrumbs/BreadcrumbsTab.vue';
import ServerTab from './Server/ServerTab.vue';
import RequestTab from './Request/RequestTab.vue';
import AuthTab from './Auth/AuthTab.vue';
import GitTab from './Git/GitTab.vue';
import ExceptionTab from './Exception/Exception.vue';
import PipelineTab from './Pipeline/PipelineTab.vue';
import ExportTab from './Export/ExportTab.vue';
import LogTab from './Log/LogTab.vue';
import DuplicateTab from './Dublicate/DuplicateTab.vue';

export default {
  name: 'RequestBody',
  components: {
    DuplicateTab,
    LogTab,
    ExportTab,
    PipelineTab,
    ExceptionTab,
    GitTab,
    AuthTab,
    RequestTab,
    ServerTab,
    BreadcrumbsTab,
  },
  data() {
    return {
      profiler: ProfilerService.instance,
      activeTab: 1,
      logDebugMode: false,
    };
  },
  created() {
  },
  methods: {
    openLink(key) {
      if (this.profiler.httpRequests[key].exception) {
        this.activeTab = 0;
      } else {
        this.activeTab = 1;
      }
      this.activeUrl = key;
    },
    toggleUrlList() {
      this.showUrlList = !this.showUrlList;
    },
    resetRequests() {
      if (confirm('Сбросить сохраненную историю?')) {
        this.activeTab = 1;
        this.activeUrl = null;
        this.profiler.resetRequests();
      }
    },
    roundValue(num) {
      return Math.round((num + Number.EPSILON) * 100) / 100;
    },
    formattedTime(time) {
      let t = parseFloat(time);
      if (t < 1) {
        return this.roundValue((t * 1000)) + ' ms';
      }
      return this.roundValue(t) + ' sec';
    },
    getSvgTime(time, title = false) {
      let icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"> <circle cx="12" cy="12" r="10"></circle> <polyline points="12 6 12 12 16 14"></polyline></svg>';
      if (title) {
        icon += 'Time ' + this.formattedTime(time);
      } else {
        icon += this.formattedTime(time);
      }
      return icon;
      
    },
    getSvgMemory(memory, title) {
      let icon = '<svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="4" y="4" width="16" height="16" rx="2" ry="2"></rect><rect x="9" y="9" width="6" height="6"></rect><line x1="9" y1="1" x2="9" y2="4"></line><line x1="15" y1="1" x2="15" y2="4"></line><line x1="9" y1="20" x2="9" y2="23"></line><line x1="15" y1="20" x2="15" y2="23"></line><line x1="20" y1="9" x2="23" y2="9"></line><line x1="20" y1="14" x2="23" y2="14"></line><line x1="1" y1="9" x2="4" y2="9"></line><line x1="1" y1="14" x2="4" y2="14"></line></svg>';
      if (title) {
        icon += 'Memory ' + memory;
      } else {
        icon += memory;
      }
      return icon;
    },
    async importRequest(el) {
      let file = el.target.files[0];
      const fileContent = await file.text();
      (new ProfilerService()).push('imported', 0, JSON.parse(fileContent));
    },
  },
  computed: {
    activeUrl() {
      return this.profiler.activeUrl;
    },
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

.request-body {
  display: flex;
  height: 100%;
  width: 100%;
  
  
  * {
    transition: all .25s;
  }
  
  .http-data-empty {
    display: flex;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    width: 100%;
    height: 100%;
    background-color: #1c1e23;
    color: #8f8f8f;
  }
  
  .http-data {
    display: flex;
    flex-direction: column;
    width: 100%;
    
    
    .http-data-header {
      display: flex;
      background-color: #292a31;
      border-bottom: 1px solid #34373e;
      
      .http-header-badges {
        padding: 10px;
        border-right: 1px solid #34383e;
        
        &__right {
          flex-grow: 1;
          display: flex;
          justify-content: flex-end;
          margin-right: 10px;
          cursor: pointer;
        }
      }
    }
    
    .http-data-tabs {
      display: flex;
      background-color: #282a30;
      
      .http-tabs-item {
        padding: 10px;
        cursor: pointer;
        color: white;
        
        &:hover {
          background-color: #34373e;
        }
        
        &__active {
          background-color: #1c1e23;
        }
      }
    }
    
    .http-data-body {
      padding: 15px;
      font-size: 14px;
      overflow: auto;
      background-color: #1c1e23;
      
      .branch-header {
        display: flex;
        align-items: flex-end;
        padding-left: 30px;
        position: relative;
        
        &:before {
          content: "";
          display: block;
          position: absolute;
          top: 0;
          left: -8px;
          width: 20px;
          height: 100%;
          border-color: currentColor;
          border-right: 2px solid;
          border-top: 2px solid;
          border-top-right-radius: 10px;
        }
        
        &-title {
          display: flex;
          flex-direction: column;
          color: #cfd0d3;
          
          h4 {
            margin-right: 20px;
            margin-bottom: 0;
          }
          
          .branch-header-badges {
            margin-top: 10px;
          }
        }
        
      }
      
      .section-close-branch {
        position: absolute;
        bottom: 30px;
        left: 0;
      }
      
      .toggle-branch-btn {
        width: 25px;
        min-width: 25px;
        height: 25px;
        background-color: rgb(44, 90, 224, .5);
        color: white;
        border: 1px solid #445587;
        border-radius: 3px;
        font-size: 16px;
        font-weight: 900;
        margin-right: 10px;
        margin-top: 30px;
        
        
        &:hover {
          background-color: rgb(44, 90, 224, 1);
        }
      }
      
      .breadcrumbs-list.main-branch {
        padding-left: 0;
        
        > .breadcrumbs-branch {
          &:after,
          &:before {
            display: none;
          }
        }
      }
      
      .breadcrumbs-list {
        display: flex;
        flex-direction: column;
        padding-left: 30px;
        
        
        .breadcrumbs-branch {
          padding-bottom: 15px;
          position: relative;
          
          &:before,
          &:after {
            content: "";
            display: block;
            position: absolute;
            top: -2px;
            /*left: -35px;*/
            left: -20px;
            width: 15px;
            border-color: currentColor;
          }
          
          &:before {
            height: 100%;
            border-left-style: solid;
            border-left-width: 2px;
          }
          
          &:last-child:before {
            height: 0;
          }
          
          &:after {
            height: 29px;
            border-left-style: solid;
            border-left-width: 2px;
            border-bottom-style: solid;
            border-bottom-width: 2px;
            border-bottom-left-radius: 15px;
          }
          
          .breadcrumbs-branch-wrapper {
            padding-top: 25px;
          }
        }
        
        
      }
    }
  }
}

.http-badge-list {
  margin-bottom: 8px;
}

.http-data {
  color: #cfd0d3;
}

.http-badge {
  background-color: #445688;
  color: #cfd0d3;
  padding: 3px 5px;
  margin-right: 10px;
  border-radius: 3px;
  font-size: 13px;
  font-style: normal;
  width: fit-content;
  
  &__level_1 {
    background-color: #987f0380;
  }
  
  &__level_2 {
    background-color: #cb860580;
  }
  
  &__level_3 {
    background-color: #cd4d0780;
  }
  
  &__level_4 {
    background-color: #aa1f0080;
  }
  
  svg {
    margin-right: 5px;
  }
}

.button-open-full-data {
  border: 1px solid #bf9116;
  border-radius: 3px;
  background-color: #ffce424d;
  color: #d7d7d7;
  padding: 0 15px;
  height: 30px;
  width: 100%;
  
  &:hover {
    color: white;
    background-color: #bf9116;
  }
}

</style>

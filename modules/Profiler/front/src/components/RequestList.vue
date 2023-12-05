<template>
    <div class="http-links" :class="{'http-links__hide':!showUrlList}">
      <div class="http-links-header">
        <div class="tracked-head">
          <button @click="toggleUrlList" class="http-links-hide">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">
              <polyline points="15 18 9 12 15 6"></polyline>
            </svg>
          </button>
          <div v-if="showUrlList" class="tracked-head-title">
            Tracked links <span class="tracked-url-count">{{ breadcrumbs.length }}</span>
          </div>
        </div>
        <div v-if="showUrlList">
          <button @click="resetRequests" class="http-links-trash">
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
              <polyline points="3 6 5 6 21 6"></polyline>
              <path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"></path>
            </svg>
          </button>
        </div>
      </div>
      <div class="http-links-list">
        <div
          v-for="(section, key) in breadcrumbs"
          :key="key"
          @click="openLink(key)"
          class="http-links-item"
          :class="{'http-link-active' : activeUrl === key, 'http-link-imported' : section.status === 0, 'http-link-error' : section.status > 200}"
        >
          <div class="link-index" v-tooltip="section.url">
            {{ key + 1 }}
          </div>
          <div class="link-eye">
            <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
              <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"></path>
              <circle cx="12" cy="12" r="3"></circle>
            </svg>
          </div>
          <div class="link-url">
            {{ section.url }}
          </div>
        </div>
      </div>
      <div class="import">
        <input @change="importRequest" type="file" ref="requestUpload" id="requestUpload" style="display: none">
        <button
          @click="$refs.requestUpload.click()"
          class="button-open-full-data"
        >
          Import request
        </button>
      </div>
    </div>
</template>

<script>
import { ProfilerService } from './ProfilerService';

export default {
  name: 'RequestList',
  data() {
    return {
      profiler: ProfilerService.instance,
      activeTab: 1,
      activeUrl: null,
      showUrlList: true,
    };
  },
  methods: {
    openLink(key) {
      if (this.profiler.httpRequests[key].exception) {
        this.activeTab = 0;
      } else {
        this.activeTab = 1;
      }
      this.activeUrl = key;
      this.profiler.activeUrl = this.activeUrl;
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
    async importRequest(el) {
      let file = el.target.files[0];
      const fileContent = await file.text();
      (new ProfilerService()).push('imported', 0, JSON.parse(fileContent));
    },
  },
  created() {
  },
  computed: {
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
.http-links {
  display: flex;
  height: 100%;
  flex-direction: column;
  width: 250px;
  min-width: 250px;
  background-color: #292a31;
  border-right: #101113;
  font-size: 12px;
  
  &.http-links__hide {
    width: 50px;
    min-width: 50px;
    
    .http-links-header {
      
      .tracked-head {
        justify-content: center;
        
        .http-links-hide {
          margin-right: 0;
          
          svg {
            transform: scale(-1, -1);
          }
        }
        
        .tracked-head-title {
          display: none;
        }
      }
      
      
    }
    
    .http-links-list {
      .http-links-item {
        justify-content: center;
        
        .link-url, .link-eye {
          display: none;
        }
        
        .link-index {
          display: block;
        }
      }
    }
  }
  
  .http-links-header {
    background-color: #3d424c;
    padding: 10px 15px;
    display: flex;
    justify-content: space-between;
    color: #cfd0d3;
    font-weight: 900;
    
    .tracked-head {
      display: flex;
      
      .tracked-url-count {
        margin-left: 7px;
        font-size: 14px;
        color: #4a9ebb;
      }
      
      .http-links-hide {
        border-radius: 100%;
        background-color: #ced0d1;
        color: #3d424c;
        margin-right: 10px;
        width: 20px;
        height: 20px;
        padding: 0;
        border: none;
      }
    }
    
    .http-links-trash {
      padding: 0;
      border: none;
      color: #cfd0d3;
      background-color: inherit;
      
      &:hover {
        color: #d93c3c;
      }
    }
  }
  
  .http-links-list {
    display: flex;
    flex-direction: column;
    overflow: auto;
    padding-top: 10px;
    flex: 1;
    
    .http-links-item {
      padding: 5px 10px;
      cursor: pointer;
      display: flex;
      align-items: center;
      
      .link-index {
        display: none;
      }
      
      .link-eye {
        color: #74b565;
        opacity: 0;
        margin-right: 10px;
      }
      
      
      &.http-link-active {
        background-color: #3f5441;
      }
      
      &.http-link-error {
        background-color: #d93c3c7a;
      }
      
      &.http-link-imported {
        background-color: #bf91167a;
      }
      
      &:hover {
        background-color: #2d3444;
        
        .link-eye {
          opacity: 1;
        }
      }
    }
  }
  
  .import {
    padding: 5px 10px;
  }
}
</style>

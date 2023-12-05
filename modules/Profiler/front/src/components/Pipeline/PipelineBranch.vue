<template>
  <div
    :class="[ !root && showDetails ? 'open-branch' : '', node.type ==='branch' ? 'branch-block' : 'branch-item']"
    :style="{borderLeftColor:branchColor}"
    class="branch-block"
  >
    <div v-if="!root && node.type ==='branch'" class="branch-block_head">
      <div class="branch-block_title">
        {{ node.title }}
        <div>
          <span
            :class="getTimeLevel(node.time)"
            class="http-badge"
          >
            {{ getTime(node.time) }}
          </span>
          
          <div @click="showDetails = !showDetails" class="toggle-pipeline-btn">
            <svg v-if="showDetails" xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                 stroke-linecap="round"
                 stroke-linejoin="round">
              <polyline points="18 15 12 9 6 15"></polyline>
            </svg>
            <svg v-else xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                 stroke-linejoin="round">
              <polyline points="6 9 12 15 18 9"></polyline>
            </svg>
          </div>
        </div>
      </div>
      
      <div v-if="node.type ==='branch'" class="pipeline-bar-block">
        <div
          :style="{width:getWidth(node), marginLeft:getOffset(node)}"
          class="pipeline-bar"
        />
      </div>
    </div>
    
    <div v-if="showDetails">
      <template
        v-for="(item, key) in node.breadcrumbs"
      >
        <template v-if="item.type ==='branch'">
          <pipeline-branch
            :key="key"
            :activeUrl="activeUrl"
            :node="item"
          />
        </template>
        <pipeline-item
          :key="key"
          :activeUrl="activeUrl"
          :node="item"
        />
      </template>
    </div>
  </div>
</template>

<script>
import PipelineItem from './PipelineItem.vue';
import { ProfilerService } from '../ProfilerService';

export default {
  name: 'PipelineBranch',
  components: { PipelineItem },
  props: ['node', 'activeUrl', 'root'],
  data() {
    return {
      showDetails: false,
      profiler: ProfilerService.instance,
      branchColor: null
    };
  },
  created() {
    this.showDetails = this.root || false;
    this.branchColor = this.getRandomColor();
  },
  computed: {
    activeUrlData() {
      return this.profiler.httpRequests[this.activeUrl];
    },
  },
  methods: {
    getWidth(item) {
      let width = item.time / this.activeUrlData.debug.executedTime * 100;
      if (width < 0.5) {
        width = 0.5;
      }
      return width + '%';
    },
    getOffset(item) {
      let start = item.startTime - this.activeUrlData.debug.startTime;
      start = start / this.activeUrlData.debug.executedTime;
      let offset = start * 100;
      if (offset > 99.5) {
        offset = 99.5;
      }
      return offset + '%';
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
    
    getPercent(time) {
      let percent = (parseFloat(time) / parseFloat(this.activeUrlData.debug.executedTime)) * 100;
      return this.roundValue(percent) + '%';
    },
    
    getTime(time, title = false) {
      let icon = '';
      if (title) {
        icon += 'Time ' + this.formattedTime(time) + ' (' + this.getPercent(time) + ')';
      } else {
        icon += this.formattedTime(time) + ' (' + this.getPercent(time) + ')';
      }
      return icon;
      
    },
    
    getTimeLevel(time) {
      if (time > 1 && time <= 3) {
        return 'http-badge__level_1';
      }
      if (time > 3 && time <= 5) {
        return 'http-badge__level_2';
      }
      
      if (time > 5 && time <= 10) {
        return 'http-badge__level_3';
      }
      
      if (time > 10) {
        return 'http-badge__level_4';
      }
      
    },
    
    getRandomColor() {
      let colors = ['#4a9ebb', '#2c66ed', '#8318bc', '#b52eb0',
        '#bc281b', '#e1673e', '#e5c451', '#93d754',
        '#67cba1', '#b4dafc', '#bbbbf9', '#cca4fd',
        '#ad8cfc', '#7f51fd', '#fc6434', '#fea722',
        '#bde500', '#5ebb05', '#058264', '#ff8cd1',
        '#feccff', '#f23fa0', '#ae04b3', '#ffff8f',
        '#a5024b', '#41fd90', '#03cdff', '#6e9cfe',
      ];
      return colors[Math.floor(Math.random() * colors.length)] + '80';
    },
  },
};
</script>

<style lang="scss" scoped>

.branch-block {
  width: 100%;
  
  &_head {
    display: flex;
    padding: 10px;
    border-bottom: 1px solid #34383e;
    
    &:hover {
      background-color: #34383e;
    }
  }
  
  &_title {
    width: 220px;
    min-width: 220px;
    border-right: 1px solid #34383e;
    
  }
}

.pipeline-bar-block {
  display: flex;
  width: 100%;
  align-items: center;
  position: relative;
  
  .pipeline-bar {
    background-color: #68af19;
    height: 10px;
    margin-top: 5px;
  }
}

.toggle-pipeline-btn {
  width: 25px;
  min-width: 25px;
  height: 25px;
  background-color: rgb(44 90 224 / 71%);
  color: white;
  border: 1px solid #445587;
  border-radius: 3px;
  display: inline-flex;
  align-items: center;
  justify-content: center;
  
  &:hover {
    background-color: rgb(44, 90, 224, 1);
  }
  
}

.open-branch {
  background-color: #1a39f90d;
  border-left: 2px solid;
  
  .branch-block_head {
    background: black;
  }
  
}

</style>

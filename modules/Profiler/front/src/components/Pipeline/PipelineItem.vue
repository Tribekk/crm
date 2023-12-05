<template>
  <div class="pipeline-item">
    <div class="pipeline-block_head">
      <div class="pipeline-item_title">
        {{ node.title }}
        <div>
        <span
          :class="getTimeLevel(node.time)"
          class="http-badge"
        >
        {{ getTime(node.time) }}
      </span>
          
          <button
            @click="$refs.pipeInfo.show()"
            class="button-full-data ms-2"
          >
            info
          </button>
        </div>
      </div>
      
      <div class="pipeline-bar-block">
        <div
          :style="{width:getWidth,marginLeft:getOffset}"
          class="pipeline-bar"
        />
      </div>
    </div>
    
    <profiler-modal ref="pipeInfo">
      <template v-slot:title>
        Информация
      </template>
      <template v-slot:body>
        <div class="open-full-data">
          <div class="item-data">
            <template v-if="node.type === 'sql'">
              {{ node.meta.query }}
            </template>
          </div>
          <log-unit
            v-if="node.type==='log'"
            :node="node"
            :activeUrl="activeUrl"
          />
          <sql-unit
            v-if="node.type==='sql'"
            :node="node"
            :activeUrl="activeUrl"
          />
          <http-unit
            v-if="node.type==='http'"
            :node="node"
            :activeUrl="activeUrl"
          />
          <cache-unit
            v-if="node.type==='cache'"
            :node="node"
          />
        </div>
      </template>
      <template v-slot:footer>
        <button
          @click="$refs.pipeInfo.hide()"
          type="button"
          class="btn btn_secondary btn-light"
        >
          Закрыть
        </button>
      </template>
    </profiler-modal>
  
  
  </div>
</template>

<script>
import { ProfilerService } from '../ProfilerService';
import HttpUnit from '../Breadcrumbs/units/HttpUnit.vue';
import SqlUnit from '../Breadcrumbs/units/SqlUnit.vue';
import ProfilerModal from '../_components/ProfilerModal/ProfilerModal.vue';
import LogUnit from '../Breadcrumbs/units/LogUnit.vue';
import CacheUnit from '../Breadcrumbs/units/CacheUnit.vue';

export default {
  name: 'PipelineItem',
  components: {
    CacheUnit,
    LogUnit,
    ProfilerModal,
    SqlUnit,
    HttpUnit,
  },
  props: ['node', 'activeUrl'],
  data() {
    return {
      profiler: ProfilerService.instance,
    };
  },
  computed: {
    activeUrlData() {
      return this.profiler.httpRequests[this.activeUrl];
    },
    getWidth() {
      let width = this.node.time / this.activeUrlData.debug.executedTime * 100;
      if (width < 1) {
        width = 1;
      }
      return width + '%';
    },
    getOffset() {
      let start = this.node.startTime - this.activeUrlData.debug.startTime;
      start = start / this.activeUrlData.debug.executedTime;
      let offset = start * 100;
      if (offset > 99.5) {
        offset = 99.5;
      }
      return offset + '%';
    },
  },
  methods: {
    roundValue(num) {
      return Math.round((num + Number.EPSILON) * 100) / 100;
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
  },
};
</script>

<style lang="scss" scoped>
.pipeline-item {
  display: flex;
  border-bottom: 1px solid #34383e;
  
  .pipeline-block_head {
    display: flex;
    padding: 10px;
    width: 100%;
  }
  
  &_title {
    width: 220px;
    min-width: 220px;
    border-right: 1px solid #34383e;
  }
  
  &:hover {
    background-color: rgba(26, 57, 249, 0.1);
  }
}

/*.pipeline-item:nth-child(2n) {
  background-color: #2a2d34;
}*/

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

.button-full-data {
  border: 1px solid #74b666;
  border-radius: 3px;
  background-color: rgba(116, 182, 102, 0.3);
  color: #d7d7d7;
  padding: 0 15px;
  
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

.open-full-data {
  background-color: #3d424c;
  border-radius: 10px;
  padding: 10px;
}

.item-data {
  color: #20b568;
  font-size: 16px;
  font-family: monospace;
  max-width: 500px;
  text-overflow: ellipsis;
  white-space: nowrap;
  overflow: hidden;
}


</style>

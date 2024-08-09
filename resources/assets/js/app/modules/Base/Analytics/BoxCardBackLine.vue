<template>
  <div>
    <div
      v-if="fullSize"
      @click="openBox"
      class="box analytic-box"
    >
      <div class="absolute left-0 right-0 top-0">
        <line-loader v-if="loading"/>
      </div>


      <div class="analytic-box-title">
        <div class="button-blur"></div>
        <div v-if="title !== null" class="analytic-box-title-text">
          {{ title }}
          <div
            v-if="previousValue"
            class="analytic-box-title-text-diff-percent"
            :class="{ 'analytic-box-title-text-diff-percent-red': previousValue > currentValue, 'analytic-box-title-text-diff-percent-green': previousValue < currentValue,}"
          >
            <template v-if="previousValue > currentValue">
              -
            </template>
            <template v-if="previousValue < currentValue">
              +
            </template>
            {{ getPercentDiff() }} %
          </div>
        </div>
        <div v-if="subtitle !== null" class="analytic-box-title-subtext">
          {{ subtitle }}
        </div>

      </div>

      <line-graph
        class="line-graph"
        :items="items"
        :itemsKey="itemsKey"
      />
    </div>

    <modal ref="analyticBoxModal" size="full">
      <template #customBody>
        <div class="box analytic-box-full">
          <div class="absolute left-0 right-0 top-0">
            <line-loader v-if="loading"/>
          </div>
          <div
            v-if="fullSize"
            @click="closeBox"
            class="card-action"
          >
            <i class="pi pi-times" />
          </div>

          <div class="analytic-box-title-header">
            <div class="analytic-box-title">
              <div class="button-blur"></div>
              <div v-if="title !== null" class="analytic-box-title-text">
                {{ title }}
                <div
                  v-if="previousValue"
                  class="analytic-box-title-text-diff-percent"
                  :class="{ 'analytic-box-title-text-diff-percent-red': previousValue > currentValue, 'analytic-box-title-text-diff-percent-green': previousValue < currentValue,}"
                >
                  <template v-if="previousValue > currentValue">
                    -
                  </template>
                  <template v-if="previousValue < currentValue">
                    +
                  </template>
                  {{ getPercentDiff() }} %
                </div>
              </div>
              <div v-if="subtitle !== null" class="analytic-box-title-subtext">
                {{ subtitle }}
              </div>
              <div v-if="currentPeriod" class="analytic-box-title-subtext">
                {{ currentPeriod.dateFrom }} - {{ currentPeriod.dateFrom }}
              </div>
            </div>
            <a
              v-if="downloadLink"
              :href="downloadLink"
              target="_blank"
            >
              Скачать
            </a>
          </div>

          <line-graph
            :items="items"
            :itemsKey="itemsKey"
            :full-size="fullSize"
            :currentPeriod="currentPeriod"
            :previousPeriod="previousPeriod"
            :previousItems="previousItems"
            :dateKey="'date'"
            :height="'400px'"
            class="line-graph"
          />
        </div>
      </template>
    </modal>
  </div>
</template>

<script>
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import LineGraph from "@app/modules/Base/Analytics/LineGraph.vue";

export default {
  name: "BoxCardBackLine",
  components: {
    LineGraph,
    Modal,
    LineLoader
  },
  props: {
    title: {
      default: null
    },
    subtitle: {
      default: null
    },
    loading: {
      default: false
    },
    itemsKey: {
      default: null
    },
    currentPeriod: {
      default: null
    },
    previousPeriod: {
      default: null
    },
    currentValue: {
      default: null
    },
    previousValue: {
      default: null
    },
    items: {
      default: null
    },
    previousItems: {
      default: null
    },
    fullSize: {
      default: true
    },
    downloadLink: {
      default: null
    }
  },
  data() {
    return {
      open: false,
    }
  },

  methods: {
    openBox() {
      this.open = true;
      this.$refs.analyticBoxModal.show();
    },
    closeBox() {
      this.open = false;
      this.$refs.analyticBoxModal.hide();
    },
    getPercentDiff() {
      return (100 * Math.abs((this.previousValue - this.currentValue) / ((this.previousValue + this.currentValue) / 2))).toFixed(2);
    }
  }
}
</script>

<style scoped lang="scss">

.analytic-box {
  height: 160px;
  overflow: hidden;
  cursor: pointer;

  &:hover {
    .line-graph {
      opacity: 1;
    }
  }


  .analytic-box-title {
    display: flex;
    flex-direction: column;
    width: 100%;
    height: 100%;
    align-items: center;
    justify-content: center;


    position: absolute;
    z-index: 20;

    &-text {
      font-size: 40px;
      font-weight: 500;
      z-index: 2;

      box-shadow: 0 0 10px 8px rgba(255, 255, 255, 0.1);
      background-color: rgba(255, 255, 255, 0.1);
      padding: 5px 10px;
      border-radius: 10px;
      backdrop-filter: blur(3px);
      text-align: center;
      display: flex;
      align-items: baseline;
      gap: 10px;
      position: relative;

      &-diff-percent {
        font-size: 16px;
        font-weight: 300;
        margin-left: 5px;
        margin-right: 5px;
        position: absolute;
        bottom: 0px;
        left: 100%;
        top: 0;
        white-space: nowrap;

        &-green {
          color: rgb(var(--color-green-500));
        }

        &-red {
          color: rgb(var(--color-red-500));
        }
      }
    }

    &-subtext {
      font-size: 20px;
      font-weight: 300;
      margin-top: 10px;
      color: rgb(var(--color-gray-500));

      box-shadow: 0 0 10px 8px rgba(255, 255, 255, 0.1);
      background-color: rgba(255, 255, 255, 0.1);
      padding: 5px 10px;
      border-radius: 10px;
      backdrop-filter: blur(3px);

    }

  }

  .line-graph {
    position: absolute;
    bottom: 0;
    opacity: 0.7;
    transition: all .3s;
    width: 100%;
    left: 0%;
    z-index: 2;
  }

}

@media (max-width: 768px) {
  .analytic-box {
    height: 120px;

    .analytic-box-title {

      &-text {
        font-size: 34px;
        text-align: center;
      }

      &-subtext {
        font-size: 16px;
        font-weight: 300;
        text-align: center;
      }
    }
  }
}

.analytic-box-full {
  max-height: 90%;
  overflow: hidden;


  &:hover {
    .line-graph {
      opacity: 1;
    }
  }

  .analytic-box-title-header {
    padding: 20px;
    display: flex;
    justify-content: space-between;
    align-items: flex-end;

    .analytic-box-title {

      &-text {
        font-size: 62px;
        line-height: 64px;
        font-weight: 700;
        color: rgb(var(--color-gray-700));
        display: flex;
        align-items: baseline;

        &-diff-percent {
          font-size: 28px;
          font-weight: 300;
          margin-right: 5px;
          white-space: nowrap;
          margin-left: 20px;

          &-green {
            color: rgb(var(--color-green-500));
          }

          &-red {
            color: rgb(var(--color-red-500));
          }
        }
      }

      &-subtext {
        font-size: 24px;
        font-weight: 200;
        margin-top: 10px;
        color: rgb(var(--color-gray-400));
      }

    }
  }


  .line-graph {
    transition: all .3s;
    width: 100%;
    left: 0%;
    z-index: 2;
    padding-bottom: 4px;
  }
}

.card-action {
  position: absolute;
  right: 8px;
  top: 8px;
  color: rgb(var(--color-gray-300));
  cursor: pointer;
  z-index: 25;

  svg {
    width: 24px;
    height: 24px;
  }

  &:hover {
    color: rgb(var(--color-gray-600));
  }
}

@media (max-width: 768px) {
  .analytic-box-full {
    height: 100%;
    max-height: 100%;
    display: flex;
    flex-direction: column;
    justify-content: space-between;
  }
}
</style>

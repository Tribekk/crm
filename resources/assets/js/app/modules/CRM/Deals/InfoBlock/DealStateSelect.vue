<template>
  <div>
    <div v-if="disable" class="filter-button filter-tag btn btn-sm mt-2">
      {{ state ? state.title : '-' }}
    </div>
    <v-dropdown v-else ref="dropdown">
      <div class="filter-button filter-tag btn btn-sm mt-2">
        {{ state ? state.title : '-' }}
        <i class="pi pi-angle-down ml-2"/>
      </div>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content">
            <template v-if="!selectedBoard">
              <div v-for="item in boardVerbose">
                <button class="btn btn-sm mb-2" @click="selectBoard(item)">{{ item.title }}</button>
              </div>
            </template>
            <template v-else>
              <div v-for="item in selectedBoard.states">
                <button
                    :class="`btn-${item.color}`"
                    class="btn btn-sm mb-2"
                    @click="selectState(item)"
                >
                  {{ item.title }}
                </button>
              </div>
              <div class="text-right">
                <button
                    class="btn btn-sm mb-2"
                    @click="selectedBoard = null"
                >
                  <i class="pi pi-arrow-left mr-2"/>
                  Назад
                </button>
              </div>
            </template>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>
<script>

import YoDatePicker from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";
import {mapGetters} from "vuex";

export default {
  name: "DealStateSelect",
  components: {YoDatePicker},
  props: {
    value: {
      type: Object,
      required: true,
    },
    disable: {
      type: Boolean,
      default: false,
    },
  },
  data() {
    return {
      state: null,
      selectedBoard: null,
    }
  },
  computed: {
    ...mapGetters({
      boardVerbose: 'list/boardVerbose',
    }),
  },
  async mounted() {
    await this.$store.dispatch('list/loadBoardVerbose')
    this.setState();
  },
  methods: {
    setState() {
      this.state = null;
      Object.values(this.boardVerbose).forEach((board) => {
        const state = board.states.find(s => s.id === this.value.id);
        if (state) {
          this.state = {...state};
        }
      });
    },
    selectBoard(board) {
      this.selectedBoard = {...board};
    },
    selectState(state) {
      this.$emit('change', {
        board: this.selectedBoard,
        state
      });
      this.selectedBoard = null;
      this.$refs.dropdown.hide()
    },
  },
  watch: {
    value: {
      deep: true,
      handler() {
        this.setState();
      }
    },
  },
}
</script>
<style lang="scss" scoped>

.btn-blue {
  background: #00b2ff;
}

.btn-green {
  background: green;
  color: #ffffff;
}

.btn-red {
  background: #ff0c0c;
}

.btn-yellow {
  background: #ffd91b;
}

.btn-yellow-light {
  background: rgba(255, 217, 27, 0.4);
}

.btn-pink {
  background: #f5dcd8;
}

.btn-purple {
  background: #e3b9ec;
}

.btn-purple-light {
  background: #d6d4f0;
}

.btn-orange {
  background: #f0b0b0;
}

.btn-gray {
  background: #bfbfbf;
}
</style>

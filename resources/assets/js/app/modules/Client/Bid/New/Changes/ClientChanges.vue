<template>
  <div>
    <template v-if="!dataLoading">
      <template v-if="showChangesNavigation">
        <div class="nav-buttons">
          <button
            v-for="change in changes"
            @click="setActiveChange(change)"
            :key="change.changeNumber"
            :class="{_active:activeChangeNumber === change.changeNumber}"
            class="btn btn-primary _sm "
          >
            Изменение #{{ change.changeNumber }}
          </button>
        </div>
      </template>
      <div class="mt-3">
        <template
          v-for="change in changes"
        >
          <change-block
            v-if="change.changeNumber === activeChangeNumber"
            :key="change.id"
            :change-data="change"
          />
        </template>
      </div>
      <div
        v-if="canRequestChanges"
        class="row mt-4"
      >
        <div class="col-12">
          <button
            @click="confirmChangesRequest"
            class="btn _sm _info "
          >
            {{ requestButtonText }}
          </button>
        </div>
      </div>
    </template>

    <line-loader v-else/>

  </div>
</template>

<script>
import {mapGetters} from "vuex";
import ChangeBlock from "@app/modules/Client/Bid/New/Changes/ChangeBlock/ChangeBlock.vue";
import _ from 'lodash';
import ApiChangesService from "@/js/api/Bid/ChangesService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";

export default {
  name: "ClientChanges",
  components: {LineLoader, ChangeBlock},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    showChangesNavigation() {
      return this.changes.length > 1;
    },
    canRequestChanges() {
      return this.changes.every(change => change.changeStatus === 4);
    },
    requestButtonText() {
      if (this.changes.length === 0) {
        return 'Запросить изменение';
      }
      return 'Запросить новое изменение';
    }
  },
  data() {
    return {
      changes: [],
      activeChangeNumber: null,
      dataLoading: false,
    }
  },
  created() {
    this.getChanges();
  },
  methods: {
    setActiveChange(change) {
      this.activeChangeNumber = change.changeNumber;
    },
    getChanges() {
      this.setDataLoading(true);
      return ApiChangesService.getChanges(this.bid.id)
        .then(changes => {
          this.changes = changes;
          this.applyActiveChangeNumber();
        })
        .catch(e => {
          console.error(e);
        })
        .finally(() => this.setDataLoading(false));
    },
    applyActiveChangeNumber() {
      this.activeChangeNumber = _.last(this.changes)?.changeNumber || 0;
    },
    setDataLoading(value) {
      this.dataLoading = value;
    },
    requestChange() {
      this.$loader.show();
      return ApiChangesService.createChange(this.bid.id)
        .then(change => {
          this.changes.push(change);
          this.applyActiveChangeNumber();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    },
    confirmChangesRequest() {
      return ConfirmModal.show({
        title: 'Изменения в гарантию',
        message: 'Вы хотите запросить перевыпуск у банка?',
        declineText: 'Нет',
        confirmText: 'Да, запросить перевыпуск',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.requestChange();
        }
      });
    }
  },
}
</script>
<style lang="scss" scoped>
.nav-buttons {

  .btn {
    &._active {
      background-color: var(--color-gray-200);
    }
  }
}
</style>

<template>
  <section>
    <h3 class="text-lg font-medium">Отправка документов</h3>
    <div class="row mt-2">
      <div class="col-sm-4">
        <div class="form-control">
          <label for="package-list">Пакеты документов</label>
          <multi-select
            v-model="selectedPackageList"
            :options="packageList"
            :multiple="true"
            :searchable="false"
            :clear-on-select="false"
            :close-on-select="false"
            id="package-list"
            class="form-control"
            label="title"
            track-by="id"
            placeholder="Выберите пакеты документов"
            select-label="Выбрать"
            selected-label="Выбран"
            deselect-label="Удалить"
          />
        </div>
      </div>
      <div class="col-sm-4">
        <div class="form-control">
          <label for="bids-list">Номера заявок</label>
          <multi-select
            v-model="selectedBidsList"
            :options="bidNumbersList"
            :multiple="true"
            :searchable="false"
            :clear-on-select="false"
            :close-on-select="false"
            id="bids-list"
            class="form-control"
            label="numberRequest"
            track-by="id"
            placeholder="Выберите заявки"
            select-label="Выбрать"
            selected-label="Выбран"
            deselect-label="Удалить"
          >
            <template slot="selection" slot-scope="{ values, isOpen }">
              <div>
                <span v-if="values.length === 1" class="multiselect__single">{{ values[0].numberRequest }}</span>
                <span v-else-if="values.length > 1" class="multiselect__single">{{ values.length }} выбрано</span>
                <span v-else-if="values.length === 0 && isOpen" class="multiselect__single">0 выбрано</span>
              </div>
            </template>

          </multi-select>
        </div>
      </div>
    </div>
    <div class="row mt-2">
      <div class="col-12">
        <yo-button
          @click="onSendButtonClick"
          :disabled="isSendButtonDisabled"
          class="mt-2"
          class-list="btn-primary"
          label="Отправить в банк"
        />
      </div>
    </div>
  </section>
</template>

<script>
import MultiSelect from 'vue-multiselect';
import {BidPackageTypeEnum} from "@/js/api/Enums/EnumList";
import {mapGetters} from "vuex";
import YoButton from "@app/components/_ui/YoButton.vue";

export default {
  name: "DocumentsSection",
  components: {
    YoButton,
    MultiSelect,
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    packageList() {
      return BidPackageTypeEnum.array().filter(item => item.id !== BidPackageTypeEnum.ISSUE.getId())
    },
    bidNumbersList() {
      if (this.bid.attachedBids.length === 0) {
        return [{id: this.bid.id, numberRequest: this.bid.number_request}];
      }
      return this.bid.attachedBids.map(bid => ({id: bid.id, numberRequest: bid.numberRequest}));
    },
    isSendButtonDisabled() {
      return this.selectedBidsList.length === 0 || this.selectedPackageList.length === 0;
    },
  },
  data() {
    return {
      selectedPackageList: [],
      selectedBidsList: [],
    }
  },
  created() {
    this.selectedPackageList = [...this.packageList];
    this.selectedBidsList = [{id: this.bid.id, numberRequest: this.bid.number_request}];
  },
  methods: {
    onSendButtonClick() {
      const packageList = this.selectedPackageList.map(item => item.id);

      this.$emit('on-send', {packageList, bidList: this.selectedBidsList})
    }
  }
}
</script>

<style lang="scss" scoped>
::v-deep .multiselect {
  height: 42px;
  min-height: 42px;

  .multiselect__tags {
    height: 42px;
    padding: 6px;
    min-height: 42px;
    background-size: 10px;

    .multiselect__single {
      font-size: 0.875rem;
    }

    .multiselect__tag {
      height: 28px;
      font-size: 0.875rem;
      line-height: 25px;

      .multiselect__tag-icon {
        &:after {
          line-height: 33px;
        }
      }
    }

    .multiselect__placeholder {
      margin-bottom: inherit;
      line-height: 31px;
    }
  }
}
</style>

<template>
  <div class="p-4 mt-2">
    <div v-if="isNewDeal" class="alert alert-secondary">
      Необходимо сохранить сделку
    </div>
    <div v-else>
      <div v-if="dealBids.length === 0" class="alert alert-secondary">
        Для данного лида не было создано ни одной заявки
      </div>
      <div class="text-xl text-gray-400 col-span-3 mt-6 mb-2">
        Подача заявки
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Продукт</div>
      <div class="col-span-2">
        <yo-select
          v-model="bid.product"
          :list="productList"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Тип заявки</div>
      <div class="col-span-2">
        <yo-select
          v-model="bid.type"
          :list="typeList"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Закупка</div>
      <div class="col-span-2">
        <yo-input
          v-model="bid.purchase"
          placeholder="Номер закупки"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Сумма заявки</div>
      <div class="col-span-2">
        <yo-currency-input
          v-model="bid.sum"
          placeholder="Введите сумму заявки"
        />
      </div>
      <div class="col-span-1 text-gray-400 mt-2">Дата окончания</div>
      <div class="col-span-2">
        <yo-date
          v-model="bid.finishDate"
          placeholder="Дата окончания"
        />
      </div>
      <div class="flex items-center justify-end w-100 mb-4 mt-2">
        <button @click="create" class="btn btn-primary btn-sm inline-block items-center flex">
          <i class="pi pi-plus-circle mr-2"/>
          Подать заявку
        </button>
      </div>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters} from "vuex";
import YoFile from "@app/components/_ui/YoFile.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import _ from "lodash";
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "YoFinSection",
  components: {YoSelect, YoDatePicker, YoFile},
  data() {
    return {
      bid: {
        product: 0,
        type: 0,
        sum: null,
        finishDate: null,
        purchase: null,
      },
      productList: _.map(Object.values(ContractTypesEnum), item => ({ label: item.fullTitle, value: item.id   }))
    };
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealBids: 'deal/dealBids',
    }),
    dealId() {
      return this.$route.params.id
    },
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
    typeList() {
      if (this.bid.product === undefined) {
        return [];
      }
      return Object.values(BgTypesEnum).filter(t => t.contract_types.includes(this.bid.product)).map(type => {
        return { label: type.name, value: type.value }
      });
    },
  },
  methods: {
    ...mapActions({
      loadBids: 'deal/loadBids',
      createBid: 'deal/createBid',
    }),
    async create() {
      const response = await this.createBid({
        ...this.bid, dealId: this.dealId
      })
    },
  },
  watch: {
    dealId: {
      immediate: true,
      handler(dealId) {
        if (!this.isNewDeal && dealId) {
          this.loadBids(dealId);
          this.bid.sum = this.deal.execSum;
        }
      }
    }
  }
}
</script>

<style scoped lang="scss">

</style>

<template>
  <div>

<!--    <div class="bid-timeline">-->
<!--      <ul-->
<!--        v-if="history"-->
<!--        class="bid-timeline_list"-->
<!--      >-->
<!--        <li-->
<!--          v-for="item in getHistory"-->
<!--          :key="'item'+item.id"-->
<!--          class="rb-item"-->
<!--          :class="{'status-skipping' :  item.event === 'skipping-status'}"-->
<!--        >-->
<!--          <div v-if="item.created_at" class="timestamp">-->
<!--            {{ item.created_at | dateFormat }}-->
<!--          </div>-->
<!--          <div class="item-title">-->
<!--            {{ item.description }}-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'change-bid-status' || item.event === 'skipping-status' || item.event === 'change-status-via-cp'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            Переход из-->
<!--            <span class="item-description_bold">{{ getBidStatusesTitle(item.properties.old.status) }}</span>-->
<!--            в-->
<!--            <span class="item-description_bold">{{ getBidStatusesTitle(item.properties.attributes.status) }}</span>-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'bid-user-change'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            С-->
<!--            <span class="item-description_bold">{{ item.properties.old.user_id }}</span>-->
<!--            на-->
<!--            <span class="item-description_bold">{{ item.properties.attributes.user_id }}</span>-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'change-contract-type-via-cp'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            Переход из-->
<!--            <span-->
<!--              class="item-description_bold">{{ ContractTypeEnum.from(item.properties.old.contract_type).getTitle() }}</span>-->
<!--            в-->
<!--            <span class="item-description_bold">{{ ContractTypeEnum.from(item.properties.attributes.contract_type).getTitle() }}</span>-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'change-bid-type-via-cp'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            Переход из-->
<!--            <span-->
<!--              class="item-description_bold">{{ BidTypeEnum.from(item.properties.old.bg_type).getTitle() }}</span>-->
<!--            в-->
<!--            <span class="item-description_bold">{{ BidTypeEnum.from(item.properties.attributes.bg_type).getTitle() }}</span>-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'change-bank-bid-after-decline'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            Заявка-->
<!--            <span-->
<!--              class="item-description_bold">-->
<!--              {{ getBankBySlug(item.properties.old.bank_slug).title }}({{ item.properties.old.external_id }})-->
<!--            </span>-->
<!--            была переведена в-->
<!--            <span class="item-description_bold">-->
<!--              {{ getBankBySlug(item.properties.attributes.bank_slug).title }}({{ item.properties.attributes.external_id }})-->
<!--            </span>-->
<!--          </div>-->
<!--          <div-->
<!--            v-if="item.event === 'change-bidding-law-via-cp'"-->
<!--            class="item-description"-->
<!--          >-->
<!--            Переход из-->
<!--            <span-->
<!--              class="item-description_bold">{{ item.properties.old.bidding_law }}</span>-->
<!--            в-->
<!--            <span class="item-description_bold">{{ item.properties.attributes.bidding_law }}</span>-->
<!--          </div>-->
<!--          <div v-if="item.properties?.attributes?.comment">-->
<!--            Комментарий-->
<!--            <span class="item-description_bold">{{ item.properties.attributes.comment }}</span>-->
<!--          </div>-->

<!--        </li>-->

<!--      </ul>-->
<!--    </div>-->
  </div>
</template>

<script>
import { mapGetters } from "vuex";
import ApiHistoryService from "@/js/api/Bid/HistoryService";
import { format, parseISO } from "date-fns";
import { getBidStatusesTitle } from "@/js/api/Enums/BidStatusesEnum";
import {ContractTypeEnum, BidTypeEnum} from "@/js/api/Enums/EnumList";
import { getBankBySlug } from "@/js/api/Enums/BankSlugEnum";

export default {
  name: "Index",
  data() {
    return {
      history: null,
      // ContractTypeEnum,
      // BidTypeEnum,
      // getBankBySlug,
    }
  },
  filters: {
    // dateFormat(v) {
    //   if (!v) return '-';
    //   return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    // },
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  //   getHistory() {
  //     let result = []
  //     let prevStatus = null;
  //     this.history.forEach((item, key) => {
  //       console.log(item, key);
  //
  //       if (item.event !== 'change-bid-status') {
  //         result.push(item)
  //         return;
  //       }
  //       if (!prevStatus) {
  //         prevStatus = item
  //         result.push(item)
  //         return;
  //       }
  //       if (prevStatus.properties.attributes.status !== item.properties.old.status) {
  //         result.push({
  //           description: 'Пропущен переход',
  //           event: 'skipping-status',
  //           properties: {
  //             old: {status: prevStatus.properties.attributes.status},
  //             attributes: {status: item.properties.old.status}
  //           }
  //         })
  //       }
  //       prevStatus = item
  //       result.push(item)
  //     })
  //     return result
  //   }
  },
  async created() {
    this.history = await ApiHistoryService.getHistory(this.bid.id);
  },
  // methods: {
  //   getBidStatusesTitle,
  // }
}
</script>

<style lang="scss" scoped>

.bid-timeline{
  margin-top: 30px;
  margin-left: 35px;
}
.bid-timeline .bid-timeline_list {
  padding: 0;
  display: inline-block;
}

.bid-timeline .bid-timeline_list li {
  list-style: none;
  margin: auto;
  min-height: 50px;
  border-left: 1px dashed rgb(var(--color-gray-400));
  padding: 0 0 50px 30px;
  position: relative;
}

.bid-timeline .bid-timeline_list li:last-child {
  border-left: 0;
}

.bid-timeline .bid-timeline_list li::before {
  position: absolute;
  left: -18px;
  top: -5px;
  content: " ";
  border: 8px solid rgb(var(--color-primary));
  border-radius: 500%;
  background-color: rgb(var(--color-white));
  height: 32px;
  width: 32px;
  transition: all 500ms ease-in-out;
}

.bid-timeline .bid-timeline_list li:hover::before {
  background-color: rgb(var(--color-red-500));
  transition: all 1000ms ease-in-out;
}

.bid-timeline_list li .timestamp {
  color: rgb(var(--color-primary));
  position: relative;
  width: 100px;
  font-size: 12px;
}

.bid-timeline_list li .item-title {
  color: rgb(var(--color-gray-800));
  font-size: 16px;
}

.bid-timeline_list li .item-description {
  color: rgb(var(--color-gray-600));
  font-size: 14px;
}

.bid-timeline_list li .item-description .item-description_bold {
  color: rgb(var(--color-black));
}

.bid-timeline_list li.status-skipping {
  &:before {
    border: 8px solid rgb(var(--color-red-600));
    background-color: rgb(var(--color-white));
  }

  .item-title {
    font-size: 14px;
    color: rgb(var(--color-red-700));
  }

}

</style>

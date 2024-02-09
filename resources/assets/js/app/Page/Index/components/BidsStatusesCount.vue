<template>
  <div class="grid grid-cols-12 gap-6">
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <router-link :to="getRouter(BidStatusEnum.STATUS_PROPOSAL_SENT.id)">
        <div class="report-box zoom-in">
          <div class="box p-5">
            <div class="flex">
              <svg-check-decagram class="lucide report-box__icon text-success"/>
            </div>
            <div class="text-3xl font-medium leading-8 mt-6 text-black">
              {{ getStatusAmount(BidStatusEnum.STATUS_PROPOSAL_SENT.id) }}
            </div>
            <div class="text-base text-slate-500 mt-1">
              {{ getBidStatusesTitle(BidStatusEnum.STATUS_PROPOSAL_SENT.id) }}
            </div>
          </div>
        </div>
      </router-link>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <router-link :to="getRouter(BidStatusEnum.STATUS_RETURNED_TO_REWORK.id)">
        <div class="report-box zoom-in">
          <div class="box p-5">
            <div class="flex">
              <svg-refresh class="lucide report-box__icon text-pending"/>
            </div>
            <div class="text-3xl font-medium leading-8 mt-6 text-black">
              {{ getStatusAmount(BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) }}
            </div>
            <div class="text-base text-slate-500 mt-1">
              {{ getBidStatusesTitle(BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) }}
            </div>
          </div>
        </div>
      </router-link>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <router-link :to="getRouter(BidStatusEnum.STATUS_PASSED_TO_BANK.id)">
        <div class="report-box zoom-in">
          <div class="box p-5">
            <div class="flex">
              <svg-email-fast class="lucide report-box__icon text-warning"/>
            </div>
            <div class="text-3xl font-medium leading-8 mt-6 text-black">
              {{ getStatusAmount(BidStatusEnum.STATUS_PASSED_TO_BANK.id) }}
            </div>
            <div class="text-base text-slate-500 mt-1">
              {{ getBidStatusesTitle(BidStatusEnum.STATUS_PASSED_TO_BANK.id) }}
            </div>
          </div>
        </div>
      </router-link>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <router-link :to="getRouter(BidStatusEnum.STATUS_REVIEW.id)">
        <div class="report-box zoom-in">
          <div class="box p-5">
            <div class="flex">
              <svg-text-box-search class="lucide report-box__icon text-primary"/>
            </div>
            <div class="text-3xl font-medium leading-8 mt-6 text-black">
              {{ getStatusAmount(BidStatusEnum.STATUS_REVIEW.id) }}
            </div>
            <div class="text-base text-slate-500 mt-1">
              {{ getBidStatusesTitle(BidStatusEnum.STATUS_REVIEW.id) }}
            </div>
          </div>
        </div>
      </router-link>
    </div>
  </div>
</template>

<script>
import SvgCheckDecagram from "@app/components/svg/SvgCheckDecagram.vue";
import SvgEmailFast from "@app/components/svg/SvgEmailFast.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgTextBoxSearch from "@app/components/svg/SvgTextBoxSearch.vue";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import ApiStatisticsService from "@/js/api/StatisticsService";
import {getBidStatusesTitle} from "@/js/api/Enums/BidStatusesEnum";

export default {
  name: "BidStatusesCount",
  computed: {
    BidStatusEnum() {
      return BidStatusEnum;
    },
  },
  components: {SvgTextBoxSearch, SvgRefresh, SvgEmailFast, SvgCheckDecagram},
  data() {
    return {
      statusAmount: [],
    };
  },
  async created() {
    await this.loadItems()
  },
  methods: {
    getBidStatusesTitle,
    async loadItems() {
      await ApiStatisticsService.bidsStatusesCount().then(result => {
        this.statusAmount = result;
      });
    },
    getStatusAmount(status) {
      const currentStatus = this.statusAmount.find(item => item.status === status);
      return currentStatus ? currentStatus.amount : 0;
    },
    getRouter(status) {
      if (this.$store.getters["user/isEmployee"]) {
        return { name: 'manager-bid-list', query: { status }};
      }
      return { name: 'bid-list', query: { status }};
    },
  },
}
</script>

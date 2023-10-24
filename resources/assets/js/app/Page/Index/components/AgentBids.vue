<template>
  <div class="grid grid-cols-12 gap-6">
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-check-decagram class="lucide report-box__icon text-success"/>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ getStatusAmount(5) }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Согласование
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-refresh class="lucide report-box__icon text-pending"/>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ getStatusAmount(13) }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Доработка
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-email-fast class="lucide report-box__icon text-warning"/>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ getStatusAmount(3) }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Направлена
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-6 lg:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-text-box-search class="lucide report-box__icon text-primary"/>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ getStatusAmount(20) }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Рассмотрение
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ApiBidService from "@/js/api/BidService";
import SvgCheckDecagram from "@app/components/svg/SvgCheckDecagram.vue";
import SvgEmailFast from "@app/components/svg/SvgEmailFast.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgTextBoxSearch from "@app/components/svg/SvgTextBoxSearch.vue";

export default {
  name: "AgentBids",
  components: {SvgTextBoxSearch, SvgRefresh, SvgEmailFast, SvgCheckDecagram},
  data() {
    return {
      activeBids: {},
      currentBidStatuses: [],
    }
  },
  methods: {
    async loadItems() {
      ApiBidService.currentBidStatuses()
        .then(result => {
          this.currentBidStatuses = result;
        });
    },
    getStatusAmount(status) {
      if (!this.currentBidStatuses || this.currentBidStatuses.length === 0) {
        return 0;
      }

      let currentStatus = this.currentBidStatuses.filter(item => item.status === status)[0];
      if (!currentStatus) {
        return 0;
      }
      return currentStatus.amount;
    }
  },
  created() {
    this.loadItems();
  }

}
</script>

<style scoped>

</style>

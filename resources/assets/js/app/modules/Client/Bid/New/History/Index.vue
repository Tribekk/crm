<template>
  <div>
    <div v-for="item in history" class="box mt-4 p-4">
      <div class="row">
        <div class="col-2">
          {{ date(item) }}
        </div>
        <div class="col-2 text-gray-400">
          {{ time(item) }}
        </div>
        <div class="col-4" v-html="event(item)"></div>
        <div class="col-2" v-html="before(item)"></div>
        <div class="col-2" v-html="after(item)"></div>
      </div>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import ApiHistoryService from "@/js/api/Bid/HistoryService";
import SvgChat from "@app/components/svg/SvgChat.vue";
import moment from "moment";
import {
  BidStatusEnum
} from "@/js/api/Enums/EnumList";

export default {
  name: "Index",
  components: {SvgChat},
  data() {
    return {
      BidStatusEnum,
      history: null,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  async created() {
    this.history = await ApiHistoryService.getHistory(this.bid.id);
  },
  methods: {
    date(item) {
      return moment(item.datetime).format('DD.MM.YYYY');
    },
    time(item) {
      return moment(item.datetime).format('HH:mm:ss');
    },
    event(item) {
      return item.event;
    },
    before(item) {
      if (item.event === 'Смена статуса') {
        const status = BidStatusEnum.from(item.data.old).getTitle();
        return `<span class="badge badge-secondary">${status}</span>`;
      }
      return '';
    },
    after(item) {
      if (item.event === 'Смена статуса') {
        const status = BidStatusEnum.from(item.data.new).getTitle();
        return `<span class="badge badge-success">${status}</span>`;
      }
      return '';
    },
  }
}
</script>

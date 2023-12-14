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
        <div class="col-8">
          {{ item.event }}
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {mapGetters} from "vuex";
import ApiHistoryService from "@/js/api/Bid/HistoryService";
import SvgChat from "@app/components/svg/SvgChat.vue";
import moment from "moment";

export default {
  name: "Index",
  components: {SvgChat},
  data() {
    return {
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
  }
}
</script>

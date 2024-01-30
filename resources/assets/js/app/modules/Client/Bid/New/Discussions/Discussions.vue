<template>
  <div>
    <template v-if="dataLoaded">
      <chat-block />
    </template>
    <template v-else>
      <line-loader/>
    </template>
  </div>
</template>

<script>
import {mapActions, mapGetters} from 'vuex';
import ChatBlock from "@app/modules/Client/Bid/New/Discussions/ChatBlock/ChatBlock.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";

export default {
  name: "Discussions",
  components: {LineLoader, ChatBlock},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      discussion: 'bid/discussion',
      discussionSignInfo: 'bid/discussionSignInfo',
    }),
    chatMessageCount() {
      return this.bid.chatMessages.filter(message => !message.is_viewed).length;
    },
  },
  data() {
    return {
      dataLoaded: false,
    }
  },
  created() {
    Promise.all([
      this.loadDiscussion(this.bid.id),
    ]).then(() => this.dataLoaded = true);
    if (this.chatMessageCount > 0) {
      ApiDiscussionService.readChat(this.bid.id).then((chatMessages) => {
        this.$store.commit('bid/setBidChatMessages', chatMessages);
      });
    }
  },
  methods: {
    ...mapActions({loadDiscussion: 'bid/loadDiscussion'}),
  }
}
</script>

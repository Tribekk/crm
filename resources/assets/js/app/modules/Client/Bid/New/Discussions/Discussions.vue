<template>
  <div>
    <template v-if="dataLoaded">
      <signing-block
        v-if="isSigning"
      />
      <chat-block
        v-if="showChatBlock"
      />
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
import SigningBlock from "@app/modules/Client/Bid/New/Discussions/SigningBlock/SigningBlock.vue";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";

export default {
  name: "Discussions",
  components: {SigningBlock, LineLoader, ChatBlock},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      discussion: 'bid/discussion',
      discussionSignInfo: 'bid/discussionSignInfo',
    }),
    isSigning() {
      return this.discussionSignInfo?.isSigning === true;
    },
    showChatBlock() {
      // чат не должен отображаться у клиента, который подписывает документы
      if (this.$store.getters['user/userForSign']) {
        return false
      }

      return !this.isSigning;
    },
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
    Promise.all(
      [
        this.loadDiscussion(this.bid.id),
        this.loadDiscussionSigningInfo(this.bid.id),
      ]
    ).then(() => this.dataLoaded = true);

    if (this.chatMessageCount > 0) {
      ApiDiscussionService.readChat(this.bid.id).then((chatMessages) => {
        this.$store.commit('bid/setBidChatMessages', chatMessages);
      });
    }
  },
  methods: {
    ...mapActions(
      {
        loadDiscussion: 'bid/loadDiscussion',
        loadDiscussionSigningInfo: 'bid/loadDiscussionSigningInfo',
      }
    )
  }
}
</script>

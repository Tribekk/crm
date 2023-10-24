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
    }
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

    if (this.bid.have_unread_messages) {
      ApiDiscussionService.readChat(this.bid.id)
        .then(() => {
          this.bid.have_unread_messages = false
        })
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

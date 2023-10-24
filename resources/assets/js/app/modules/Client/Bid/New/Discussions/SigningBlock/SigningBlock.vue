<template>
  <div>
    <div class="row  items-center">
      <div class="col-12">
        <h4>Подписание документов</h4>
      </div>
    </div>
    <div v-if="hasDocuments" class="documents-list">
      <div
        v-for="(file, index) in documents"
        :key="index"
        class="row  items-center"
      >
        <div class="col-8">
          {{ file.originalName }}
        </div>
        <div class="col-4 text-right">
          <yo-button
            :href="makeDownloadUrl(file.storedName, file.originalName, file.messageId)"
            label="Скачать"
            class-list="btn-primary _sm"
          />
        </div>
      </div>
      <div class="buttons-wrapper">
        <yo-button
          v-if="showSignButton"
          @click.prevent="handleSigning"
          label="Подписать"
          class-list="btn btn-primary _sm"
        />
        <yo-button
          v-else-if="showCopySignLinkButton"
          @click="obtainClientSigningHash"
          label="Сформировать ссылку на подписание"
          class-list="_sm _success"
        />
        <yo-button
          v-if="showCancelSend"
          @click.prevent="confirmCancelMessageSend"
          label="Отменить отправку"
          class-list="btn _danger _sm"
        />
      </div>
      <signer-link-block
        v-if="signing.link"
        :sign-link="signing.link"
        class="mt-4"
      />
    </div>
    <template v-else>
      <div class="row">
        <div class="col-12">
          Отсутствуют документы для подписания
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import YoButton from "@app/components/_ui/YoButton.vue";
import Ecp from "@app/components/Business/Ecp";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";
import confirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import SignerLinkBlock from "@app/components/Business/Bid/_components/SignerLinkBlock.vue";
import ApiBidService from "@/js/api/Bid/BidService";
import AuthorizationService from "@/js/api/Base/AuthorizationService";

export default {
  name: "SigningBlock",
  components: {SignerLinkBlock, YoButton},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      discussionSignInfo: 'bid/discussionSignInfo',
    }),
    documents() {
      return this.discussionSignInfo.documents;
    },
    hasDocuments() {
      return this.documents.length > 0;
    },
    showSignButton() {
      return this.$store.getters['user/isClient'];
    },
    showCopySignLinkButton() {
      if (
        !this.$store.getters['user/isAgent']
        && !this.$store.getters['user/isSubAgent']
        && !this.$store.getters['user/hasPermission']('bids.read-all')
      ) {
        return false;
      }
      return !this.signing.hash;
    },
    showCancelSend() {
      return !this.$store.getters['user/userForSign'];
    }
  },
  data() {
    return {
      ecp: new Ecp(),
      signing: {
        link: null,
      },
    }
  },
  created() {
    this.prepareEcpEvents();
  },
  methods: {
    ...mapActions(
      {
        loadDiscussion: 'bid/loadDiscussion',
        loadDiscussionSigningInfo: 'bid/loadDiscussionSigningInfo',
      }
    ),
    async signDocuments() {
      this.$loader.show();
      try {
        const certificateInfo = this.ecp.getSelectedCertificate();
        const documents = await ApiDiscussionService.getBase64Documents(this.bid.id);
        const list = [];

        for (const document of documents) {
          list.push({
            base64: await this.ecp.sign(certificateInfo.thumbprint, document.base64),
            name: document.name,
          });
        }

        const data = {
          list, certificateInfo, messageId: this.discussionSignInfo.messageId
        };

        await ApiDiscussionService.saveSignedDocuments(this.bid.id, data);

        // разлогиниваем авторизованного по ссылке клиента
        if (this.$store.getters['user/userForSign']) {
          this.$loader.hide();
          this.$toast.success('Подписано успешно');
          //return this.logout();
        }

        await this.loadDiscussionSigningInfo(this.bid.id);
        await this.loadDiscussion(this.bid.id);

        this.$toast.success('Подписано успешно');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
    },
    confirmCancelMessageSend() {
      return confirmModal.show({
        title: 'Отправка сообщения',
        message: 'Отменить отправку сообщения?',
        confirmHandler: () => {
          confirmModal.hide();
          this.cancelMessageSend();
        }
      });
    },
    async cancelMessageSend() {
      this.$loader.show();
      try {
        const data = {
          messageId: this.discussionSignInfo.messageId,
        };
        await ApiDiscussionService.deleteSigningMessage(this.bid.id, data);
        await this.loadDiscussionSigningInfo(this.bid.id);
        await this.loadDiscussion(this.bid.id);
        this.$toast.success('Успешно');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    prepareEcpEvents() {
      this.ecp.getEcpListComponent().$on('sign', this.signDocuments);
    },
    async handleSigning() {
      try {
        this.$loader.show();
        await this.chooseCertificate();
      } catch (e) {
        console.error(e);
        this.$toast.error('В процессе выбора сертификата произошла ошибка');
      }
      this.$loader.hide();
    },
    async logout() {
      await AuthorizationService.logout();
      await logout();
      await this.$router.push({name: 'login-page'});
    },
    async chooseCertificate() {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();
    },
    makeDownloadUrl(storedName, originalName) {
      return ApiDiscussionService.makeDownloadUrl(this.bid.id, {storedName, originalName, messageId: this.discussionSignInfo.messageId});
    },
    async obtainClientSigningHash() {
      this.$loader.show();
      try {
        const data = {page: this.$route.name, messageId: this.discussionSignInfo.messageId};
        const {link} = await ApiBidService.getClientSigningHash(this.bid.id, data);
        this.signing.link = link ;
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    }
  }
}
</script>

<style lang="scss" scoped>
.buttons-wrapper {
  display: flex;
  gap: 10px;
  margin-top: 10px;
}

.documents-list {
  & .row {
    margin-top: 10px;
  }
}
</style>

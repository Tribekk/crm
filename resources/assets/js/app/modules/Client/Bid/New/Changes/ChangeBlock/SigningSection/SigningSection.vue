<template>
  <div class="row">
    <div class="col-12">
      <button
        @click="confirmSign"
        class="btn _sm _success "
      >
        Подписать и передать в банк
      </button>
    </div>
  </div>
</template>

<script>
import confirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import Ecp from "@app/components/Business/Ecp";
import ApiChangesService from "@/js/api/Bid/ChangesService";
import {mapGetters} from "vuex";

export default {
  name: "SigningSection",
  props: {
    documents: {
      required: true,
      type: Array,
    },
    changeNumber: {
      required: true,
      type: Number,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
    plainDocuments() {
      return this.documents.map(document => {
        return {name: document.name};
      })
    }
  },
  data() {
    return {
      ecp: new Ecp(),
    }
  },
  created() {
    this.prepareEcpEvents();
  },
  methods: {
    confirmSign() {
      confirmModal.show({
        title: 'Подписание',
        message: 'Подписать документы и передать заявку на изменение в банк?',
        confirmHandler: async () => {
          confirmModal.hide();
          await this.chooseCertificate();
        }
      })
    },
    async chooseCertificate() {
      this.$loader.show();
      await this.ecp.showCertificates();
      this.$loader.hide();
    },
    prepareEcpEvents() {
      this.ecp.getEcpListComponent().$on('sign', this.signDocuments);
    },
    async signDocuments() {

      try {
        this.$loader.show();

        const certificate = this.ecp.getSelectedCertificate();
        const documents = await ApiChangesService.getEcpHashes(this.bid.id, this.plainDocuments);

        for (const document of documents) {
          document.signature = await this.ecp.sign(certificate.thumbprint, document.base64);
          delete document.base64;
        }

        const data = {
          changeNumber: this.changeNumber,
          certificate,
          documents,
        };
        const change = await ApiChangesService.saveSignatures(this.bid.id, data);

        this.$emit('signed', change);

        this.$toast.success('Подписано успешно');

      } catch (e) {
        this.$toast.error('Произошла ошибка');
      }

      this.$loader.hide();
    }

  }
}
</script>

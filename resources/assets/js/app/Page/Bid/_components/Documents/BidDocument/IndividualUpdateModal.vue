<template>
  <modal id="individual-update-modal" ref="individualUpdateModal">
    <template v-slot:title>
      Изменение запрошенного документа
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div class="col-12 mt-4">
          <yo-input
            v-model="document.title"
            label="Наименование"
          />
        </div>
        <div class="col-12 mt-4">
          <yo-input
            v-model="document.description"
            label="Описание"
          />
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button @click="apply" class="btn _sm btn-primary mr-2">
        Изменить документ
      </button>
      <button @click="hide" class="btn _sm _primary">
        Отмена
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import BidIndividualDocumentService from "@/js/api/Document/BidIndividualDocumentService";

export default {
  name: "individualUpdateModal",
  components: {
    Modal,
  },
  props: {
    document: {
      required: true,
      type: Object,
    },
  },
  methods: {
    async apply() {
      const document = await BidIndividualDocumentService.update(this.document.id, {
        title: this.document.title,
        description: this.document.description,
      });
      this.$store.commit('bid/updateDocument', {
        package: document.type,
        name: document.name,
        document
      });
      this.hide();
    },
    show() {
      this.$refs.individualUpdateModal.show()
    },
    hide() {
      this.$refs.individualUpdateModal.hide()
    },
  },
}
</script>

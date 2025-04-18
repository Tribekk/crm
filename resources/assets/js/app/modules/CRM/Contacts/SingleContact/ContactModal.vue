<template>
  <div class="h-full">
    <modal
      ref="contactModal"
      :clickOutside="false"
      :scrollable="false"
      class="no-padding"
      position="right"
      size="full"
      @hide="onHide"
    >
      <template v-slot:body>
        <div v-if="!loading" class="flex h-full">
          <button @click.prevent="hide" v-tooltip="'Закрыть окно'" class="close-modal">
            <i class="pi pi-times"/>
          </button>
          <contact-card :contact="contact" @cancel="cancel" @update="update" @change="change"/>
          <contact-history/>
        </div>
      </template>
    </modal>
  </div>
</template>
<script>
import ApiContactService from "@/js/api/ContactService";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ContactHistory from "@app/modules/CRM/Contacts/SingleContact/ContactHistory.vue";
import ContactCard from "@app/modules/CRM/Contacts/SingleContact/ContactCard/ContactCard.vue";

export default {
  name: "ContactModal",
  components: {ContactCard, ContactHistory, Modal},
  data() {
    return {
      contact: {
        entity: {
          inn: null,
        },
        person: {
          id: null,
        },
      },
      loading: false,
    };
  },
  async mounted() {
    await this.loadContact()
    this.$refs.contactModal.show()
  },
  computed: {
    contactId() {
      return this.$route.params.id
    },
    isNewContact() {
      return !this.contactId
    },
  },
  methods: {
    async loadContact() {
      if (this.isNewContact) {
        return
      }
      this.loading = true;
      this.$loader.show();
      const response = await ApiContactService.show(this.contactId)
      this.contact = {...response}
      this.$loader.hide();
      this.loading = false;
    },
    hide() {
      this.$refs.contactModal.hide();
    },
    onHide() {
      if (this.hasPreviousPage) {
        this.$router.go(-1)
      } else {
        this.$router.push({name: 'contacts'})
      }
    },
    change(contact) {
      this.contact = {...contact};
    },
    async update() {
      if (this.isNewContact) {
        await this.create()
        return
      }
      this.$loader.show();
      const response = await ApiContactService.update(this.contactId, this.contact)
      this.contact = {...response}
      this.$loader.hide();
    },
    async create() {
      this.$loader.show();
      const response = await ApiContactService.create(this.contact)
      this.$loader.hide()
      this.$router.push({name: 'contact', params: {id: response.id} })
    },
    cancel() {
      this.loadContact();
    },
  },
}
</script>

<style lang="scss" scoped>
@import "@app/styles/overlay-modal";
</style>

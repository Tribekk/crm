<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты
        <span v-if="isEditable" v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template v-for="(contact, index) in deal.company.entity.contacts">
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">
          ФИО
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.fio" :disabled="!isEditable || !!contact.removable"/>
        </div>
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">
          Телефон
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <phone-input v-model="contact.phone" :disabled="!isEditable || !!contact.removable"/>
        </div>
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">
          Email
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.email" type="email" :disabled="!isEditable|| !!contact.removable"/>
        </div>
        <div v-if="isEditable" class="col-span-3 text-right">
          <button v-if="!!contact.removable" class="btn-light text-warning cursor-pointer" @click="restoreContact(index)">
            восстановить контакт
          </button>
          <button v-else class="btn-light text-danger cursor-pointer" @click="deleteContact(index)">
            удалить контакт
          </button>
        </div>
        <hr v-if="index !== (deal.company.entity.contacts.length - 1)" class="col-span-3 my-3">
      </template>
    </div>
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";

export default {
  name: "ContactsCompanySection",
  components: {
    ContactValues,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
  },
  methods: {
    ...mapMutations({
      addContactFromBlueprint: 'deal/addContactFromBlueprint',
      deleteEntityContactByIndex: 'deal/deleteEntityContactByIndex',
      restoreEntityContactByIndex: 'deal/restoreEntityContactByIndex',
    }),
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
    restoreContact(index) {
      this.restoreEntityContactByIndex(index)
    },
  },
}
</script>
<style lang="scss" scoped>
.add-contact-button {
  color: rgb(var(--color-gray-400));
}

.add-phone-button {
  color: rgb(var(--color-gray-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

.remove-phone-button {
  color: rgb(var(--color-red-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

::v-deep(.company-link) {
  color: rgb(var(--color-black));

  & svg {
    height: 1rem;
  }
}

</style>

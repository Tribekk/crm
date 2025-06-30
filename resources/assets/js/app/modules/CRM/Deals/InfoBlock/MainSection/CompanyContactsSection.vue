<template>
  <div v-if="hasCompany">
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты клиента
        <span v-if="isEditable" v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template v-for="(contact, index) in deal.company.entity.contacts">
        <div class="col-span-1 text-gray-400 flex items-center" :class="{'opacity-25':!!contact.removable}">
          ФИО
        </div>
        <div class="col-span-2 mt-3" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.fio" :disabled="!isEditable || !!contact.removable || !contact.isOwner"/>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center gap-2" :class="{'opacity-25':!!contact.removable}">
          Телефон
          <a v-if="isValidPhone(contact.phone)" :href="whatsapp(contact.phone)" target="_blank">
            <i class="pi pi-whatsapp cursor-pointer"/>
          </a>
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <phone-input v-model="contact.phone" :disabled="!isEditable || !!contact.removable || !contact.isOwner"/>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center" :class="{'opacity-25':!!contact.removable}">
          Email
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.email" type="email" :disabled="!isEditable|| !!contact.removable || !contact.isOwner"/>
        </div>
        <div v-if="isEditable && contact.isOwner" class="col-span-3 text-right text-sm">
          <button v-if="!!contact.removable" class="btn-light text-warning cursor-pointer"
                  @click="restoreContact(index)">
            восстановить контакт
          </button>
          <button v-else class="btn-light text-danger cursor-pointer" @click="deleteContact(index)">
            удалить контакт
          </button>
        </div>
      </template>
    </div>
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import {numberFilter, whatsapp} from "@/js/api/filters/filters";

export default {
  name: "CompanyContactsSection",
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      userId: 'user/id',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    hasCompany() {
      return !!(this.deal.company?.entity?.id ?? null)
    },
  },
  methods: {
    whatsapp,
    numberFilter,
    ...mapMutations({
      addCompanyContactFromBlueprint: 'deal/addCompanyContactFromBlueprint',
      deleteCompanyContactByIndex: 'deal/deleteCompanyContactByIndex',
      restoreCompanyContactByIndex: 'deal/restoreCompanyContactByIndex',
    }),
    addContact() {
      this.addCompanyContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteCompanyContactByIndex(index)
    },
    restoreContact(index) {
      this.restoreCompanyContactByIndex(index)
    },
    isValidPhone(phone) {
      return !!phone && phone.replace(/[\(\)\s\+']+/g,'').length >= 11;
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

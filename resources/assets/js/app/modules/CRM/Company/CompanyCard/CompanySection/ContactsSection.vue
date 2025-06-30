<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты
        <span v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
            <i class="pi pi-plus-circle text-lg mr-2"/>
          </span>
      </div>
      <template v-for="(contact, index) in company.entity.contacts">
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-1 text-gray-400 flex items-center">
          ФИО
        </div>
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-2">
          <yo-input v-model="contact.fio" :disabled="!!contact.removable"/>
        </div>
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-1 text-gray-400 flex items-center">
          Телефон
        </div>
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-2">
          <phone-input
            v-model="contact.phone"
            :disabled="!!contact.removable"
          />
        </div>
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-1 text-gray-400 flex items-center">
          Email
        </div>
        <div :class="{'opacity-25':!!contact.removable}" class="col-span-2">
          <yo-input v-model="contact.email" type="email" :disabled="!!contact.removable"/>
        </div>
        <div class="col-span-3 text-right">
          <button v-if="!!contact.removable" class="btn-light text-warning cursor-pointer" @click="restoreContact(index)">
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
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: "ContactsSection",
  components: {YoDatePicker},
  data() {
    return {

    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      duplicate: 'company/duplicate',
    }),
    isIp() {
      return isIp(this.company.entity.inn)
    },
    hasCompany() {
      return !this.duplicate
        && this.company.entity.inn
        && this.company.entity.ogrn;
    },
  },
  methods: {
    ...mapMutations({
      addContactFromBlueprint: 'company/addContactFromBlueprint',
      deleteEntityContactByIndex: 'company/deleteEntityContactByIndex',
      restoreEntityContactByIndex: 'company/restoreEntityContactByIndex',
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

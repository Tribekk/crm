<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Контакты менеджеров агента
        <span v-if="isEditable" v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <template v-for="(contact, index) in contacts">
        <div class="col-span-1 text-gray-400 flex items-center" :class="{'opacity-25':!!contact.removable}">
          ФИО
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.fio" :disabled="!isEditable || !!contact.removable || (!!contact.ownerId && userId !== contact.ownerId)"/>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center" :class="{'opacity-25':!!contact.removable}">
          Телефон
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <phone-input v-model="contact.phone" :disabled="!isEditable || !!contact.removable || (!!contact.ownerId && userId !== contact.ownerId)"/>
        </div>
        <div class="col-span-1 text-gray-400 flex items-center" :class="{'opacity-25':!!contact.removable}">
          Email
        </div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <yo-input v-model="contact.email" type="email" :disabled="!isEditable|| !!contact.removable || (!!contact.ownerId && userId !== contact.ownerId)"/>
        </div>
        <div v-if="isEditable && userId === contact.ownerId" class="col-span-3 text-right text-sm">
          <button
            v-if="!!contact.removable"
            class="btn-light text-warning cursor-pointer"
            @click="restoreContact(index)"
          >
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
import {mapGetters} from "vuex";
import _ from "lodash";

export default {
  name: "AgentContactsSection",
  data() {
    return {
      contactBlueprint: {
        fio: null,
        phone: null,
        email: null,
      },
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      userId: 'user/id',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    contacts() {
      return this.deal.agents[0]?.contacts ?? [];
    },
  },
  methods: {
    addContact() {
      const contact = _.cloneDeep(this.contactBlueprint)
      this.deal.agents[0]?.contacts.push(contact)
    },
    deleteContact(index) {
      this.deal.agents[0]?.contacts.splice(
        index,
        1,
        {...this.deal.agents[0]?.contacts[index], removable: true}
      )
    },
    restoreContact(index) {
      this.deal.agents[0]?.contacts.splice(
        index,
        1,
        {...this.deal.agents[0]?.contacts[index], removable: false}
      )
    },
  },
}
</script>


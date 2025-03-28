<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        <b>Контакты менеджеров</b>
        <span v-if="!readonly" v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
          <i class="pi pi-plus-circle text-lg mr-2"/>
        </span>
      </div>
      <div class="col-span-3">
        <div v-if="agent.contacts.length === 0" class="alert alert-secondary">
          Для агента не создано ни одного менеджера.
          <template v-if="!readonly">
            Вы можете
            <button class="text-underline cursor-pointer" @click="addContact">создать менеджера</button>
            прям сейчас
          </template>
        </div>
      </div>
      <template v-for="(contact, i) in agent.contacts">
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">ФИО</div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <input
            v-model="contact.fio"
            class="form-control"
            type="text"
            :disabled="readonly || !!contact.removable"
          >
        </div>
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">Телефон</div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <phone-input
            v-model="contact.phone"
            :disabled="readonly || !!contact.removable"
          />
        </div>
        <div class="col-span-1 text-gray-400" :class="{'opacity-25':!!contact.removable}">Email</div>
        <div class="col-span-2" :class="{'opacity-25':!!contact.removable}">
          <input
            v-model="contact.email"
            class="form-control"
            type="text"
            :disabled="readonly || !!contact.removable"
          >
        </div>
        <div v-if="!readonly" class="col-span-3 text-right">
          <button v-if="!!contact.removable" class="btn-light text-warning cursor-pointer" @click="restoreContact(i)">
            восстановить менеджера
          </button>
          <button v-else class="btn-light text-danger cursor-pointer" @click="removeContact(i)">
            удалить менеджера
          </button>
        </div>
      </template>
    </div>
  </div>
</template>
<script>

export default {
  name: "ContactsSection",
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  data() {
    return {};
  },
  async mounted() {
  },
  computed: {
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
    },
  },
  methods: {
    addContact() {
      this.agent.contacts.push({})
    },
    removeContact(i) {
      const contact = {...this.agent.contacts[i], removable: true};
      this.agent.contacts.splice(i, 1, contact)
    },
    restoreContact(i) {
      const contact = {...this.agent.contacts[i], removable: false};
      this.agent.contacts.splice(i, 1, contact)
    },
  },
  watch: {},
}
</script>

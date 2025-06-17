<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-gray-400 col-span-3 flex items-center gap-2 justify-between">
        <b>Контакты менеджеров</b>
        <span
          v-if="!readonly"
          v-tooltip="{ content: 'Создать новый контакт' }"
          class="cursor-pointer text-blue-600 hover:text-blue-800"
          @click="addContact"
        >
          <i class="pi pi-plus-circle text-lg" />
        </span>
      </div>

      <div class="col-span-3">
        <div v-if="agent.contacts.length === 0" class="text-sm text-gray-500 bg-gray-100 p-2 rounded">
          Для агента не создано ни одного менеджера.
          <template v-if="!readonly">
            Вы можете
            <button class="underline cursor-pointer text-blue-600 hover:text-blue-800" @click="addContact">
              создать менеджера
            </button>
            прямо сейчас
          </template>
        </div>
      </div>

      <div
        v-for="(contact, i) in agent.contacts"
        :key="i"
        class="col-span-3 grid grid-cols-3 gap-2 bg-white rounded p-2 border border-gray-200 mb-2"
      >
        <div class="col-span-1 text-gray-400 flex items-center" :class="{ 'opacity-25': !!contact.removable }">
          ФИО
        </div>
        <div class="col-span-2" :class="{ 'opacity-25': !!contact.removable }">
          <input
            v-model="contact.fio"
            class="form-control w-full"
            type="text"
            :disabled="readonly || !!contact.removable"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center" :class="{ 'opacity-25': !!contact.removable }">
          Телефон
        </div>
        <div class="col-span-2" :class="{ 'opacity-25': !!contact.removable }">
          <phone-input
            v-model="contact.phone"
            :disabled="readonly || !!contact.removable"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center" :class="{ 'opacity-25': !!contact.removable }">
          Email
        </div>
        <div class="col-span-2" :class="{ 'opacity-25': !!contact.removable }">
          <input
            v-model="contact.email"
            class="form-control w-full"
            type="text"
            :disabled="readonly || !!contact.removable"
          />
        </div>

        <div v-if="!readonly" class="col-span-3 text-right">
          <button
            v-if="!!contact.removable"
            class="text-sm text-yellow-600 hover:text-yellow-800 underline mr-2"
            @click="restoreContact(i)"
          >
            восстановить менеджера
          </button>
          <button
            v-else
            class="text-sm text-red-600 hover:text-red-800 underline"
            @click="removeContact(i)"
          >
            удалить менеджера
          </button>
        </div>
      </div>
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

<style scoped>
input.form-control,
.phone-input input {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  border: 1px solid #d1d5db; /* gray-300 */
  background-color: #fff;
  box-sizing: border-box;
}

.phone-input ::v-deep input {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  border: 1px solid #d1d5db;
  background-color: #fff;
  box-sizing: border-box;
}
</style>

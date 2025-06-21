<template>
  <div class="h-full w-full flex flex-col relative bg-gray-soft rounded-2xl">
    <!-- Верхняя часть -->
    <div class="flex items-center gap-3 p-4 border-b border-gray-300">
      <button
        @click.prevent="$router.go(-1)"
        v-tooltip="'Назад'"
        class="text-gray-500 hover:text-black"
      >
        <i class="pi pi-arrow-left text-lg" />
      </button>
      <div class="text-xl font-medium">
        {{ isNewContact ? 'Новый контакт' : (contact.fio || '-') }}
      </div>
    </div>

    <!-- Вкладки -->
    <div class="flex px-4 gap-4 border-b border-gray-200 bg-white">
      <div
        v-for="s in sections"
        v-if="(s.isShow ?? true)"
        :key="s.name"
        :class="[
          'cursor-pointer text-sm py-3',
          section === s.name
            ? 'border-b-2 border-blue-500 text-black font-medium'
            : 'text-gray-400 hover:text-black'
        ]"
        @click="section = s.name"
        v-html="s.title"
      />
    </div>

    <!-- Контент -->
    <div class="flex-1 overflow-y-auto p-4">
      <ui-widget-card bg="bg-white" class="p-4">
        <component :is="section" :ref="section" :contact="contact" @change="onChange" />
      </ui-widget-card>
    </div>

    <!-- Подвал -->
    <div
      v-if="isModified && !readonly"
      class="bg-white border-t border-gray-200 px-4 py-3 flex justify-end gap-2"
    >
      <yo-button class-list="btn-sm bg-blue-600 text-white" label="Сохранить" @click="update" />
      <yo-button class-list="btn-sm" label="Отменить" @click="cancel" />
    </div>
  </div>
</template>

<script>

import {isIp} from "@app/util/helper";
import {remember, storage} from "@/js/api/utils/storage";
import _ from "lodash";
import {mapGetters} from "vuex";
import MainSection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/MainSection.vue";
import CompanySection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanySection/CompanySection.vue";
import CompanyDocumentsSection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/CompanyDocumentsSection.vue";
import DealsSection from "@app/modules/CRM/Contacts/SingleContact/ContactCard/DealsSection.vue";
import UiWidgetCard from "@app/components/_ui/redesign/UiWidgetCard.vue";

export default {
  name: "ContactCard",
  components: {
    MainSection,
    CompanySection,
    CompanyDocumentsSection,
    DealsSection,
    UiWidgetCard,
  },
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      originalContact: {},
      section: 'MainSection',
    };
  },
  async mounted() {
    if (!this.isNewContact) {
      this.section = storage('crm.contact.modal', 'MainSection')
    }
    this.originalContact = _.cloneDeep(this.contact)
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    sections() {
      return {
        main: {
          name: 'MainSection',
          title: 'Общая информация',
        },
        company: {
          name: 'CompanySection',
          title: 'Компания',
          isShow: !this.isNewContact,
        },
        documents: {
          name: 'CompanyDocumentsSection',
          title: 'Документы по компании',
          isShow: !this.isNewContact,
        },
        deals: {
          name: 'DealsSection',
          title: 'История сделок',
          isShow: !this.isNewContact,
        },
      };
    },
    contactId() {
      return this.$route.params.id
    },
    isNewContact() {
      return !this.contactId
    },
    isIP() {
      return isIp(this.contact.entity.inn)
    },
    isModified() {
      return JSON.stringify(this.contact) !== JSON.stringify(this.originalContact)
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('company.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
  methods: {
    onChange(contact) {
      this.$emit('change', contact)
    },
    update() {
      this.$emit('update')
      this.originalContact = _.cloneDeep(this.contact)
    },
    cancel() {
      this.$emit('cancel')
    },
  },
  watch: {
    section(value) {
      remember('crm.contact.modal', value)
    },
  },
}
</script>

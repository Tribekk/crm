<template>
  <div class="left-block flex flex-col relative left-block__is-modified">
    <div class="inputs-section overflow-y-auto h-full">

      <!-- Шапка -->
      <div class="p-4 bg-primary">
        <div class="flex items-center gap-10">
          <div>
            <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'">
              <i class="pi pi-arrow-left text-white"/>
            </a>
          </div>
          <div>
            <div class="text-xl flex items-center gap-2">
              {{ isNewContact ? 'Новый контакт' : (contact.fio ?? '-') }}
            </div>
          </div>
        </div>
        <div class="mt-2">
          <span class="text-sm">ИНН</span> {{ contact.entity.inn ?? '-' }}
          <i
            v-if="contact.entity.inn"
            v-clipboard="() => contact.entity.inn"
            v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
            v-tooltip="{content:'Скопировать ИНН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
          <span class="text-sm ml-2">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</span> {{ contact.entity.ogrn ?? '-' }}
          <i
            v-if="contact.entity.ogrn"
            v-clipboard="() => contact.entity.ogrn"
            v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
            v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
        </div>
        <div v-if="!!contact.entity.kpp">
          <span class="text-sm">КПП</span> {{ contact.entity.kpp }}
          <i
            v-clipboard="() => contact.entity.kpp"
            v-clipboard:success="()=>{$toast.success('КПП скопирован')}"
            v-tooltip="{content:'Скопировать КПП'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
        </div>
      </div>

      <!-- Меню -->
      <div class="flex flex-wrap">
        <div
          v-for="s in sections"
          v-if="(s.isShow ?? true)"
          :key="s.name"
          :class="{'bg-primary': section === s.name}"
          class="p-2 px-4 cursor-pointer text-xs"
          @click="section = s.name"
          v-html="s.title"
        />
      </div>
      <!-- Содержимое -->
      <component :is="section" :ref="section" :contact="contact" @change="onChange"/>
    </div>

    <!-- Подвал -->
    <div v-if="isModified && !readonly"
         class="p-4 bg-primary fixed bottom-0 w-max flex gap-2 actions-panel justify-end">
      <yo-button
        class-list="btn-sm bg-white text-black"
        label="Сохранить"
        @click="update"
      />
      <yo-button
        class-list="btn-sm"
        label="Отменить"
        @click="cancel"
      />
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

export default {
  name: "ContactCard",
  components: {
    MainSection,
    CompanySection,
    CompanyDocumentsSection,
    DealsSection,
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

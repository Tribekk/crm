<template>
  <div class="h-full w-full flex flex-col relative bg-gray-soft rounded-2xl">
    <!-- Верхняя панель -->
    <div class="flex items-center gap-3 p-4 border-b border-gray-300">
      <button
        @click.prevent="$router.go(-1)"
        v-tooltip="'Назад'"
        class="text-gray-500 hover:text-black"
      >
        <i class="pi pi-arrow-left text-lg" />
      </button>
      <div class="text-xl font-medium">
        {{ isNewAgent ? 'Создание нового агента' : agent.name }}
        <i
          v-if="!isNewAgent"
          @click="deleteAgent"
          v-tooltip="'Удалить агента'"
          class="pi pi-trash cursor-pointer ml-2"
        />
      </div>
    </div>

    <!-- Доп. ИНН / ОГРН -->
    <div v-if="isOrg" class="px-4 pt-2 text-sm text-gray-500">
      <div>
        <span>ИНН:</span> {{ agent.entity.inn ?? '-' }}
        <i
          v-if="agent.entity.inn"
          v-clipboard="() => agent.entity.inn"
          v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
          v-tooltip="{content:'Скопировать ИНН'}"
          class="pi pi-copy cursor-pointer ml-1"
          @click.prevent
        />
      </div>
      <div class="mt-1">
        <span>{{ isIP ? 'ОГРНИП:' : 'ОГРН:' }}</span> {{ agent.entity.ogrn ?? '-' }}
        <i
          v-if="agent.entity.ogrn"
          v-clipboard="() => agent.entity.ogrn"
          v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
          v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
          class="pi pi-copy cursor-pointer ml-1"
          @click.prevent
        />
      </div>
      <div v-if="agent.entity.kpp" class="mt-1">
        <span>КПП:</span> {{ agent.entity.kpp }}
        <i
          v-clipboard="() => agent.entity.kpp"
          v-clipboard:success="()=>{$toast.success('КПП скопирован')}"
          v-tooltip="{content:'Скопировать КПП'}"
          class="pi pi-copy cursor-pointer ml-1"
          @click.prevent
        />
      </div>
    </div>

    <!-- Вкладки -->
    <div class="flex px-4 gap-4 border-b border-gray-200 bg-white mt-2">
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
        <component :is="section" :ref="section" :agent="agent" @change="onChange" />
      </ui-widget-card>
    </div>

    <!-- Подвал -->
    <div
      v-if="isModified && !readonly && !duplicate"
      class="bg-white border-t border-gray-200 px-4 py-3 flex justify-end gap-2"
    >
      <yo-button class-list="btn-sm bg-blue-600 text-white" label="Сохранить" @click="update" />
      <yo-button class-list="btn-sm" label="Отменить" @click="cancel" />
    </div>
    <div v-else-if="duplicate" class="text-left p-4 bg-warning fixed bottom-0 w-max flex gap-2 actions-panel justify-end">
      <div>Такой агент уже существует</div>
      <router-link
        :to="{name: 'agent', params: {id: duplicate.id}}"
        class="btn-sm bg-white text-black"
      >
        Перейти к агенту
      </router-link>
    </div>
  </div>
</template>

<script>

import {isIp} from "@app/util/helper";
import {remember, storage} from "@/js/api/utils/storage";
import MainSection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/MainSection.vue";
import ContactsSection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/ContactsSection.vue";
import DealsSection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/DealsSection.vue";
import StatisticsSection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/StatisticsSection.vue";
import DocumentsSection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/DocumentsSection.vue";
import _ from "lodash";
import {PartnerType} from "@/js/api/Enums/EnumList";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ApiAgentService from "@/js/api/AgentService";
import UiWidgetCard from "@app/components/_ui/redesign/UiWidgetCard.vue";

export default {
  name: "AgentCard",
  components: {
    MainSection,
    ContactsSection,
    DealsSection,
    StatisticsSection,
    DocumentsSection,
    UiWidgetCard
  },
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      originalAgent: {},
      section: 'MainSection',
      agents: [],
    };
  },
  async mounted() {
    this.loadAgents();
    if (!this.isNewAgent) {
      this.section = storage('crm.agents.modal', 'MainSection')
    }
    this.originalAgent = _.cloneDeep(this.agent)
  },
  computed: {
    sections() {
      return {
        main: {
          name: 'MainSection',
          title: 'Агент',
        },
        company: {
          name: 'ContactsSection',
          title: 'Менеджеры'
        },
        deal: {
          name: 'DealsSection',
          title: 'История сделок',
          isShow: !this.isNewAgent,
        },
        statistics: {
          name: 'StatisticsSection',
          title: 'Статистика',
          isShow: !this.isNewAgent,
        },
        documents: {
          name: 'DocumentsSection',
          title: 'Документы',
          isShow: !this.isNewAgent,
        },
      };
    },
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
    isOrg() {
      return this.agent.type === PartnerType.ORG.id
    },
    isIP() {
      return isIp(this.agent.entity.inn)
    },
    isModified() {
      return !_.isEqual(this.agent, this.originalAgent)
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
    },
    duplicate() {
      if (this.isOrg && !!(this.agent.entity?.inn ?? null)) {
        return this.agents.find(a =>
          (a.entity?.inn) === (this.agent.entity?.inn ?? null)
          && a.id !== this.agent.id
        )
      }
      return this.agents.find(a =>
        a.last_name === this.agent.last_name
        && a.first_name === this.agent.first_name
        && a.id !== this.agent.id
      )
    },
  },
  methods: {
    async loadAgents() {
      this.agents = await ApiAgentService.get()
    },
    onChange(agent) {
      this.$emit('change', agent)
    },
    update() {
      this.$emit('update')
      this.originalAgent = _.cloneDeep(this.agent)
    },
    cancel() {
      this.$emit('cancel')
    },
    deleteAgent() {
      return ConfirmModal.show({
        title: 'Удаление агента',
        message: `Вы уверены, что хотите удалить агента "${this.agent.name}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await ApiAgentService.delete(this.agentId)
          this.$router.push({name: 'agents'});
          ConfirmModal.hide()
        },
      })
    },
  },
  watch: {
    section(value) {
      remember('crm.agents.modal', value)
    },
  },
}
</script>

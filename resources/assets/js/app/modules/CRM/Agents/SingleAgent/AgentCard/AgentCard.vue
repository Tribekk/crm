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
              {{ isNewAgent ? 'Создание нового агента' : agent.name }}
              <i
                v-if="!isNewAgent"
                @click="deleteAgent"
                v-tooltip="'Удалить агента'"
                class="pi pi-trash cursor-pointer ml-2"
              />
            </div>
          </div>
        </div>
        <div v-if="isOrg" class="mt-2">
          <span class="text-sm">ИНН</span> {{ agent.entity.inn ?? '-' }}
          <i
            v-if="agent.entity.inn"
            v-clipboard="() => agent.entity.inn"
            v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
            v-tooltip="{content:'Скопировать ИНН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
          <span class="text-sm ml-2">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</span> {{ agent.entity.ogrn ?? '-' }}
          <i
            v-if="agent.entity.ogrn"
            v-clipboard="() => agent.entity.ogrn"
            v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
            v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
        </div>
        <div v-if="isOrg && !!agent.entity.kpp">
          <span class="text-sm">КПП</span> {{ agent.entity.kpp }}
          <i
            v-clipboard="() => agent.entity.kpp"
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
      <component :is="section" :ref="section" :agent="agent" @change="onChange"/>
    </div>

    <!-- Подвал -->
    <div
      v-if="isModified && !readonly && !duplicate"
      class="p-4 bg-primary fixed bottom-0 w-max flex gap-2 actions-panel justify-end"
    >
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

export default {
  name: "AgentCard",
  components: {
    MainSection,
    ContactsSection,
    DealsSection,
    StatisticsSection,
    DocumentsSection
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

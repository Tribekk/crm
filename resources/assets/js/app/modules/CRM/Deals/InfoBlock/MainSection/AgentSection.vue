<template>
  <div>
    <div class="px-4 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">
        Агент
      </div>
      <div class="col-span-2">
        <agent-select
          v-model="dealAgentId"
          :options="agents"
          @change="change"
          :disabled="!isEditable"
        />
      </div>
      <div v-if="$store.getters['user/hasPermission']('agent.write')" class="col-span-3 text-right">
        <button @click="showCreateAgentModal" class="btn btn-sm btn-link">
          создать агента
        </button>
      </div>
    </div>
    <!-- Контакты агента -->
    <agent-contacts-section v-if="dealAgentId"/>
    <!-- Создание нового агента -->
    <create-agent-modal ref="createAgent" @update="add"/>
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import moment from "moment/moment";
import AgentContactsSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/AgentContactsSection.vue";
import ApiAgentService from "@/js/api/AgentService";
import YoSelect from "@/js/api/components/YoSelect.vue";
import CreateAgentModal from "@app/modules/CRM/Deals/InfoBlock/MainSection/CreateAgentModal.vue";
import AgentSelect from "@/js/api/components/AgentSelect.vue";

export default {
  name: "AgentSection",
  components: {
    AgentSelect,
    CreateAgentModal,
    YoSelect,
    AgentContactsSection,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      agentBlueprint: 'deal/agentBlueprint',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    minPlannedDate() {
      return moment(new Date()).format('YYYY-MM-DD')
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
    companyInn() {
      return this.$route.query.companyInn
    },
  },
  async created() {
    await this.loadAgents();
    if (!!this.deal.agents && this.deal.agents.length > 0) {
      this.dealAgentId = this.deal.agents[0].agent_id;
    }
  },
  data() {
    return {
      agents: [],
      dealAgentId: null,
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
    }),
    async loadAgents() {
      this.agents = await ApiAgentService.get()
      this.agents.unshift({
        id: null, name: 'Не задано'
      })
    },
    add(agent) {
      this.agents.push(agent)
      this.dealAgentId = agent.id
    },
    showCreateAgentModal() {
      this.$refs.createAgent.show()
    },
    change(agentId) {
      const entities = this.agents.find(a => a.id === agentId).entities
      const agent = {
        ...this.agentBlueprint,
        agent_id: agentId,
        entity_id: entities.length > 0 ? entities[0].id : null
      }
      this.deal.agents.unshift(agent)
      if (!!this.dealAgentId) {
        const i = this.deal.agents.findIndex(agent => agent.agent_id === this.dealAgentId)
        this.deal.agents.splice(i, 1, {
          ...this.deal.agents[i],
          removable: true
        })
      }
      this.dealAgentId = agentId
    },
  },
}
</script>

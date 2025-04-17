<template>
  <div class="h-full">
    <modal
      ref="agentModal"
      :clickOutside="false"
      :scrollable="false"
      class="no-padding"
      position="right"
      size="full"
      @hide="onHideAgent"
    >
      <template v-slot:body>
        <div v-if="!loading" class="flex h-full">
          <button @click.prevent="hide" v-tooltip="'Закрыть окно'" class="close-modal">
            <i class="pi pi-times"/>
          </button>
          <agent-card :agent="agent" @cancel="cancel" @update="update" @change="change"/>
          <agent-history />
        </div>
      </template>
    </modal>
  </div>
</template>
<script>
import ApiAgentService from "@/js/api/AgentService";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import AgentCard from "@app/modules/CRM/Agents/SingleAgent/AgentCard/AgentCard.vue";
import AgentHistory from "@app/modules/CRM/Agents/SingleAgent/AgentHistory.vue";
import {PartnerType} from "@/js/api/Enums/EnumList";

export default {
  name: "ContactModal",
  components: {AgentHistory, AgentCard, Modal},
  data() {
    return {
      agent: {
        entity: {
          inn: null
        },
        contacts: [],
        type: PartnerType.FL.id,
      },
      loading: false,
    };
  },
  async mounted() {
    await this.loadAgent()
    this.$refs.agentModal.show()
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
  },
  methods: {
    async loadAgent() {
      if (this.isNewAgent) {
        return
      }
      this.loading = true;
      this.$loader.show();
      const response = await ApiAgentService.find(this.agentId)
      this.agent = {...response}
      this.$loader.hide();
      this.loading = false;
    },
    hide() {
      this.$refs.agentModal.hide();
    },
    onHideAgent() {
      if (this.hasPreviousPage) {
        this.$router.go(-1)
      } else {
        this.$router.push({name: 'agents'})
      }
    },
    change(agent) {
      this.agent = { ...agent };
    },
    async update() {
      if (this.isNewAgent) {
        await this.create()
        return
      }
      this.$loader.show();
      const response = await ApiAgentService.update(this.agentId, this.agent)
      this.agent = {...response}
      this.$loader.hide();
    },
    async create() {
      this.$loader.show();
      const response = await ApiAgentService.create(this.agent)
      this.$loader.hide()
      this.$router.push({name: 'agent', params: {id: response.id} })
    },
    cancel() {
      this.loadAgent();
    },
  },
}
</script>

<style lang="scss" scoped>
@import "@app/styles/overlay-modal";
</style>

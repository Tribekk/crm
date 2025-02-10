<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Информация по сделке
      </div>
      <div class="col-span-1 text-gray-400">Наименование сделки</div>
      <div class="col-span-2">
        <yo-input
          v-model="deal.title"
          placeholder="Введите наименование"
        />
      </div>
      <div v-if="!!deal.note" class="col-span-1 text-gray-400">Примечание</div>
      <div v-if="!!deal.note" class="col-span-2">
        <span class="text-sm text-gray-400">{{ deal.note }}</span>
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import {priceFilter} from "@app/util/filters";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";

export default {
  name: "DealSection",
  components: {
    ContactValues,
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      isNewDeal: 'deal/isNewDeal',
      board: 'deal/board',
      assignableUsers: 'deal/assignableUsers',
      agentUsers: 'deal/agentUsers',
      isDealModified: 'deal/isDealModified',
      departments: 'departments',
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
  },
  async created() {
    if (this.isNewDeal && this.$route.params.company) {
      this.deal.company = {...this.$route.params.company};
    }
  },
  data() {
    return {
      companies: [],
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
      resetCompany: 'deal/resetCompany',
      addAgentFromBlueprint: 'deal/addAgentFromBlueprint',
      addContactFromBlueprint: 'deal/addContactFromBlueprint',
      deleteEntityContactByIndex: 'deal/deleteEntityContactByIndex',
      resetDealToOriginal: 'deal/resetDealToOriginal',
    }),
    ...mapActions({
      loadAssignableUsers: 'deal/loadAssignableUsers',
      loadAgentUsers: 'deal/loadAgentUsers',
      deleteDeal: 'deal/deleteDeal',
      toggleRemovableAgent: 'deal/toggleRemovableAgent',
    }),
  },
}
</script>

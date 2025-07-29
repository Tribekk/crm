import CrmService from "../../../api/CRM/CrmService";
import _ from 'lodash';
import {DealAgentPaymentStatus} from "@app/modules/CRM/Enum/EnumList";
import ApiHistoryService from "@/js/api/CRM/HistoryService";

const getDefaultState = () => {
  return {
    deal: {
      company: {
        entity: {
          inn: '',
        },
      },
    },
    originalDeal: {},
    dealHistory: [],
    dealRelated: [],
    dealStatistics: [],
    dealMails: [],
    dealMailsMessage: null,
    dealCalls: [],
    dealCallsMessage: null,
    board: {},
    dealBlueprint: {
      title: null,
      state: null,
      sum: null,
      board: {id: null},
      contacts: [],
      company: {
        inn: '',
        ogrn: null,
        entity: {
          fullName: null,
          inn: '',
          ogrn: null,
          contacts: [],
          director: {
            first_name: null,
            last_name: null,
            middle_name: null,
            position: null,
            power_document: null,
          },
        },
      },
      commission: {
        rate: null,
        commission: null,
        budgetCompany: null,
        budget: null,
        budgetPaidFor: null,
      },
      responsibleUser: {id: null},
      manager: {id: null},
      department: {id: null},
      agents: [],
      beneficiary: {
        fullName: null,
        inn: '',
        kpp: '',
        ogrn: '',
      }
    },
    contactBlueprint: {
      fio: null,
      phone: null,
      email: null,
      isOwner: true,
    },
    agentBlueprint: {
      agent_id: null,
      entity_id: null,
      commission: 0,
      payment_status: DealAgentPaymentStatus.NOT.id,
      contacts: [],
    },
    dealAttachments: [],
    dealBids: [],
    founderBlueprint: {
      fio: 'Новый учредитель',
      documentCode: null,
      documentDate: null,
      documentIssued: null,
      documentNumber: null,
      documentSeries: null,
      birthDate: null,
      firstName: null,
      inn: null,
      lastName: null,
      middleName: null,
    },
  }
}

const state = _.cloneDeep(getDefaultState())

export default {
  namespaced: true,
  state,
  getters: {
    deal: state => state.deal,
    dealBlueprint: state => state.dealBlueprint,
    originalDeal: state => state.originalDeal,
    dealHistory: state => state.dealHistory,
    dealRelated: state => state.dealRelated,
    dealStatistics: state => state.dealStatistics,
    dealMails: state => state.dealMails,
    dealMailsMessage: state => state.dealMailsMessage,
    dealCalls: state => state.dealCalls,
    dealCallsMessage: state => state.dealCallsMessage,
    board: state => state.board,
    isDealLoaded: state => Object.values(state.deal).length > 0,
    isNewDeal: state => state.deal.id === undefined,
    isDealModified: state => !_.isEqual(state.deal, state.originalDeal),
    dealAttachments: state => state.dealAttachments,
    dealBids: state => state.dealBids,
    agentBlueprint: state => state.agentBlueprint,
  },
  mutations: {
    fillDeal: (state, payload) => state.deal = payload,
    fillOriginalDeal: (state, payload) => state.originalDeal = payload,
    fillDealHistory: (state, payload) => state.dealHistory = payload,
    fillDealRelated: (state, payload) => state.dealRelated = payload,
    fillDealStatistics: (state, payload) => state.dealStatistics = payload,
    fillDealMails: (state, payload) => state.dealMails = payload,
    fillDealMailsMessage: (state, payload) => state.dealMailsMessage = payload,
    fillDealCalls: (state, payload) => state.dealCalls = payload,
    fillDealCallsMessage: (state, payload) => state.dealCallsMessage = payload,
    fillBoard: (state, payload) => state.board = payload,
    fillDealFromBlueprint: state => {
      state.deal = _.cloneDeep(state.dealBlueprint)
    },
    resetCompany: state => {
      state.deal.company = _.cloneDeep(state.dealBlueprint.company)
    },
    setCompanyInn: (state, payload) => {
      const company = _.cloneDeep(state.dealBlueprint.company)
      company.entity.inn = payload
      state.deal.company = _.cloneDeep(company)
    },
    resetDealToOriginal: state => {
      state.deal = _.cloneDeep(state.originalDeal)
    },
    addAgentFromBlueprint: state => {
      const agent = _.cloneDeep(state.agentBlueprint)
      state.deal.agents.push(agent)
    },
    addCompanyContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.deal.company.entity.contacts.push(contact)
    },
    deleteCompanyContactByIndex: (state, index) => {
      state.deal.company.entity.contacts.splice(
        index,
        1,
        {...state.deal.company.entity.contacts[index], removable: true}
      )
    },
    restoreCompanyContactByIndex: (state, index) => {
      state.deal.company.entity.contacts.splice(
        index,
        1,
        {...state.deal.company.entity.contacts[index], removable: false}
      )
    },
    addDealContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.deal.contacts.push(contact)
    },
    deleteDealContactByIndex: (state, index) => {
      state.deal.contacts.splice(
        index,
        1,
        {...state.deal.contacts[index], removable: true}
      )
    },
    restoreDealContactByIndex: (state, index) => {
      state.deal.contacts.splice(
        index,
        1,
        {...state.deal.contacts[index], removable: false}
      )
    },
    reset: state => Object.assign(state, _.cloneDeep(getDefaultState())),
    fillDealAttachments: (state, payload) => state.dealAttachments = payload,
    fillDealBids: (state, payload) => state.dealBids = payload,
    addFounderFromBlueprint: state => {
      const founder = _.cloneDeep(state.founderBlueprint)
      state.deal.company.entity.founders.push(founder)
    },
    restoreFounderByIndex: (state, index) => {
      const item = {...state.deal.company.entity.founders[index], removable: false};
      state.deal.company.entity.founders.splice(index, 1, item);
    },
    removeFounderByIndex: (state, index) => {
      const item = {...state.deal.company.entity.founders[index], removable: true};
      state.deal.company.entity.founders.splice(index, 1, item);
    },
  },
  actions: {
    newDeal({commit},) {
      commit('fillDeal', _.cloneDeep(state.dealBlueprint))
      commit('fillOriginalDeal', _.cloneDeep(state.dealBlueprint))
      commit('fillDealMails', [])
      commit('fillDealMailsMessage', null)
      commit('fillDealCalls', [])
      commit('fillDealCallsMessage', null)
      commit('fillDealHistory', [])
      commit('fillDealRelated', [])
    },
    loadDeal({commit}, dealId) {
      return CrmService.getDeal(dealId).then(deal => {
        commit('fillDeal', deal)
        commit('fillOriginalDeal', _.cloneDeep(deal))
      })
    },
    loadBoard({commit}, boardId) {
      return CrmService.getBoard(boardId).then(boards => commit('fillBoard', boards))
    },
    loadDealHistory({getters, commit}) {
      if (!getters.deal.id) {
        commit('fillDealHistory', [])
        return
      }
      return ApiHistoryService.getDealHistory(getters.deal.id).then(history => commit('fillDealHistory', history));
    },
    loadDealRelated({getters, commit}) {
      if (!getters.deal.id) return
      return CrmService.getDealRelated(getters.deal.id).then(history => commit('fillDealRelated', history));
    },
    loadDealStatistics({getters, commit}) {
      if (!getters.deal.id) return
      return CrmService.getDealStatistics(getters.deal.id).then(response => commit('fillDealStatistics', response));
    },
    loadDealMails({commit}, dealId) {
      return CrmService.getDealMails(dealId).then(response => {
        commit('fillDealMails', response.list ?? [])
        commit('fillDealMailsMessage', response.message ?? null)
      })
    },
    loadDealCalls({commit}, dealId) {
      return CrmService.getDealCalls(dealId).then(response => {
        commit('fillDealCalls', response.list ?? [])
        commit('fillDealCallsMessage', response.message ?? null)
      })
    },
    async saveDeal({commit, getters}) {
      let deal = null
      if (getters.isNewDeal) {
        deal = await CrmService.createDeal(getters.deal)
      } else {
        deal = await CrmService.updateDeal(getters.deal.id, getters.deal)
      }
      commit('fillDeal', deal)
      commit('fillOriginalDeal', _.cloneDeep(deal))
      return deal;
    },
    async deleteDeal({commit}, dealId) {
      await CrmService.deleteDeal(dealId)
    },
    loadDealAttachments({commit}, dealId) {
      return CrmService.getDealAttachments(dealId).then(attachments => {
        commit('fillDealAttachments', attachments);
      })
    },
    uploadDealAttachments({commit, dispatch}, data) {
      return CrmService.addDealAttachments(data.dealId, data.files).then(() => {
        dispatch('loadDealAttachments', data.dealId);
      })
    },
    addDealAttachmentsFromCloud({commit, dispatch}, data) {
      return CrmService.addDealAttachmentFromCloud(data.dealId, data.sourceLocations).then(() => {
        dispatch('loadDealAttachments', data.dealId);
      })
    },
    deleteDealAttachments({commit, dispatch}, data) {
      return CrmService.deleteDealAttachment(data.dealId, data.attachmentIds).then(() => {
        dispatch('loadDealAttachments', data.dealId);
      })
    },
    downloadDealAttachment({commit}, data) {
      return CrmService.downloadDealAttachment(data.dealId, data.attachment);
    },
    loadBids({commit, state}) {
      return CrmService.getBids(state.deal.id).then(bids => {
        commit('fillDealBids', bids);
      })
    },
    createBid({commit, state}, data) {
      return CrmService.createBid(data.dealId, data).then(bid => {
        commit('pushDealBids', bid);
      })
    },
    toggleRemovableAgent: ({state}, agent) => {
      const i = state.deal.agents.findIndex(a => a.agent_id === agent.agent_id);
      state.deal.agents.splice(i, 1, {...agent, removable: !agent.removable})
    },
  }
}

import CrmService from "../../../api/CRM/CrmService";
import _ from 'lodash';

const getDefaultState = () => {
  return {
    deal: {},
    dealHistory: [],
    board: {},
    assignableUsers: [],
    dealBlueprint: {
      title: null,
      state: null,
      sum: null,
      board: {id: null},
      company: {
        entity: {
          fullName: null,
          inn: null,
          ogrn: null,
          contacts: [],
        },
      },
      responsibleUser: {id: null},
      manager: {id: null},
      department: {id: null},
    },
    contactBlueprint: {
      fio: null,
      phones: [{value: null}],
      emails: [{value: null}],
      position: null,
    },
  }
}

const state = _.cloneDeep(getDefaultState())

export default {
  namespaced: true,
  state,
  getters: {
    deal: state => state.deal,
    dealHistory: state => state.dealHistory,
    board: state => state.board,
    isDealLoaded: state => Object.values(state.deal).length > 0,
    isBoardLoaded: state => state.board.id !== undefined,
    assignableUsers: state => state.assignableUsers,
  },
  mutations: {
    fillDeal: (state, payload) => state.deal = payload,
    fillDealHistory: (state, payload) => state.dealHistory = payload,
    fillBoard: (state, payload) => state.board = payload,
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
    fillDealFromBlueprint: state => {
      state.deal = _.cloneDeep(state.dealBlueprint)
      state.deal.state = state.board.states[0].id
      state.deal.board.id = state.board.id
    },
    resetCompany: state => {
      state.deal.company = _.cloneDeep(state.dealBlueprint.company)
    },
    addContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.deal.company.entity.contacts.push(contact)
    },
    deleteEntityContactByIndex: (state, index) => state.deal.company.entity.contacts.splice(index, 1),
    reset: state => Object.assign(state, _.cloneDeep(getDefaultState())),
  },
  actions: {
    loadDeal({commit}, dealId) {
      return CrmService.getDeal(dealId)
        .then(deal => commit('fillDeal', deal))
    },
    loadAssignableUsers({commit}) {
      return CrmService.getAssignableUsers()
        .then(users => commit('fillAssignableUsers', users));
    },
    loadBoard({commit}, boardId) {
      return CrmService.getBoard(boardId)
        .then(boards => commit('fillBoard', boards))
    },
    loadDealHistory({getters, commit}) {
      return CrmService.getDealHistory(getters.deal.id)
        .then(history => commit('fillDealHistory', history));
    },
  }
}

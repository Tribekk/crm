import CrmService from "../../../api/CRM/CrmService";
import _ from 'lodash';

const STORE_NAME = 'crm';

const store = {
  namespaced: true,
  state: {
    deal: {},
    dealHistory: [],
    board: {},
    deals: [],
    idDealsLoaded: false,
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
  },
  getters: {
    deal: state => state.deal,
    dealHistory: state => state.dealHistory,
    board: state => state.board,
    isDealLoaded: state => Object.values(state.deal).length > 0,
    isBoardLoaded: state => state.board.id !== undefined,
    assignableUsers: state => state.assignableUsers,
    deals: state => state.deals,
  },
  mutations: {
    fillDeal: (state, payload) => state.deal = payload,
    fillDealHistory: (state, payload) => state.dealHistory = payload,
    resetDeal: state => state.deal = {},
    resetDealHistory: state => state.dealHistory = [],
    fillBoard: (state, payload) => state.board = payload,
    fillDeals: (state, payload) => state.deals = payload,
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
    fillDealFromBlueprint: state => {
      state.deal = _.cloneDeep(state.dealBlueprint)
      state.deal.state = state.board.states[0].id
      state.deal.board.id = state.board.id
    },
    addContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.deal.company.entity.contacts.push(contact)
    },
    deleteEntityContactByIndex: (state, index) => state.deal.company.entity.contacts.splice(index, 1),
  },
  actions: {
    loadDeal({commit}, dealId) {
      return CrmService.getDeal(dealId)
        .then(deal => commit('fillDeal', deal))
    },
    loadBoards({commit}) {
      return CrmService.getBoards()
        .then(boards => commit('fillBoards', boards))
    },
    loadDealsForBoard({commit}, boardId) {
      return CrmService.getDealsForBoard(boardId)
        .then(deals => commit('fillDeals', deals))
    },
    loadDeals({commit}, {filter, page, limit}) {
      return CrmService.getDeals(filter, page, limit)
        .then(response => {
          commit('fillDeals', response.items)
          return response
        })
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

const register = (rootStore) => {
  if (rootStore.hasModule(STORE_NAME)) {
    rootStore.unregisterModule(STORE_NAME);
  }
  rootStore.registerModule(STORE_NAME, store);
};

const unregister = (rootStore) => {
  if (rootStore.hasModule(STORE_NAME)) {
    rootStore.unregisterModule(STORE_NAME);
  }
};

export {
  register,
  unregister
}

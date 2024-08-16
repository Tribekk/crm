import CrmService from "../../../api/CRM/CrmService";
import Promise from "lodash/_Promise";

const STORE_NAME = 'crm';

const store = {
  namespaced: true,
  state: {
    deal: {},
    dealHistory: [],
    board: {},
    deals: [],
    idDealsLoaded: false,
    possibleResponsibleUsers: [],
  },
  getters: {
    deal: state => state.deal,
    dealHistory: state => state.dealHistory,
    board: state => state.board,
    isDealLoaded: state => Object.values(state.deal).length > 0,
    isBoardLoaded: state => state.board.id !== undefined,
    possibleResponsibleUsers: state => state.possibleResponsibleUsers,
    deals: state => state.deals,
  },
  mutations: {
    fillDeal: (state, payload) => state.deal = payload,
    fillDealHistory: (state, payload) => state.dealHistory = payload,
    resetDeal: state => state.deal = {},
    resetDealHistory: state => state.dealHistory = [],
    fillBoard: (state, payload) => state.board = payload,
    fillDeals: (state, payload) => state.deals = payload,
    fillPossibleResponsibleUsers: (state, payload) => state.possibleResponsibleUsers = payload,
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
    loadPossibleResponsibleUsers({commit}) {
      return CrmService.getPossibleResponsibleUsers()
        .then(users => commit('fillPossibleResponsibleUsers', users));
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

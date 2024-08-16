import CrmService from "../../../api/CRM/CrmService";
import Promise from "lodash/_Promise";

const STORE_NAME = 'crm';

const store = {
  namespaced: true,
  state: {
    currentDeal: {},
    currentDealHistory: [],
    board: {},
    deals: [],
    idDealsLoaded: false,
    possibleResponsibleUsers: [],
  },
  getters: {
    currentDeal: state => state.currentDeal,
    currentDealHistory: state => state.currentDealHistory,
    board: state => state.board,
    isCurrentDealLoaded: state => Object.values(state.currentDeal).length > 0,
    isCurrentBoardLoaded: state => state.board.id !== undefined,
    deals: state => state.deals,
    idDealsLoaded: state => state.idDealsLoaded,
    possibleResponsibleUsers: state => state.possibleResponsibleUsers,
  },
  mutations: {
    fillCurrentDeal: (state, payload) => state.currentDeal = payload,
    fillCurrentDealHistory: (state, payload) => state.currentDealHistory = payload,
    resetCurrentDealHistory: state => state.currentDealHistory = [],
    fillBoard: (state, payload) => state.board = payload,
    fillDeals: (state, payload) => {
      state.deals = payload;
      state.idDealsLoaded = true;
    },
    fillPossibleResponsibleUsers: (state, payload) => state.possibleResponsibleUsers = payload,
  },
  actions: {
    loadCurrentDeal({commit}, dealId) {
      return CrmService.getDeal(dealId)
        .then(deal => commit('fillCurrentDeal', deal))
    },
    loadBoards({commit}) {
      return CrmService.getBoards()
        .then(boards => commit('fillBoards', boards))
    },
    loadDeals({commit}, boardId) {
      return CrmService.getDealsForBoard(boardId)
        .then(deals => commit('fillDeals', deals))
    },
    loadPossibleResponsibleUsers({commit}) {
      return CrmService.getPossibleResponsibleUsers()
        .then(users => commit('fillPossibleResponsibleUsers', users));
    },
    loadBoard({commit}, boardId) {
      return CrmService.getBoard(boardId)
        .then(boards => commit('fillBoard', boards))
    },
    loadCurrentDealHistory({getters, commit}) {
      return CrmService.getDealHistory(getters.currentDeal.id)
        .then(history => commit('fillCurrentDealHistory', history));
    }
  }
}

const register = (rootStore) => {
  if (rootStore.state[STORE_NAME]) {
    rootStore.unregisterModule(STORE_NAME);
  }
  rootStore.registerModule(STORE_NAME, store);
};

const unregister = (rootStore) => {
  if (rootStore.state[STORE_NAME]) {
    rootStore.unregisterModule(STORE_NAME);
  }
};

export {
  register,
  unregister
}

import CrmService from "../../../api/CRM/CrmService";
import Promise from "lodash/_Promise";

const STORE_NAME = 'crm';

const store = {
  namespaced: true,
  state: {
    currentDeal: {},
    currentBoardId: null,
    boards: [],
    deals: [],
    idDealsLoaded: false,
    possibleResponsibleUsers: [],
  },
  getters: {
    currentDeal: state => state.currentDeal,
    currentBoard: state => state.boards.find(item => item.id === state.currentBoardId),
    isCurrentDealLoaded: state => Object.values(state.currentDeal).length > 0,
    isCurrentBoardLoaded: (state, getters) => getters?.currentBoard?.id !== undefined,
    boards: state => state.boards,
    deals: state => state.deals,
    idDealsLoaded: state => state.idDealsLoaded,
    possibleResponsibleUsers: state => state.possibleResponsibleUsers,
  },
  mutations: {
    fillCurrentDeal: (state, payload) => state.currentDeal = payload,
    fillCurrentBoardId: (state, payload) => state.currentBoardId = payload,
    resetCurrentDeal: state => state.currentDeal = {},
    resetCurrentBoard: state => state.currentBoard = {},
    fillBoards: (state, payload) => state.boards = payload,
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
    }
  }
}

const register = (rootStore) => {
  if (rootStore.state[STORE_NAME]) {
    rootStore.unregisterModule(STORE_NAME);
  }
  rootStore.registerModule(STORE_NAME, store);
};

const unRegister = (rootStore) => {
  if (rootStore.state[STORE_NAME]) {
    rootStore.unregisterModule(STORE_NAME);
  }
};

export {
  register,
  unRegister
}

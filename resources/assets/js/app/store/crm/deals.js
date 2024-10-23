import CrmService from "../../../api/CRM/CrmService";

const getDefaultState = () => {
  return {
    board: {},
    deals: [],
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state,
  getters: {
    board: state => state.board,
    isBoardLoaded: state => state.board.id !== undefined,
    deals: state => state.deals,
  },
  mutations: {
    fillBoard: (state, payload) => state.board = payload,
    fillDeals: (state, payload) => state.deals = payload,
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadDealsForBoard({commit}, {boardId, filter}) {
      return CrmService.getDealsForBoard(boardId, filter)
        .then(deals => commit('fillDeals', deals))
    },
    loadDeals({commit}, {filter, page, limit}) {
      return CrmService.getDeals(filter, page, limit)
        .then(response => {
          commit('fillDeals', response.items)
          return response
        })
    },
    loadBoard({commit}, boardId) {
      return CrmService.getBoard(boardId)
        .then(boards => commit('fillBoard', boards))
    },
  }
}

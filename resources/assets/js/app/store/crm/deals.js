import CrmService from "../../../api/CRM/CrmService";

const getDefaultState = () => {
  return {
    board: {},
    boardStat: {},
    deals: [],
    dealsGroupByState: {},
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state,
  getters: {
    board: state => state.board,
    boardStat: state => state.boardStat,
    isBoardLoaded: state => state.board.id !== undefined,
    deals: state => state.deals,
    dealsGroupByState: state => state.dealsGroupByState,
  },
  mutations: {
    fillBoard: (state, payload) => state.board = payload,
    fillBoardStat: (state, payload) => state.boardStat = { ...payload },
    fillDeals: (state, payload) => state.deals = payload,
    fillDealsGroupByState: (state, payload) => state.dealsGroupByState = { ...payload },
    fillDealsByState: (state, payload) => {
      let items = { ...state.dealsGroupByState }
      items[payload.state] = {
        ...payload.response[payload.state],
        deals: state.dealsGroupByState[payload.state].deals.concat(payload.response[payload.state].deals)
      }
      state.dealsGroupByState = { ...items }
    },
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadDealsForBoard({commit}, {boardId, filter}) {
      CrmService.getBoardStat(boardId, filter).then(response => commit('fillBoardStat', response))
      return CrmService.getDealsForBoard(boardId, filter).then(response => commit('fillDealsGroupByState', response))
    },
    loadDealsForState({commit}, {boardId, state, cursor, filter}) {
      return CrmService.getDealsForState(boardId, state, cursor, filter).then(response => commit('fillDealsByState', {
        state,
        response
      }))
    },
    loadDeals({commit}, {filter, page, limit}) {
      return CrmService.getDeals(filter, page, limit).then(response => {
        commit('fillDeals', response.items)
        return response
      })
    },
    loadBoard({commit}, boardId) {
      return CrmService.getBoard(boardId).then(response => commit('fillBoard', response))
    },
  }
}

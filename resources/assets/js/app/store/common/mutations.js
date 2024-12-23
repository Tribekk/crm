
export default {
  /** Количество заявок, направленных менеджеру */
  setBidPassedCount(state, bidPassedCount) {
    state.bidPassedCount = bidPassedCount;
  },
  fillNonViewedTasks(state, payload) {
    state.nonViewedTasks = payload
  },
  setDealYears(state, payload) {
    state.dealYears = payload
  }
}

import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export let common = {
  namespaced: true,
  state: {
    /** Количество заявок, направленных менеджеру */
    bidPassedCount: -1,
    nonViewedTasks: [],
    /** Года, за которые есть сделки */
    dealYears: [],
  },
  getters,
  mutations,
  actions,
};

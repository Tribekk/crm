import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export let common = {
  namespaced: true,
  state: {
    /** Количество заявок, направленных менеджеру */
    bidPassedCount: -1,
    nonViewedTasks: [],
  },
  getters,
  mutations,
  actions,
};

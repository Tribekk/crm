import getters from './getters'
import mutations from './mutations'

export let common = {
  namespaced: true,
  state: {
    /** Количество заявок, направленных менеджеру */
    bidPassedCount: -1,
  },
  getters,
  mutations
};

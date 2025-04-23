import getters from './getters'
import mutations from './mutations'

export let user = {
  namespaced: true,
  state: {
    permissions: [],
  },
  getters,
  mutations
};

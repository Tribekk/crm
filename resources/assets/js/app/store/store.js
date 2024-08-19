import Vue from 'vue';
import Vuex from 'vuex';
import { user } from './user'
import { common } from './common'
import actions from './actions';
import getters from './getters';
import mutations from './mutations';

Vue.use(Vuex);

const store = new Vuex.Store({
  state: {
    mobileMode: false,
    showMenu: true,
    purchaseData: {},
    banksConfigs: {},
    directories: {
      managers: [],
      agents: [],
    },
    crmBoards: [],
    departments: [],
  },
  actions,
  getters,
  mutations,
  modules: {
    user,
    common,
  },
});

export default store

import Vue from 'vue';
import Vuex from 'vuex';
import { user } from './user'
import actions from './actions';
import getters from './getters';
import mutations from './mutations';

import { getStore as continueCreateModule, STORE_NAME as continueCreateModuleStoreName } from '../modules/Client/Bid/ContinueCreate/store';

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
  },
  actions,
  getters,
  mutations,
  modules: {
    user,
  },
});

store.registerModule(continueCreateModuleStoreName, continueCreateModule());
export default store

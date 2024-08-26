import Vue from 'vue';
import Vuex from 'vuex';
import { user } from './user'
import { common } from './common'
import actions from './actions';
import getters from './getters';
import mutations from './mutations';
import tasks from "./tasks";
import task from './task';
import deals from './crm/deals';
import deal from './crm/deal';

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
    previousPage: null,
  },
  actions,
  getters,
  mutations,
  modules: {
    user,
    common,
    tasks,
    task,
    deals,
    deal,
  },
});

export default store

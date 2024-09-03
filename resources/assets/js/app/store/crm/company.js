import CrmService from "../../../api/CRM/CrmService";
import _ from 'lodash';

const getDefaultState = () => {
  return {
    company: {
      entity: {
        fullName: null,
        inn: null,
        ogrn: null,
        contacts: [],
      },
    },
    companyHistory: [],
    assignableUsers: [],
    contactBlueprint: {
      fio: null,
      phones: [{value: null}],
      emails: [{value: null}],
      position: null,
    },
  }
}

const state = _.cloneDeep(getDefaultState())

export default {
  namespaced: true,
  state,
  getters: {
    company: state => state.company,
    companyHistory: state => state.companyHistory,
    isCompanyLoaded: state => Object.values(state.company).length > 0,
    assignableUsers: state => state.assignableUsers,
  },
  mutations: {
    fillCompany: (state, payload) => state.company = payload,
    fillCompanyHistory: (state, payload) => state.companyHistory = payload,
    addContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.company.entity.contacts.push(contact)
    },
    deleteEntityContactByIndex: (state, index) => state.company.entity.contacts.splice(index, 1),
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
    reset: state => Object.assign(state, _.cloneDeep(getDefaultState())),
  },
  actions: {
    loadCompany({commit}, companyId) {
      return CrmService.getCompany(companyId)
        .then(company => commit('fillCompany', company))
    },
    loadCompanyHistory({getters, commit}, companyId) {
      return CrmService.getCompanyHistory(companyId)
        .then(history => commit('fillCompanyHistory', history));
    },
    loadAssignableUsers({commit}) {
      return CrmService.getAssignableUsers()
        .then(users => commit('fillAssignableUsers', users));
    },
  }
}

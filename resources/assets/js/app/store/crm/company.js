import _ from 'lodash';
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import ApiUserService from "@/js/api/UserService";

const getDefaultState = () => {
  const data = {
    company: {
      entity: {
        fullName: null,
        inn: null,
        ogrn: null,
        contacts: [],
      },
      responsibleUser: {
        id: null,
      }
    },
    duplicate: null,
    originalCompany: {},
    companyHistory: [],
    companyDeals: [],
    assignableUsers: [],
    contactBlueprint: {
      fio: null,
      phone: null,
      email: null,
    },
    founderBlueprint: {
      fio: 'Новый учредитель',
      documentCode: null,
      documentDate: null,
      documentIssued: null,
      documentNumber: null,
      documentSeries: null,
      firstName: null,
      inn: null,
      lastName: null,
      middleName: null,
      share: 0
    },
  }
  data.originalCompany = _.cloneDeep(data.company)

  return data
}

const state = _.cloneDeep(getDefaultState())

export default {
  namespaced: true,
  state,
  getters: {
    company: state => state.company,
    duplicate: state => state.duplicate,
    companyHistory: state => state.companyHistory,
    companyDeals: state => state.companyDeals,
    isCompanyLoaded: state => Object.values(state.company).length > 0,
    assignableUsers: state => state.assignableUsers,
    isCompanyModified: state => JSON.stringify(state.company) !== JSON.stringify(state.originalCompany)
  },
  mutations: {
    fillCompany: (state, payload) => state.company = payload,
    fillOriginalCompany: (state, payload) => state.originalCompany = payload,
    fillCompanyHistory: (state, payload) => state.companyHistory = payload,
    fillCompanyDeals: (state, payload) => state.companyDeals = payload,
    addContactFromBlueprint: state => {
      const contact = _.cloneDeep(state.contactBlueprint)
      state.company.entity.contacts.push(contact)
    },
    deleteEntityContactByIndex: (state, index) => {
      state.company.entity.contacts.splice(
        index,
        1,
        {...state.company.entity.contacts[index], removable: true}
      )
    },
    restoreEntityContactByIndex: (state, index) => {

      state.company.entity.contacts.splice(
        index,
        1,
        {...state.company.entity.contacts[index], removable: false}
      )
    },
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
    resetCompanyToOriginal: state => {
      state.company = _.cloneDeep(state.originalCompany)
    },
    reset: state => Object.assign(state, _.cloneDeep(getDefaultState())),
    setDuplicate: (state, payload) => state.duplicate = payload,
    addFounderFromBlueprint: state => {
      const founder = _.cloneDeep(state.founderBlueprint)
      state.company.entity.founders.push(founder)
    },
    restoreFounderByIndex: (state, index) => {
      const item = {...state.company.entity.founders[index], removable: false};
      state.company.entity.founders.splice(index, 1, item);
    },
    removeFounderByIndex: (state, index) => {
      const item = {...state.company.entity.founders[index], removable: true};
      state.company.entity.founders.splice(index, 1, item);
    },
  },
  actions: {
    resetCompany({commit}) {
      const emptyCompany = {
        entity: {
          fullName: null,
          inn: null,
          ogrn: null,
          contacts: [],
        },
        responsibleUser: {
          id: null
        }
      };
      commit('fillCompany', emptyCompany)
      commit('fillOriginalCompany', _.cloneDeep(emptyCompany))
      commit('setDuplicate', null)
    },
    loadCompany({commit}, companyId) {
      return CrmCompanyService.getCompany(companyId).then(company => {
        commit('fillCompany', company)
        commit('fillOriginalCompany', _.cloneDeep(company))
        commit('setDuplicate', null)
      })
    },
    loadCompanyHistory({getters, commit}, companyId) {
      return CrmCompanyService.getCompanyHistory(companyId).then(history => commit('fillCompanyHistory', history));
    },
    loadCompanyDeals({getters, commit}, companyId) {
      return CrmCompanyService.getCompanyDeals(companyId).then(history => commit('fillCompanyDeals', history));
    },
    loadAssignableUsers({commit}) {
      return ApiUserService.getAssignableUsers().then(users => commit('fillAssignableUsers', users));
    },
    async createCompany({commit, getters}) {
      commit('fillOriginalCompany', _.cloneDeep(getters.company))
      return CrmCompanyService.createCompany({
        ...getters.company.entity,
        responsibleUserId: getters.company.responsibleUserId
      })
    },
    async saveCompany({commit, getters}) {
      await CrmCompanyService.updateCompany(getters.company.id, getters.company)
      commit('fillOriginalCompany', _.cloneDeep(getters.company))
    },
    async deleteCompany({commit}, companyId) {
      return await CrmCompanyService.deleteCompany(companyId).then(response => {
        return Promise.resolve(response);
      })
    },
  }
}

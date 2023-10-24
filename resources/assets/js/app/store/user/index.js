import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export const user = {
  namespaced: true,
  state: {
    id: '',
    lastName: '',
    firstName: '',
    middleName: '',
    gender: '',
    timezone: null,
    birthDate: null,
    logo: '',
    role: [],
    permissions: [],
    notifications: {
      unreadCount:0,
      list:[]
    },
    fioStr: '',
    type: '',
    email: '',
    phone: '',
    isBlocked: false,
    botConnect: false,
    userForSign: false,
    receiveEmail: '',
  },
  getters,
  actions,
  mutations
};

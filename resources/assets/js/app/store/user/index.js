import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export let user = {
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
      unreadCount: 0,
      list: []
    },
    fioStr: '',
    type: '',
    email: '',
    phone: '',
    isBlocked: false,
    botConnect: false,
    userForSign: false,
    receiveEmail: '',
    departmentId: null,
    departmentName: null,
    position: {},
    widgets: [],
  },
  getters,
  actions,
  mutations
};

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
    timezone: null,
    role: [],
    permissions: [],
    notifications: {
      unreadCount: 0,
      list: []
    },
    fioStr: '',
    email: '',
    phone: '',
    isBlocked: false,
    departmentId: null,
    departmentName: null,
    position: {},
    widgets: [],
    notificationsSettingList: [],
  },
  getters,
  actions,
  mutations
};

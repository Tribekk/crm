export default {
  id: state => state.id,
  lastName: state => state.lastName,
  firstName: state => state.firstName,
  middleName: state => state.middleName,
  fioStr: state => state.fioStr,
  email: state => state.email,
  timezone: state => state.timezone,
  phone: state => state.phone,
  isBlocked: state => state.isBlocked,
  role: state => state.role,
  permissions: state => state.permissions,
  departmentId: state => state.departmentId,
  departmentName: state => state.departmentName,
  position: state => state.position,
  hasPermission: state => permission => {
    if (!state.permissions || !permission) return false
    if (typeof permission === "string") {
      return state.permissions.indexOf(permission) !== -1
    }
    return state.permissions.filter(x => permission.includes(x)).length > 0;
  },
  widgets: state => state.widgets,
  notifications: state => state.notifications,
  notificationsSettingList: state => state.notificationsSettingList,
}

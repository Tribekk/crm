export default {
  permissions: state => state.permissions,
  hasPermission: state => permission => {
    if (!state.permissions || !permission) return false
    if (typeof permission === "string") {
      return state.permissions.indexOf(permission) !== -1
    }
    return state.permissions.filter(x => permission.includes(x)).length > 0;
  },
}

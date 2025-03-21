export default {
  setNotifications(state, notifications) {
    state.notifications = notifications
  },
  setDepartmentId(state, departmentId) {
    state.departmentId = departmentId
  },
  setWidgets(state, widgets) {
    state.widgets = widgets
  },
  fillUser(state, user) {
    state.id = user.id;
    state.lastName = user.lastName;
    state.firstName = user.firstName;
    state.middleName = user.middleName;
    state.timezone = user.timezone;
    state.fioStr = user.fioStr;
    state.birthDate = user.birthDate;
    state.gender = user.gender;
    state.type = user.type;
    state.email = user.email;
    state.phone = user.phone;
    state.role = user.role;
    state.permissions = user.permissions;
    state.receiveEmail = user.receiveEmail;
    state.isBlocked = user.isBlocked;
    state.logo = user.logo;
    state.departmentId = user.departmentId;
    state.departmentName = user.departmentName;
    state.position = user.position;
    state.widgets = user.widgets;
  },
}

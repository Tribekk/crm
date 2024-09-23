
export default {
  setId(state, id) {
    state.id = id;
  },
  setLastName(state, fio) {
    state.lastName = fio;
  },
  setFirstName(state, fio) {
    state.firstName = fio;
  },
  setMiddleName(state, fio) {
    state.middleName = fio;
  },
  setTimezone(state, timezone) {
    state.timezone = timezone;
  },
  setGender(state, gender) {
    state.gender = gender;
  },
  setFioStr(state, fioStr) {
    state.fioStr = fioStr;
  },
  setBirthDate(state, birthDate) {
    state.birthDate = birthDate;
  },
  setType(state, type) {
    state.type = type;
  },
  setEmail(state, email) {
    state.email = email;
  },
  setPhone(state, phone) {
    state.phone = phone;
  },
  setLogo(state, logo) {
    state.logo = logo;
  },
  setBlocked(state, isBlocked) {
    state.isBlocked = isBlocked;
  },
  setUserForSign(state, userForSign) {
    state.userForSign = userForSign;
  },
  setReceiveEmail(state, receiveEmail) {
    state.receiveEmail = receiveEmail;
  },
  setTwoFactorEnabled(state, twoFactorEnabled) {
    state.twoFactorEnabled = twoFactorEnabled;
  },
  setAgreeStock(state, agreeStock) {
    state.agreeStock = agreeStock;
  },
  setBotConnect(state, botConnect) {
    state.botConnect = botConnect;
  },
  setRole(state, role) {
    state.role = role;
  },
  setPermissions(state, permissions) {
    state.permissions = permissions;
  },
  setNotifications(state, notifications) {
    state.notifications = notifications;
  },
  setDepartmentId(state, departmentId) {
    state.departmentId = departmentId;
  },
  fillUser(state, user) {
    state.id =  user.id;
    state.lastName =  user.lastName;
    state.firstName =  user.firstName;
    state.middleName =  user.middleName;
    state.timezone =  user.timezone;
    state.fioStr =  user.fioStr;
    state.birthDate =  user.birthDate;
    state.gender =  user.gender;
    state.type =  user.type;
    state.email =  user.email;
    state.phone =  user.phone;
    state.role =  user.role;
    state.permissions =  user.permissions;
    state.receiveEmail =  user.receiveEmail;
    state.isBlocked =  user.isBlocked;
    state.logo = user.logo;
    state.departmentId = user.departmentId;
    state.departmentName = user.departmentName;
  },
}

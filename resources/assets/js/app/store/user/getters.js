import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import { parseISO } from "date-fns";
import AgentStatusesEnum from "@/js/api/Enums/AgentStatusesEnum";

export default {
  id: state => state.id,
  lastName: state => state.lastName,
  firstName: state => state.firstName,
  middleName: state => state.middleName,
  gender: state => state.gender,
  fioStr: state => state.fioStr,
  type: state => state.type,
  email: state => state.email,
  timezone: state => state.timezone,
  phone: state => state.phone,
  logo: state => state.logo,
  receiveEmail: state => state.receiveEmail,
  twoFactorEnabled: state => state.twoFactorEnabled,
  agreeStock: state => state.agreeStock,
  botConnect: state => state.botConnect,
  isBlocked: state => state.isBlocked,
  role: state => state.role,
  permissions: state => state.permissions,
  notifications: state => state.notifications,
  wallet: state => state.wallet,
  userForSign: state => state.userForSign,
  birthDate: state => state.birthDate,
  isClient: state => state.type === UserTypeEnum.TYPE_ENTITY.key,
  isAgent: state => state.type === UserTypeEnum.TYPE_AGENT.key,
  isEmployee: state => state.type === UserTypeEnum.TYPE_EMPLOYEE.key,
  departmentId: state => state.departmentId,

  todayBirthday: state => {
    if (state.birthDate) {
      let now = new Date();
      let birthDay = parseISO(state.birthDate);
      return birthDay.getDate() === now.getDate() && birthDay.getMonth() === now.getMonth();
    }
    return false;
  },

  hasUserType: state => userType => {
    if (!state.type || !userType) return false
    if (typeof userType === "string") {
      return state.type === userType
    }
    return userType.filter(x => x === state.type).length > 0;
  },

  hasRole: state => role => {
    if (!state.role || !role) return false
    if (typeof role === "string") {
      return state.role.indexOf(role) !== -1
    }
    return state.role.filter(x => role.includes(x)).length > 0;
  },

  hasPermission: state => permission => {
    if (!state.permissions || !permission) return false
    if (typeof permission === "string") {
      return state.permissions.indexOf(permission) !== -1
    }
    return state.permissions.filter(x => permission.includes(x)).length > 0;
  }
}

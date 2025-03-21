import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import {parseISO} from "date-fns";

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
  isBlocked: state => state.isBlocked,
  role: state => state.role,
  permissions: state => state.permissions,
  notifications: state => state.notifications,
  birthDate: state => state.birthDate,
  isEmployee: state => state.type === UserTypeEnum.TYPE_EMPLOYEE.key,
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
}

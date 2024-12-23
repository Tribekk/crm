import TaskService from "../../../api/Tasks/TaskService";
import CrmService from "../../../api/CRM/CrmService";

export default {
  loadNonViewedTasks({commit}) {
    return TaskService.getNonViewedTasks().then(ids => commit('fillNonViewedTasks', ids ?? []))
  },
  loadDealYears({commit}) {
    return CrmService.getDealYears().then(items => commit('setDealYears', items ?? []))
  },
}

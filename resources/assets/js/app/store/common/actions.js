import TaskService from "../../../api/Tasks/TaskService";

export default {
  loadNonViewedTasks({commit}) {
    return TaskService.getNonViewedTasks().then(ids => commit('fillNonViewedTasks', ids ?? []))
  }
}

import Server from '../util/Server';
import CrmService from "../../api/CRM/CrmService";
import ApiDepartmentService from "../../api/Directories/DepartmentService";

Server.Init();

export default {
  loadDirectories({commit}, payload) {
    return Server.get(`/directories`).then(response => {
      commit('setDirectories', response.data.data);
    });
  },
  broadcastProcess(store, payload) {
    if (payload.mutation && this._mutations[payload.mutation]) {
      store.commit(payload.mutation, payload.data);
    } else if (payload.action && this._actions[payload.action]) {
      store.dispatch(payload.action, payload.data);
    }
  },
  loadCrmBoards({commit}) {
    return CrmService.getBoards().then(boards => {
      commit('setCrmBoards', boards)
    })
  },
  loadDepartments({commit}) {
    return ApiDepartmentService.getDepartments().then(list => {
      commit('setDepartments', list)
    })
  },
};

import Server from '../util/Server';
import CrmService from "../../api/CRM/CrmService";

Server.Init();

export default {
  loadDirectories({commit}, payload) {
    return Server.get(`/directories`).then(response => {
      commit('setDirectories', response.data.data);
    });
  },
  broadcastProcess(store, payload) {
    if (!payload.action) {
      return;
    }
    store.commit(payload.action, payload.data);
  },
  loadCrmBoards({commit}) {
    return CrmService.getBoards().then(boards => {
      commit('setCrmBoards', boards)
    })
  }
};

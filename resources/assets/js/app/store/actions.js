import Server from '../util/Server';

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
};

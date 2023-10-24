import Server from '../util/Server';

Server.Init();

export default {
  loadCountComment({commit}, payload) {
    return Server.get(`/bids/${ payload }/comments/count`, {
      params: {
        subjectType: 'bid',
        subjectId: payload
      }
    })
      .then(response => {
        const data = response.data.data;
        commit('setCountComment', data.count);
      })
  },
};

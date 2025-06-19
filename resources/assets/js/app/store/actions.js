import Server from '../util/Server';
import CrmService from "../../api/CRM/CrmService";
import ApiDepartmentService from "../../api/Directories/DepartmentService";

Server.Init();

export default {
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
  centrifugoTest({commit}) {
    console.log('connect')
  },
  notificationSipuniCall({commit}, data) {
    console.log('Sipuni Call: ' + data.callId)
    console.log(data)
    const deals = data.dealIds ?? []
    if (deals.length === 0) return
    deals.forEach(dealId => {
      commit('addSipuniCall', {number: data.number, callId: data.callId, dealId})
      navigator.serviceWorker.getRegistration().then(function (registration) {
        registration.showNotification('Входящий звонок', {
          icon: '/images/logo/logo.png',
          body: 'Входящий звонок с сайта',
          tag: 'sipuni-call',
          data: {callId: data.callId, dealId},
          requireInteraction: true,
          actions: [
            {action: 'open', title: 'Открыть заявку'},
            {action: 'close', title: 'Закрыть'}
          ],
        }).then(request => {
          console.log('Входящий звонок: открыли уведомление')
        });
      });
    })
  },
  notificationSipuniCallCancel({commit}, data) {
    console.log('Sipuni Call Cancel: ' + data.callId)
    commit('deleteSipuniCall', data)
    navigator.serviceWorker.getRegistration().then(function (registration) {
      registration.getNotifications().then(notifications => {
        notifications.forEach(notification => {
          if ((notification.data?.callId ?? null) === data.callId) {
            notification.close()
            console.log('Входящий звонок: закрыли уведомление')
          }
        });
      })
    });
  },
};

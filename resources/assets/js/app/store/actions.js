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
    navigator.serviceWorker.getRegistration().then(function (registration) {
      registration.showNotification('Входящий звонок', {
        icon: '/images/logo/logo.png',
        body: 'Входящий звонок с сайта',
        tag: 'sipuni-call',
        data: data,
        requireInteraction: true,
      }).then(request => {
        console.log('Входящий звонок: открыли уведомление')
      });
    });
  },
  notificationSipuniCallCancel({commit}, data) {
    console.log('Sipuni Call Cancel: ' + data.callId)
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
  // notificationSipuniAnswer({commit}, dealId) {
    // console.log('Sipuni Answer')
    // console.log(dealId)
    // navigator.serviceWorker.getRegistration().then(function (registration) {
    //   registration.showNotification('Заявка создана', {
    //     icon: '/images/logo/logo.png',
    //     body: 'Создана новая заявка со входа',
    //     actions: [
    //       {action: 'open', title: 'Открыть заявку'},
    //       {action: 'close', title: 'Закрыть'}
    //     ],
    //     data: {dealId},
    //   }).then(r => {
    //     console.log('Уведомление отправлено')
    //   });
    // });
  // },
};

import Server from "@app/util/Server";
import ApiNotificationService from "@/js/api/NotificationService";

Server.Init();

export default {
  loadNotifications({ commit }) {
    return ApiNotificationService.all()
      .then((result) => {
        commit('setNotifications', result);
      });
  },
};

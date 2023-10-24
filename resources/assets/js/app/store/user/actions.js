import Server from "@app/util/Server";
import ApiNotificationService from "@/js/api/NotificationService";
import Cookies from 'js-cookie';
import WalletService from "@/js/api/WalletService";

Server.Init();

export default {

  loadNotifications({ commit }) {
    return ApiNotificationService.all()
      .then((result) => {
        commit('setNotifications', result);
      });
  },

  loadWallet({commit}) {
    return WalletService.getWallet().then(wallet => {
        commit('setWallets', wallet);
      })
  },

};

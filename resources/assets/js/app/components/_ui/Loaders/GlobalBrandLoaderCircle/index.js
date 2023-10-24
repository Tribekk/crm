import component from "./GlobalBrandLoaderCircle.vue";
import Vue from "vue";

export default {

  popup: null,
  
  show(message = null) {
    if (!document.getElementById("loader")) {
      const popupComponent = Vue.extend(component);
      this.popup = new popupComponent({
        el: document.createElement("div"),
      });
      if (message) {
        this.popup.setMessage(message);
      }
      return this.popup;
    } else if (message) {
      this.setMessage(message);
    }
  },
  
  hide() {
    if (document.getElementById("loader")) {
      let elem = document.getElementById("loader");
      elem.parentNode.removeChild(elem);
      this.showLoader = false;
    }
    this.popup = null;
  },

  setMessage(message) {
    if (this.popup) {
      this.popup.setMessage(message);
    }
  },

};

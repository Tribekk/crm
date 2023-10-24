import component from "./SupportWindow.vue";
import Vue from "vue";

export default {

  show() {
    if (!document.getElementById("supportModal")) {
      const supportModal = Vue.extend(component);
      new supportModal({
        el: document.createElement("div")
      });
    }
  },
  hide() {
    if (document.getElementById("supportModal")) {
      let elem = document.getElementById("supportModal");
      elem.parentNode.removeChild(elem);
    }
  }
};

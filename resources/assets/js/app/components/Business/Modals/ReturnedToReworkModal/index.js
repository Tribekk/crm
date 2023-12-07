import Vue from 'vue';
import ReturnedToReworkModal from "@app/components/Business/Modals/ReturnedToReworkModal/ReturnedToReworkModal.vue";

export default {

  component: null,

  show(params) {
    const ReturnedToReworkComponent = Vue.extend(ReturnedToReworkModal);

    this.component = new ReturnedToReworkComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    return this.component;

  },
  hide() {
    if (!document.getElementById('returned-to-rework-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.returnedToReworkModal.hide();
  }
};

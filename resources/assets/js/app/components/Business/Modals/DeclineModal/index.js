import Vue from 'vue';
import DeclineModal from "@app/components/Business/Modals/DeclineModal/DeclineModal.vue";

export default {

  component: null,

  show(params) {
    const DeclineComponent = Vue.extend(DeclineModal);

    this.component = new DeclineComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    return this.component;

  },
  hide() {
    if (!document.getElementById('decline-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.declineModal.hide();
  }
};

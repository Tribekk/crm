import Vue from 'vue';
import ConfirmModal from './ConfirmPasswordModal.vue';

export default {

  component: null,

  show(params) {
    const ConfirmComponent = Vue.extend(ConfirmModal);

    this.component = new ConfirmComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    return this.component;

  },
  hide() {
    if (!document.getElementById('confirmation-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.confirmModal.hide();
  }
};

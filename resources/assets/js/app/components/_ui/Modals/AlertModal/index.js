import Vue from 'vue';
import AlertModal from './AlertModal';

export default {

  component: null,

  show(params) {
    const AlertComponent = Vue.extend(AlertModal);

    this.component = new AlertComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    return this.component;

  },
  hide() {
    if (!document.getElementById('alert-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.alertModal.hide();
  }
};

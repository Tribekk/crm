import Vue from 'vue';
import NotActualModal from "@app/components/Business/Modals/NotActualModal/NotActualModal.vue";

export default {

  component: null,

  show(params) {
    const NotActualComponent = Vue.extend(NotActualModal);

    this.component = new NotActualComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    return this.component;

  },
  hide() {
    if (!document.getElementById('not-actual-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.notActualModal.hide();
  }
};

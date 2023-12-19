import Vue from 'vue';
import ListModal from './ListModal.vue';

export default {

  component: null,

  show(params) {
    const ListModalComponent = Vue.extend(ListModal);
    this.component = new ListModalComponent({
      el: document.createElement('div'),
      propsData: params,
    });
    this.component.show();
  },
  hide() {
    if (!document.getElementById('list-modal')) {
      return false;
    }
    if (!this.component) {
      return false;
    }
    this.component.$refs.listModal.hide();
  }
};

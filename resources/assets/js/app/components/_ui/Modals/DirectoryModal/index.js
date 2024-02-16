import Vue from 'vue';
import DirectoryModal from './DirectoryModal.vue';

export default {

  component: null,

  show(params) {
    const DirectoryComponent = Vue.extend(DirectoryModal);

    this.component = new DirectoryComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    this.component.show();

  },
  hide() {
    if (!document.getElementById('directory-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.directoryModal.hide();
  }
};

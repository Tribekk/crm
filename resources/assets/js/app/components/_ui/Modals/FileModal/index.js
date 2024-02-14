import Vue from 'vue';
import FileModal from './FileModal.vue';

export default {

  component: null,

  show(params) {
    const FileComponent = Vue.extend(FileModal);

    this.component = new FileComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    this.component.show();

  },
  hide() {
    if (!document.getElementById('file-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.fileModal.hide();
  }
};

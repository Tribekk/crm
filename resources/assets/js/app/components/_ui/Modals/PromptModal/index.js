import Vue from 'vue';
import PromptModal from './PromptModal.vue';

export default {

  component: null,

  show(params) {
    const PromptComponent = Vue.extend(PromptModal);

    this.component = new PromptComponent({
      el: document.createElement('div'),
      propsData: params,
    });

    this.component.show();

  },
  hide() {
    if (!document.getElementById('prompt-modal')) {
      return false;
    }

    if (!this.component) {
      return false;
    }

    this.component.$refs.promptModal.hide();
  }
};

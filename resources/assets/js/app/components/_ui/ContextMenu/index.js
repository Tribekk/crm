import Vue from 'vue';
import ContextMenu from './ContextMenu.vue'

export default {
  component: null,
  show(event, items, value) {
    const position = {
      top: `${event.clientY}px`,
      left: `${event.clientX}px`,
    };
    if (!document.getElementById('yo-context-menu')) {
      const YoContextMenuComponent = Vue.extend(ContextMenu);
      this.component = new YoContextMenuComponent({
        el: document.createElement('div'),
      });
      this.component.show(position, items, value);
    }
    this.component.show(position, items, value);
  },
  hide() {
    if (!this.component) {
      return false;
    }
    this.component.hide();
    if (document.getElementById('yo-context-menu')) {
      let domElement = document.getElementById("yo-context-menu");
      domElement.parentNode.removeChild(domElement);
    }
  }
};

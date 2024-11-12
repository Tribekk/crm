<template>
  <div
    v-if="isShow"
    id="yo-context-menu"
    ref="contextMenu"
    :style="position"
    v-click-outside="hide"
  >
    <ul>
      <li
        v-for="(item, i) in items"
        :key="i"
        class="p-2 px-4 cursor-pointer"
        @click="handle(item)"
        v-if="(item.isShow ?? true)"
      >
        <i v-if="item.icon" :class="`pi pi-${item.icon} mr-2`" />
        <span v-html="item.label" />
      </li>
    </ul>
  </div>
</template>

<script>

export default {
  name: "YoContextMenu",
  props: {},
  computed: {},
  data() {
    return {
      isShow: false,
      items: [],
      position: {
        top: '8px',
        left: '8px',
      },
      value: null,
    };
  },
  beforeMount() {
    if (!this.$el) {
      return;
    }
    document.body.appendChild(this.$el);
  },
  methods: {
    show(position, items, value) {
      this.value = { ...value };
      this.position = { ...position };
      this.items = items;
      this.isShow = true;
    },
    hide() {
      this.isShow = false;
    },
    handle(item) {
      if (!!item.handle) {
        item.handle(this.value);
      }
      this.hide();
    },
  }
}
</script>

<style scoped lang="scss">
@import "style.scss";
</style>


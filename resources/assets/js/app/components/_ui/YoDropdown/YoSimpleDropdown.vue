<template>
  <div class="yo-control yo-simple-dropdown">

    <simple-drop-down-list
      v-if="direction === 'top' && listExpanded"
      @itemSelected="itemSelected"
      :items="items"
      :styles="getListStyle()"
      direction="top"
    />

    <template v-if="hasDefaultSlot">
      <yo-button
        @click="buttonClick"
        :disabled="disabled"
        :class-list="btnClass"
      >
        <slot></slot>
        <span class="yo-simple-dropdown__arrow">
          <svg-arrow-down/>
        </span>
      </yo-button>
    </template>

    <template v-else>
      <yo-button
        @click="buttonClick"
        :disabled="disabled"
        :class-list="btnClass"
      >
        <span v-html="label"></span>
        <span class="yo-simple-dropdown__arrow">
          <svg-arrow-down/>
        </span>
      </yo-button>
    </template>

    <simple-drop-down-list
      v-if="direction === 'bottom' && listExpanded"
      @itemSelected="itemSelected"
      :items="items"
      :styles="getListStyle()"
      direction="bottom"
    />

  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";
import SimpleDropDownList from "@app/components/_ui/YoDropdown/Partials/SimpleDropdownList.vue";
import YoButton from "@app/components/_ui/YoButton.vue";

export default {
  name: "YoSimpleDropdown",
  components: {YoButton, SimpleDropDownList, SvgArrowDown},
  mixins: [propsMixin, slotMixin],
  props: {
    btnClass: {
      required: false,
      type: [String, Array, Object],
    },
    items: {
      required: true,
      type: [Array, Object]
    },
    direction: {
      required: false,
      default: 'bottom',
    }
  },
  data() {
    return {
      listExpanded: false,
    }
  },
  methods: {
    buttonClick() {
      this.$emit('click');
      this.toggleList(!this.listExpanded);
    },
    toggleList(expanded) {
      this.listExpanded = expanded;
      if (expanded) {
        this.$emit('dropdownExpanded');
      } else {
        this.$emit('dropdownCollapsed');
      }
    },
    getButtonWidth() {
      return this?.$el?.clientWidth;
    },
    getListStyle() {
      return `min-width: ${this.getButtonWidth()}px;`
    },
    itemSelected(item) {
      this.$emit('dropdownCollapsed');
      this.$emit('itemSelected', item);
      this.toggleList(false);
    },
  }
}
</script>
<style lang="scss" scoped>
@import '../styles/dropdown';
</style>

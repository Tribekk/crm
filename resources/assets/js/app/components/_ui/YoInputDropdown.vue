<template>
  <div
    v-click-outside="collapseList"
    class="yo-control yo-input-dropdown"
  >
    <label v-if="label" :for="fieldId" v-html="label"></label>

    <div class="yo-input-dropdown__input-wrapper">
      <yo-input
        v-bind="$attrs"
        v-model="modelValue"
        @input="onInput"
        @focus="onFocus"
        :id="fieldId"
        :class="{'_error' : this.hasErrors}"
        :name="name"
        :placeholder="placeholder"
        :disabled="disabled"
      />

      <span
        @click="toggleExpand"
        class="yo-input-dropdown__arrow">
        <svg-arrow-down/>
      </span>
    </div>

    <simple-drop-down-list
      v-if="expanded"
      @itemSelected="itemSelected"
      :items="items"
      :styles="getListStyle()"
      direction="bottom"
    />

  </div>
</template>

<script>

import _ from 'lodash';
import {props as propsMixin} from '@app/components/_ui/mixins/common'
import YoInput from "@app/components/_ui/YoInput.vue";
import vClickOutside from 'v-click-outside';
import SimpleDropDownList from "@app/components/_ui/YoDropdown/Partials/SimpleDropdownList.vue";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "YoInputDropDown",
  components: {SvgArrowDown, SimpleDropDownList, YoInput},
  mixins: [propsMixin],
  directives: {
    clickOutside: vClickOutside.directive,
  },
  props: {
    value: {
      required: true,
    },
    items: {
      required: false,
      default: () => {
        return [];
      }
    },
    placeholder: {
      required: false,
      default: () => {
        return 'Введите текст';
      }
    }
  },
  computed: {
    hasSuggestions() {
      return !_.isEmpty(this.list);
    }
  },
  data() {
    return {
      modelValue: null,
      expanded: false,
    }
  },
  created() {
    this.modelValue = this.value;
  },
  methods: {
    onInput() {
      this.$emit('input', this.modelValue);
    },
    onFocus() {
    },
    collapseList() {
      this.expanded = false;
    },
    expandList() {
      this.expanded = true;
    },
    toggleExpand() {
      this.expanded = !this.expanded;
    },
    getInputWidth() {
      return this?.$el?.clientWidth;
    },
    getListStyle() {
      return `min-width: ${this.getInputWidth()}px;`
    },
    itemSelected(value) {
      this.modelValue = value;
      this.$emit('input', value);
      this.collapseList();
    }
  }
}
</script>
<style lang="scss" scoped>
@import './styles/dropdown';

.yo-input-dropdown__input-wrapper {
  position: relative;

  .yo-input-dropdown__arrow {
    position: absolute;
    right: 10px;
    top: 50%;
    transform: translate(0, -50%);
    cursor: pointer;
  }

  .yo-input {
    input {
      padding-right: 40px;
    }
  }
}

</style>

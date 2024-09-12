<template>
  <div
    v-click-outside="collapseList"
    class="yo-control yo-input-dropdown"
  >
    <label v-if="label" :for="fieldId" v-html="label"></label>

    <div class="yo-input-dropdown__input-wrapper">
      <yo-input
        v-model="model"
        v-bind="$attrs"
        @input="onInput"
        :id="fieldId"
        :class="{'_error' : this.hasErrors}"
        :name="name"
        :placeholder="placeholder"
        :disabled="disabled"
      />

      <span
        v-if="hasArrow"
        @click="toggleExpand"
        class="yo-input-dropdown__arrow">
        <svg-arrow-down v-if="!expanded"/>
        <svg-arrow-up v-else/>
      </span>
    </div>

    <simple-drop-down-list
      v-if="expanded"
      @itemSelected="itemSelected"
      :items="filteredItems"
      :styles="getListStyle()"
      :label-key="labelKey"
      :value-key="valueKey"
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
import SvgArrowUp from "@app/components/svg/SvgArrowUp.vue";

export default {
  name: "YoInputDropDownV2",
  components: {SvgArrowUp, SvgArrowDown, SimpleDropDownList, YoInput},
  mixins: [propsMixin],
  directives: {
    clickOutside: vClickOutside.directive,
  },
  props: {
    value: {
      required: true,
      type: Object,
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
    },
    labelKey: {
      required: false,
      default: 'label',
    },
    valueKey: {
      required: false,
      default: 'value',
    },
    hasArrow: {
      required: false,
      default: true,
    },
    isFilterable: {
      required: false,
      default: true,
    },
    isExpandableOnInput: {
      required: false,
      default: true,
    },
    isExpandableOnEmptyResult: {
      required: false,
      default: true,
    },
    remoteSearch: {
      required: false,
      type: Function,
    }
  },
  computed: {
    model: {
      get() {
        return this.currentLabel
      },
      set(value) {
        _.set(this.value, this.labelKey, value)
      }
    },
    hasSuggestions() {
      return !_.isEmpty(this.items);
    },
    isEmptyResult() {
      return !this.hasSuggestions
    },
    filteredItems() {
      if (!this.isFilterable) {
        return this.items
      }
      return this.items
        .filter(item => new RegExp(this.model, 'ui').test(_.get(item, this.labelKey)))
    },
    isRemoteSearch() {
      return this.remoteSearch !== undefined
    },
    currentLabel() {
      return _.get(this.value, this.labelKey)
    },
    currentValue() {
      return _.get(this.value, this.valueKey)
    },
  },
  data() {
    return {
      expanded: false,
      debounceSearch: null,
    }
  },
  created() {
    if (this.isRemoteSearch) {
      this.debounceSearch = _.debounce(this.search, 500, {trailing: true})
    }
  },
  methods: {
    onInput(value) {

      if (this.isRemoteSearch) {
        this.debounceSearch()
      } else {
        this.handleExpanding()
      }

      _.set(this.value, this.labelKey, value)

      this.$emit('input', this.value);
    },
    handleExpanding() {
      this.expanded = this.isExpandableOnInput
        && ((this.isEmptyResult && this.isExpandableOnEmptyResult) || this.hasSuggestions)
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
      this.$emit('input', value);
      this.collapseList();
    },
    reset() {
      this.$emit('input', {});
    },
    search() {
      this.items.splice(0)
      return this.remoteSearch(this.model)
        .then(items => this.items.splice(0, this.items.length, ...items))
        .then(() => this.handleExpanding())
    },
  }
}
</script>
<style lang="scss" scoped>
::v-deep {
  @import './styles/dropdown';

  .yo-simple-dropdown__list-wrapper {
    position: relative;

    .yo-simple-dropdown__list {
      font-size: .875rem;

      .yo-simple-dropdown__item {
        padding: .5rem;
      }
    }
  }
}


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

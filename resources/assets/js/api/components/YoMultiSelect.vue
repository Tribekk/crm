<template>
  <div :class="wrapperClasses" class="yo-control yo-input">
    <label v-if="label" :for="fieldId" v-html="label"></label>
    <multi-select
      :id="fieldId"
      v-model="model"
      :label="optionKey"
      :placeholder="placeholder"
      :track-by="valueKey"
      autocomplete="off"
      deselectLabel=""
      onFocus={handleFocus}
      selectLabel=""
      selectedLabel=""
      v-bind="$attrs"
      v-on="$listeners"
    />
  </div>
</template>

<script>
import MultiSelect from "vue-multiselect";
import {props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoMultiSelect",
  components: {MultiSelect},
  mixins: [propsMixin],

  props: {
    value: {
      required: true,
    },
    placeholder: {
      required: false,
      default: 'Выберите значение'
    },
    label: {
      required: false
    },
    optionKey: {
      required: false,
      default: 'label',
    },
    valueKey: {
      required: false,
      default: 'value',
    },
  },

  computed: {

    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    },

    wrapperClasses() {
      return {
        '_error': this.hasErrors,
      }
    },

  },

  methods: {
    handleFocus(e) {
      e.target.setAttribute("autocomplete", "nope");
    }
  }
}
</script>

<style lang="scss" scoped>

::v-deep.yo-input._error {
  .multiselect {
    border: 1px solid rgba(221, 34, 34, 0.67);
    border-radius: 0.375rem;
  }
}

::v-deep.multiselect {
  .multiselect__tags {
    min-height: 45.6px;
    display: flex;
    align-items: center;
    background-size: 10px;

    .multiselect__placeholder {
      font-size: 0.875rem;
      margin-top: 7px;
    }

    .multiselect__single {
      margin-top: 7px;
      font-size: 0.875rem;
    }

    .multiselect__input {
      --yo-ring-color: none;
      margin: 0;
      padding: 0;
    }

    .multiselect__spinner {
      z-index: 1;
    }
  }

  .multiselect__tags-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 0.25rem;

    .multiselect__tag {
      height: 30px;
      margin-bottom: 0;
      line-height: inherit;

      .multiselect__tag-icon {
        &:after {
          line-height: 28px;
        }
      }
    }
  }
}
</style>

<template>
  <div class="yo-control yo-input">
    <label v-if="label" :for="fieldId" v-html="label"></label>
    <vue-multi-select
      :id="fieldId"
      v-model="model"
      :label="optionKey"
      :placeholder="placeholder"
      :track-by="valueKey"
      autocomplete="off"
      deselectLabel=""
      selectLabel=""
      selectedLabel=""
      v-bind="$attrs"
      v-on="$listeners"
    />
  </div>
</template>


<script>
import VueMultiSelect from "vue-multiselect";
import {props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "MultiSelect",
  components: {VueMultiSelect},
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
    customClass: {
      required: false,
      default: '',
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

<style scoped lang="scss">
::v-deep.yo-input {
  width: 100%;

  &._error .multiselect {
    border: 1px solid rgba(221, 34, 34, 0.67);
  }
}

::v-deep.multiselect {
  width: 100%;
  border-radius: 8px;

  .multiselect__tags {
    min-height: 38px;
    padding: 6px 10px;
    display: flex;
    align-items: center;
    border-radius: 8px;

    .multiselect__placeholder,
    .multiselect__single {
      font-size: 0.875rem;
    }

    .multiselect__input {
      padding: 0;
      margin: 0;
    }
  }

  .multiselect__option {
    font-size: 0.875rem;
    padding: 6px 10px;
  }

  .multiselect__tags-wrap {
    display: flex;
    flex-wrap: wrap;
    gap: 4px;

    .multiselect__tag {
      font-size: 0.75rem;
      padding: 4px 8px;
      border-radius: 6px;

      .multiselect__tag-icon:after {
        line-height: 1;
        border-radius: 4px;
      }
    }
  }

  .multiselect__content-wrapper {
    width: max-content;
    min-width: 100%;
  }
}
</style>


<template>
  <validation-provider
    @rules-changed="rulesChanged"
    v-slot="v"
    :name="name"
    :rules="finalRules"
    :class="customClass"
    ref="validationProvider"
    class="yo-field"
    tag="div"
  >
    <slot v-bind:hasErrors="!!v.errors[0]"></slot>
    <div class="error_text">{{ v.errors[0] }}</div>
  </validation-provider>
</template>

<script>
import {ValidationProvider} from "vee-validate";
import _ from "lodash";

export default {
  name: "YoValidation",
  components: {ValidationProvider},
  props: {
    rules: {
      type: Object,
      required: false,
      default: () => {
        return {};
      }
    },
    fluid: {
      required: false,
      default: true,
    },
    name: {
      required: false,
    }
  },
  computed: {
    customClass() {
      if (this.fluid) {
        return '_fluid';
      }
      return '';
    },

    hasRules() {
      return !_.isEmpty(this.rules);
    },

    /**
     * Правила валидации из props вместе с правилами валидации конкретного поля
     */
    finalRules() {
      return {...this.componentRules, ...this.rules};
    },
    
    errors() {
      return this.$refs?.validationProvider?.errors || []; 
    },

  },
  data() {
    return {
      componentRules: {},
    }
  },
  methods: {

    /**
     * Изменение правил валидации в дочернем компоненте, для актуализации текущего набора правил
     *
     * @param rules
     */
    rulesChanged(rules) {
      this.componentRules = rules;
    },

    validate() {
      this.$refs.validationProvider.validate();
    },

    /**
     * @param {array} errors
     */
    setErrors(errors) {
      // TODO: пока такой хак. тк пока не понял почему ошибки сбрасываются, после появления компонента
      setTimeout(() => {
        if (this.$refs.validationProvider) {
          this.$refs.validationProvider.setErrors(errors);
        }
      }, 200);
    }

  }
}
</script>
<style lang="scss" scoped>
input._error {
  // TODO: вынести в css переменные var 
  border: 1px solid rgba(221, 34, 34, 0.67);
  background-color: rgba(221, 34, 34, 0.06);
}
</style>

<template>
  <yo-input
    v-model="bik"
    v-on="$listeners"
    v-bind="$attrs"
    v-mask="['#########']"
    :value="value"
    :loading="isLoading"
  />
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';
import _ from "lodash";
import {mask} from 'vue-the-mask';

export default {
  name: "YoBankBik",
  mixins: [RulesMixin],
  components: {YoInput},
  directives: {mask},
  props: {
    value: {
      required: true,
    },
  },
  computed: {
    bik: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    }
  },
  data() {
    return {
      debounce: null,
      bank: {},
      isLoading: false,
    }
  },
  created() {
    this.debounce = _.debounce(this.loadBankByBik, 500, {trailing: true});
  },
  methods: {

    input() {
      if (!this.bik) {
        return this.resetBankInfo();
      }
    },

    resetBankInfo() {
      this.bank = {};
      this.$emit('update:bank', this.bank);
    },

    loadBankByBik() {
      this.isLoading = true;
      this.$server.get('/bik/load?bik=' + this.bik)
        .then(response => {
          this.bank = response.data.data;
          this.$emit('update:bank', this.bank);
        })
        .catch(() => {
          this.resetBankInfo();
          this.applyBikError();
        })
        .finally(() => this.isLoading = false);
    },

    applyBikError() {
      if (this.$parent.$options.name !== 'ValidationProvider') {
        return;
      }
      if (this.$parent.setErrors === undefined) {
        return;
      }
      this.$parent.setErrors(['Указанный БИК недействителен']);
    },
  },
  watch: {
    'value'(value) {
      if (!value) {
        return this.resetBankInfo();
      }
      this.debounce();
    }
  }
}
</script>

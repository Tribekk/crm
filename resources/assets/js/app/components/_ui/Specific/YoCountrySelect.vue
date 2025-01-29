<template>
  <yo-select
    :list="list"
    :value="value"
    v-bind="$attrs"
    @blur="$emit('blur')"
    @focus="$emit('focus')"
    @input="input"
  />
</template>

<script>

import YoSelect from "@app/components/_ui/YoSelect.vue";
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';
import _ from 'lodash';
import CountriesEnum from "@/js/api/Enums/ContriesEnum";

export default {
  name: "YoCountrySelect",
  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },
  },
  computed: {
    list() {
      return [{label: CountriesEnum.COUNTRY_RU.getTitle(), value: CountriesEnum.COUNTRY_RU.getId()}].concat(
        _.map(CountriesEnum.list(), item => ({
          label: item.title,
          value: item.id
        })).filter(item => item.value !== CountriesEnum.COUNTRY_RU.getId())
      )
    },
  },
  methods: {
    input(value) {
      this.$emit('input', value);
      this.$emit('change', value);
    }
  }
}
</script>

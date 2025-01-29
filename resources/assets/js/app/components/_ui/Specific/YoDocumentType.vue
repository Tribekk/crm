<template>
  <yo-select
    v-model="model"
    :list="list"
    v-bind="$attrs"
    @blur="$emit('blur')"
    @focus="$emit('focus')"
  />
</template>

<script>

import YoSelect from "@app/components/_ui/YoSelect.vue";
import {DocumentTypeEnum} from "@/js/api/Enums/EnumList";
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';
import _ from 'lodash';

export default {
  name: "YoDocumentType",
  components: {YoSelect},
  mixins: [RulesMixin],
  props: {
    value: {
      required: true,
    },

    /**
     * Ids from enum to exclude from list
     */
    exclude: {
      required: false,
      type: Array,
      default: () => {
        return [];
      }
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
        this.$emit('change', value);
      }
    },
    list() {
      return _.map(DocumentTypeEnum.list(), item => ({
        label: item.title,
        value: item.id
      })).filter(item => !this.exclude.includes(item.value));
    }
  },
}
</script>

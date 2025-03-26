<template>
  <span>
    <inn-input v-model="inn" @input="onInput" :disabled="disabled" />
  </span>
</template>

<script>
import _ from "lodash";
import {isIp, isUl} from "@app/util/helper";

export default {
  name: "InnSearch",
  props: {
    value: {
      type: String|null,
      required: true,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
  },
  mounted() {
    this.inn = this.value;
  },
  data() {
    return {
      inn: null,
      debounce: _.debounce(this.search, 500, {trailing: true}),
    }
  },
  methods: {
    onInput() {
      this.debounce();
    },
    search() {
      if (!this.inn || (!isIp(this.inn) && !isUl(this.inn))) {
        return;
      }
      this.$loader.show()
      this.$server.get('/company/search/' + this.inn).then(response => {
        this.$emit('update', response.data.data);
      }).finally(() => this.$loader.hide());
    },
  },
  watch: {
    value() {
      this.inn = this.value;
    },
  }
}
</script>


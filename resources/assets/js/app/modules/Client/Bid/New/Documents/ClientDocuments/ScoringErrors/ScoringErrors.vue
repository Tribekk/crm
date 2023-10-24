<template>
  <div class="alert alert-danger">
    <template v-for="error in errors">
      <p :key="`${error.bankSlug}.${error.messages.join(';')}`">
        <b>{{ getBankName(error.bankSlug) }}:</b> {{ error.messages.join('; ') }}
      </p>
    </template>
  </div>
</template>

<script>
import {getBankName} from "@/js/api/Enums/BankSlugEnum";

export default {
  name: "ScoringErrors",

  props: {
    errors: {
      required: true,
      type: Array,
    }
  },

  methods: {
    getBankName,
  },

}
</script>

<style scoped>

</style>

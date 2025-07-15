<template>
  <div class="alert alert-secondary">
    <div class="text-sm">
      {{ value.shortName }}
    </div>
    <div class="text-sm">
      ИНН {{ value.inn }}
      <span v-if="value.kpp">КПП {{ value.kpp }}</span>
      ОГРН {{ value.ogrn }}
    </div>
    <div v-if="value.address" class="text-sm">
      {{ value.address }}
    </div>
  </div>
</template>

<script>

export default {
  name: "CompanyAlert",
  props: {
    value: {
      type: Object|null,
      required: true,
    },
  },
}
</script>


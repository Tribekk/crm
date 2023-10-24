<template>
  <label class="btn ">
    <input
      @change="e => $emit('change', e)"
      :accept="accept"
      type="file"
      class="d-none"
    />
    {{ text }}
  </label>
</template>

<script>
export default {
  name: "UploadButton",

  props: {
    text: {
      default: "Загрузить"
    },
    accept: {
      default: "*"
    }
  }
};
</script>

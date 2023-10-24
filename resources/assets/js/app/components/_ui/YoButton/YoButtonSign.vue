<template>
  
  <span v-tooltip="getTooltip">
    <button
      class="btn  btn-primary _sm"
      :disabled="isMobile"
    >
      Подписать и направить в банк
    </button>
  </span>
</template>

<script>
import { isMobile } from 'mobile-device-detect';

export default {
  name: "YoButtonSign",
  computed: {
    isMobile,
    getTooltip() {
      return {
        content: !this.isMobile ? 'Подписать документы' : 'На мобильном устройстве подписание недоступно'
      };
    },
  }
}
</script>

<style scoped>

</style>

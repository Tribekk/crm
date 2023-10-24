<template>
  <div></div>
</template>

<script>

export default {
  name: "BitrixWidget",
  mounted() {
    if (window.location.hostname !== 'lk.yofin.ru') {
      return
    }
    if (!this.$store.getters['user/isAdmin'] && process.env.NODE_ENV === 'production') {
      window.bitrix_widget(window, document, 'https://cdn-ru.bitrix24.ru/b24549292/crm/site_button/loader_3_dbb7ju.js')
    }
  },
  destroyed() {
    if (window.BX) {
      window.BX.SiteButton.hide()
    }
  }
}
</script>

<style scoped lang="scss">

</style>

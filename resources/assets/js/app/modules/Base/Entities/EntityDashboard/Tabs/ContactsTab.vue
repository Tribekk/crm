<template>
  <div class="flex flex-wrap">
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title">
            Контактная информация
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'ContactsTab',
  props: {
    entity: {
      type: Object,
      required: true,
    },
  },
};
</script>

<style scoped>

</style>

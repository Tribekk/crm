<template>
  <div class="box p-5 mt-5">
    <admin-info v-if="user" :user="user"/>
  </div>
</template>

<script>
import AdminInfo from "./_components/AdminInfo.vue";

export default {
  name: "Permission",
  components: {AdminInfo},
  props: ['user'],
  data() {
    return {};
  },
}
</script>

<style scoped>

</style>

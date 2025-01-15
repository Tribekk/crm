<template>
  <div class="box p-5 mt-5">
    <admin-info v-if="user" :user="user"/>
  </div>
</template>

<script>
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import AdminInfo from "./_components/AdminInfo.vue";

export default {
  name: "Permission",
  components: {AdminInfo},
  props: ['user'],
  data() {
    return {};
  },
  computed: {
    userTypeEnum() {
      return UserTypeEnum;
    },
  }
}
</script>

<style scoped>

</style>

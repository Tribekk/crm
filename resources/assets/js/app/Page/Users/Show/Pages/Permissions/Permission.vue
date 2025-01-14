<template>
  <div class="box p-5 mt-5">
    <div
      v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key &&
          ($store.getters['user/hasPermission']('users.permission-read') ||
          $store.getters['user/hasPermission']('users.role-read'))"
    >
      <admin-info v-if="user" :user="user"/>
    </div>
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

<template>
  <div>
    <div class="box p-5 mt-5">
      <basic-info v-if="user" :user="user" @update="onUpdate"/>
      <additional-info v-if="user.admin" :admin="user.admin"/>
    </div>
    <div v-if="user && isEmployee && hasAdminRole" class="box p-5 mt-5">
      <department-info :user="user" @update="onUpdate"/>
    </div>
    <div v-if="user && isEmployee && hasAdminRole" class="box p-5 mt-5">
      <integration-setting :user="user" />
    </div>
  </div>
</template>

<script>
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import BasicInfo from "./_components/BasicInfo.vue";
import AdditionalInfo from "./_components/AdditionalInfo.vue";
import {mapGetters} from "vuex";
import DepartmentInfo from "@app/Page/Users/Show/Pages/Profile/_components/DepartmentInfo.vue";
import IntegrationSetting from "@app/Page/Users/Show/Pages/Profile/_components/IntegrationSetting.vue";

export default {
  name: "Profile",
  components: {DepartmentInfo, IntegrationSetting, AdditionalInfo, BasicInfo},
  props:['user'],
  data() {
    return {
      token: null
    };
  },
  computed: {
    ...mapGetters({
      hasRole: 'user/hasRole',
    }),
    userTypeEnum() {
      return UserTypeEnum;
    },
    hasAdminRole() {
      return this.hasRole('admin') || this.hasRole('super-admin')
    },
    isEmployee() {
      return this.user.type === UserTypeEnum.TYPE_EMPLOYEE.key;
    },
  },
  methods: {
    onUpdate(user) {
      this.$emit('update', user);
    },
  },
}
</script>

<style scoped>

</style>

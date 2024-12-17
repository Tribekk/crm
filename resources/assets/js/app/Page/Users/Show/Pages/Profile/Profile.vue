<template>
  <div>
    <div class="box p-5 mt-5">
      <basic-info v-if="user" v-model="user" @update="onUpdate"/>
      <additional-info v-if="user.admin" :admin="user.admin"/>
    </div>
    <div v-if="user && isEmployee && hasAdminRole" class="box p-5 mt-5">
      <department-info v-model="user" @update="onUpdate"/>
    </div>
    <div v-if="user && isEmployee && hasAdminRole" class="box p-5 mt-5">
      <integration-setting :user="user"/>
    </div>
    <div v-if="isEditable" class="flex gap-2 mt-4 justify-end">
      <button @click="save" class="btn btn-primary">Сохранить</button>
      <button @click="reset" class="btn">Отмена</button>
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
import ApiUserService from "@/js/api/UserService";

export default {
  name: "Profile",
  components: {DepartmentInfo, IntegrationSetting, AdditionalInfo, BasicInfo},
  props: ['user'],
  data() {
    return {
      token: null,
      originUser: {},
    };
  },
  created() {
    this.originUser = { ...this.user };
  },
  computed: {
    ...mapGetters({
      hasRole: 'user/hasRole',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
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
    async save() {
      this.$loader.show();
      try {
        const result = await ApiUserService.update(this.user.id, this.user);
        if (result) {
          this.$toast.success('Изменения сохранены');
        }
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    reset() {
      this.user = { ...this.originUser };
    },
  },
}
</script>

<style scoped>

</style>

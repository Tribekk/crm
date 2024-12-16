<template>
  <div class="row">
    <div class="col-12">
      <div class="row">
        <yo-select
          v-model="user.type"
          :list="userTypeList"
          label="Тип пользователя"
          option-key="title"
          value-key="key"
        />
      </div>
    </div>
    <div v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key" class="col-12 mt-2">
      <label>Роли пользователя</label>
      <div class="row">
        <div v-for="role in roles" :key="'role'+role.id" class="col-12 col-md-6 mt-2">
          <input
            v-model="user.roles"
            :id="'role-' + role.name"
            :value="role.name"
            type="checkbox"
            class="switch"
          >
          <label :for="'role-' + role.name">{{ role.title }}</label>
        </div>
      </div>
    </div>
  </div>

</template>

<script>
import ApiPermissionService from "@/js/api/PermissionService";
import UserTypeEnum from '@/js/api/Enums/UserTypeEnum';
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: 'AdminInfo',
  components: {YoSelect},
  props: {
    user: {
      required: true
    },
  },
  data() {
    return {
      roles: [],
      permissions: [],
      userTypeList: Object.values(UserTypeEnum),
      userTypeEnum: UserTypeEnum,
    }
  },
  created() {
    this.loadRoleList();
    this.loadPermissionList();
  },
  methods: {
    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.name === role).title || 'Не определена';
    },
    getPermissionTitle(permission) {
      return Object.values(this.permissions).find(item => item.name === permission).title || 'Не определена';
    },
    async loadRoleList() {
      const data = await ApiPermissionService.getRoleList();
      if (data) {
        this.roles = data
      }
    },
    async loadPermissionList() {
      const data = await ApiPermissionService.getPermissionList();
      if (data) {
        this.permissions = data
      }
    },
  },
};
</script>


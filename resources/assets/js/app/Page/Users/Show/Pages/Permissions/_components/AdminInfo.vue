<template>
  <div class="row">
    <div v-if="roles && $store.getters['user/hasPermission']('users.role-read')" class="col-12">
      <h5>Роли пользователя</h5>
      <div
        v-if="$store.getters['user/hasRole'](['super-admin']) ||
          ($store.getters['user/hasPermission']('users.role-update') && user.id !== $store.getters['user/id'])
        "
        class="row"
      >
        <div v-for="role in roles" :key="'role'+role.id" class="col-12 col-md-6 mt-2">
          <input
            v-model="userAccess.roles"
            :id="'role-' + role.name"
            :value="role.name"
            type="checkbox"
            class="switch"
          >
          <label :for="'role-' + role.name">{{ role.title }}</label>
        </div>
      </div>
      <div v-else-if="$store.getters['user/hasPermission']('users.role-read')">
        <div v-if="userAccess.roles.length > 0" class="tag-list">
          <div v-for="role in userAccess.roles" :key="'user-'+role" class="tag-item">
            {{ getRoleTitle(role) }}
          </div>
        </div>
      </div>
    </div>

    <div class="col-12 mt-5">
      <permissions
        v-model="userAccess.permissions"
      />
    </div>

    <div
      v-if="$store.getters['user/hasPermission']('users.permission-update') || $store.getters['user/hasPermission']('users.role-update')"
      class="row mt-4">
      <div class="col-12">
        <button @click="updatePermissionUser" class="btn btn-primary">Сохранить</button>
        <button class="btn">Отмена</button>
      </div>
    </div>

  </div>

</template>

<script>
import ApiPermissionService from "@/js/api/PermissionService";
import Permissions from "@app/components/Business/Access/Permissions.vue";
import ApiUserService from "@/js/api/UserService";

export default {
  name: 'AdminInfo',
  components: {Permissions},
  props: {
    user: {
      required: true
    },
  },
  data() {
    return {
      userAccess: {
        roles: [],
        permissions: [],
      },
      roles: [],
      permissions: [],
    }
  },
  created() {
    this.loadRoleList();
    this.loadPermissionList();
    this.loadUserAccess();
  },
  methods: {
    isEditable(){
      return this.$store.getters['user/hasPermission'](['users.update'])
    },

    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.name === role).title || 'Не определена';
    },
    getPermissionTitle(permission) {
      const p = Object.values(this.permissions).find(item => item.name === permission)
      return p ? p.title : permission;
    },
    async loadUserAccess() {
      const data = await ApiUserService.getUserAccess(this.user.id);
      if (data) {
        this.userAccess = data
      }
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
    async updatePermissionUser() {
      console.log(this.userAccess);
      const data = await ApiUserService.updatePermissionUser(this.user.id, this.userAccess);
      if (data) {
        this.userAccess = data
        this.$toast.success('Настройки сохранены');
      }
    }
  },
};
</script>

<style scoped>

</style>

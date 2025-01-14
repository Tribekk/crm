<template>
  <div class="row">
    <div v-if="roles && $store.getters['user/hasPermission']('users.role-read')" class="col-12">
      <h5>Роли пользователя</h5>
      <div
        v-if="$store.getters['user/hasRole'](['Администратор +']) ||
          ($store.getters['user/hasPermission']('users.role-update')
          && user.id !== $store.getters['user/id'])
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
          <label :for="'role-' + role.name">{{ role.name }}</label>
        </div>
      </div>
    </div>

    <div
      v-if="$store.getters['user/hasPermission']('users.permission-update') || $store.getters['user/hasPermission']('users.role-update')"
      class="row mt-4">
      <div class="col-12">
        <button @click="updatePermissionUser" class="btn btn-primary mr-2">Сохранить</button>
        <button class="btn">Отмена</button>
      </div>
    </div>

  </div>

</template>

<script>
import ApiPermissionService from "@/js/api/PermissionService";
import ApiUserService from "@/js/api/UserService";

export default {
  name: 'AdminInfo',
  props: {
    user: {
      required: true
    },
  },
  data() {
    return {
      userAccess: {
        roles: [],
      },
      roles: [],
    }
  },
  created() {
    this.loadRoleList();
    this.loadUserAccess();
  },
  methods: {
    isEditable(){
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
    getRoleTitle(role) {
      return Object.values(this.roles).find(item => item.name === role).title || 'Не определена';
    },
    async loadUserAccess() {
      const data = await ApiUserService.getUserAccess(this.user.id);
      if (data) {
        this.userAccess = data
      }
    },
    async loadRoleList() {
      const data = await ApiPermissionService.getRoleList();
      this.roles = data.items ?? [];
    },
    async updatePermissionUser() {
      const data = await ApiUserService.updatePermissionUser(this.user.id, this.userAccess);
      if (data) {
        this.$toast.success('Настройки сохранены');
      }
    }
  },
};
</script>

<style scoped>

</style>

<template>
  <div class="row">
    <div v-if="roles" class="col-12">
      <h5>Роли пользователя</h5>
      <div
        v-if="$store.getters['user/hasPermission']('user.write')"
        class="row"
      >
        <div v-for="role in roles" :key="'role'+role.id" class="col-12 col-md-6 mt-2">
          <input
            :id="'role-' + role.id"
            v-model="userAccess.roles"
            :value="role.id"
            class="switch"
            type="checkbox"
            :disabled="!isEditable"
          >
          <label :for="'role-' + role.id">{{ role.name }}</label>
        </div>
      </div>
    </div>

    <div
      v-if="isEditable"
      class="row mt-4">
      <div class="col-12">
        <button class="btn btn-primary mr-2" @click="updatePermissionUser">Сохранить</button>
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
    isEditable() {
      return this.$store.getters['user/hasPermission'](['user.write'])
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

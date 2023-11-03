<template>
  <div class="row w-100">
    <div v-if="permissions && $store.getters['user/hasPermission']('users.permission-read')" class="col-12 mt-3">
      <div
        v-if="$store.getters['user/hasRole'](['super-admin']) ||
          ($store.getters['user/hasPermission']('users.permission-update') && user.id !== $store.getters['user/id'])
        "
        class="row"
      >
        <div v-for="permission in permissions" :key="'permission'+permission.id" class="col-12 col-md-6 mt-2">
          <input
            v-model="userAccess.permissions"
            :id="'permission-'+permission.name"
            :value="permission.name"
            type="checkbox"
            class="switch"
          >
          <label :for="'permission-'+permission.name">{{ permission.title }}</label>
        </div>
      </div>
      <div v-else-if="$store.getters['user/hasPermission']('users.permission-read')">
        <div v-if="userAccess.permissions.length > 0" class="tag-list">
          <template v-for="permission in permissions">
            <div v-if="userAccess.permissions.indexOf(permission.name) !== -1" :key="'user-'+permission.name" class="tag-item">
              {{ permission.title }}
            </div>
          </template>
        </div>
      </div>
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
import mixin from "@/modules/Admin/Users/Show/mixin";
import ApiPermissionService from "@/api/PermissionService";

export default {
  name: 'Feature',
  props: {
    agent: {
      required: true,
      type: Object,
    },
  },
  mixins: [mixin],
  computed: {
    user() {
      return this.agent.user;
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
    this.loadFeatureList();
    this.loadUserAccess();
  },
  methods: {
    getPermissionTitle(permission) {
      const p = Object.values(this.permissions).find(item => item.name === permission)
      return p ? p.title : permission;
    },
    async loadUserAccess() {
      const data = await ApiPermissionService.getUserAccess(this.user.id);
      if (data) {
        this.userAccess = data
      }
    },
    async loadFeatureList() {
      const data = await ApiPermissionService.getFeatureList();
      if (data) {
        this.permissions = data
      }
    },
    async updatePermissionUser() {
      const data = await ApiPermissionService.updatePermissionUser(this.user.id, this.userAccess);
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

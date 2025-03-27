<template>
  <div class="content">
    <div class="page-head-card">
      <return-route route="roles" title="Список ролей"/>
      <h1 v-if="isCreatorRole" class="dashboard-title">
        Создание роли
      </h1>
      <h1 v-else class="dashboard-title">
        Редактирование роли <span v-if="!!role.name">"{{ role.name }}"</span>
      </h1>
    </div>
    <div class="box p-5 mt-5">
      <div class="w-100">
        <div class="row">
          <div class="col-12 mt-2">
            <div class="form-group">
              <label for="lastName">Наименование</label>
              <input v-model="role.name" autocomplete="off" class="form-control" type="text">
            </div>
          </div>
          <div class="col-12 mt-2">
            <div class="form-group">
              <label for="lastName">Привилегии</label>
            </div>
          </div>
          <div class="col-12 mt-2">
            <button
              v-for="(items, section) in permissionSections"
              :class="{'btn-outline-secondary': section !== currentSection, 'btn-primary': section === currentSection}"
              class="btn mr-1 mb-1"
              @click="setSection(section)"
            >
              {{ section }}
            </button>
          </div>
          <div class="col-12 mt-2">
            <div class="row">
              <div v-for="permission in permissions" :key="permission.id" class="col-12 col-md-6 mt-2">
                <input
                  :id="`permission-${permission.id}`"
                  v-model="role.permissions"
                  :value="permission.id"
                  class="switch"
                  type="checkbox"
                >
                <label :for="`permission-${permission.id}`">{{ permission.title }}</label>
              </div>
            </div>
          </div>
          <div class="col-12 mt-4 text-right">
            <button class="btn btn-primary mr-2" @click="save">Сохранить</button>
            <button class="btn" @click="reset">Отмена</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import ReturnRoute from "@app/components/ReturnRoute.vue";
import ApiPermissionService from "@/js/api/PermissionService";
import {storage} from "@/js/api/utils/storage";

export default {
  name: 'SingleRole',
  components: {ReturnRoute},
  data() {
    return {
      role: {
        name: null,
        permissions: []
      },
      permissionSections: [],
      currentSection: null,
    }
  },
  mounted() {
    this.get();
    this.loadPermissions();
  },
  computed: {
    isCreatorRole() {
      return !this.$route.params.id;
    },
    roleId() {
      return this.$route.params.id;
    },
    permissions() {
      return this.permissionSections[this.currentSection] ?? [];
    }
  },
  methods: {
    async get() {
      if (this.isCreatorRole) return
      this.role = await ApiPermissionService.getRole(this.roleId)
    },
    async loadPermissions() {
      this.permissionSections = await ApiPermissionService.getPermissionList()
      this.currentSection = storage('singleRole.currentSection', null);
      if (!this.currentSection || !Object.keys(this.permissionSections).includes(this.currentSection)) {
        this.currentSection = Object.keys(this.permissionSections)[0] ?? null;
      }
    },
    setSection(section) {
      this.currentSection = section;
      localStorage.setItem('singleRole.currentSection', this.currentSection);
    },
    async save() {
      if (this.isCreatorRole) {
        const response = await ApiPermissionService.createRole(this.role)
        if (response && response.id) {
          this.$toast.success('Роль создана');
          this.$router.push({
            name: 'single-role',
            params: {id: response.id},
          });
        } else {
          this.$toast.error('При создании роли произошла ошибка');
        }
        return
      }
      await ApiPermissionService.updateRole(this.roleId, this.role);
      this.$toast.success('Сохранено');
      this.get();
    },
    reset() {
      this.get();
    },
  },
};
</script>


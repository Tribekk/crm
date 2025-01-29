<template>
  <div class="list-filter">
    <div class="row form-group items-center my-4">
      <div class="col-4">
        <div class="flex justify-space-between items-center">
          <input
            v-model="filter.search"
            autocomplete="off"
            class="form-control w-full box mr-2"
            placeholder="Быстрый поиск по ФИО сотрудника и email"
            type="text"
          >
        </div>
      </div>
      <div class="col-8">
        <div class="flex items-center justify-end flex-wrap gap-3">
          <v-dropdown>
            <div :class="{'_active-filter':filter.roles.length > 0}" class="filter-button filter-tag">
              Роль <i class="pi pi-angle-down ml-2"/>
            </div>
            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div class="property-list">
                    <div class="form-group">
                      <div>
                        <input id="roleAll" :checked="selectedAllRoles" type="checkbox" @change="selectAllRole">
                        <label for="roleAll">Выбрать все</label>
                      </div>
                    </div>
                    <div v-for="role in roles" :key="'role'+role.id" class="form-group mt-2">
                      <input :id="'role'+role.id" v-model="filter.roles" :value="role.id" type="checkbox">
                      <label :for="'role'+role.id">{{ role.name }}</label>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </v-dropdown>
          <v-dropdown>
            <div :class="{'_active-filter':filter.departments.length > 0}" class="filter-button filter-tag">
              Подразделение <i class="pi pi-angle-down ml-2"/>
            </div>
            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div class="property-list">
                    <div class="form-group">
                      <div>
                        <input id="roleAll" :checked="selectedAllDepartments" type="checkbox"
                               @change="selectAllDepartments">
                        <label for="roleAll">Выбрать все</label>
                      </div>
                    </div>
                    <div v-for="department in departments" :key="department.id" class="form-group mt-2">
                      <input :id="`department-${department.id}`" v-model="filter.departments" :value="department.id"
                             type="checkbox">
                      <label :for="`department-${department.id}`">{{ department.title }}</label>
                    </div>
                  </div>
                </div>
              </div>

            </template>
          </v-dropdown>
          <v-dropdown>
            <div :class="{'_active-filter':filter.types.length > 0}" class="filter-button filter-tag">
              Тип
              <i class="pi pi-angle-down ml-2"/>
            </div>

            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div class="property-list">
                    <div class="form-group">
                      <div>
                        <input id="typesAll" :checked="selectedAllTypes" type="checkbox" @change="selectAllType">
                        <label for="typesAll">Выбрать все</label>
                      </div>
                    </div>
                    <div v-for="type in typeList" :key="'type'+type.key" class="form-group mt-2">
                      <input :id="'type'+type.key" v-model="filter.types" :value="type.key" type="checkbox">
                      <label :for="'type'+type.key">{{ type.title }}</label>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </v-dropdown>
          <div class="cbox-tag">
            <input id="checkboxOne" v-model="filter.hideBlock" type="checkbox">
            <label for="checkboxOne">Скрыть заблокированных</label>
          </div>
          <div v-if="issetFilter" class="btn btn-secondary" @click="filterClear">
            Очистить фильтр
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";

export default {
  name: "UserFilterBlock",
  props: {
    filter: {
      required: true,
      type: Object,
    },
    roles: {
      type: Array,
      default: () => []
    },
    departments: {
      type: Array,
      default: () => []
    },
  },
  data() {
    return {}
  },
  computed: {
    issetFilter() {
      return this.filter.search
        || this.filter.roles.length > 0
        || this.filter.types.length > 0
        || this.filter.departments.length > 0
        || this.filter.hideBlock;
    },
    typeList() {
      return Object.values(UserTypeEnum)
    },
    selectedAllTypes() {
      return this.filter.types.length === this.typeList.length
    },
    selectedAllRoles() {
      return this.filter.roles.length === this.roles.length
    },
    selectedAllDepartments() {
      return this.filter.departments.length === this.departments.length
    },
  },
  methods: {
    filterClear() {
      this.filter.search = null;
      this.filter.types = [];
      this.filter.roles = [];
      this.filter.departments = [];
      this.filter.hideBlock = false;
    },
    selectAllType() {
      let isSelectedAll = this.filter.types.length === this.typeList.length;
      if (!isSelectedAll) {
        this.filter.types = this.typeList.map(item => item.key);
        return
      }
      this.filter.types = [];
    },
    selectAllRole() {
      let isSelectedAll = this.filter.roles.length === this.roles.length;
      if (!isSelectedAll) {
        this.filter.roles = this.roles.map(item => item.id);
        return
      }
      this.filter.roles = [];
    },
    selectAllDepartments() {
      let isSelectedAll = this.filter.departments.length === this.departments.length;
      if (!isSelectedAll) {
        this.filter.departments = this.departments.map(item => item.id);
        return
      }
      this.filter.departments = [];
    },
  }
}
</script>

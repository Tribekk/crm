<template>
  <div class="list-filter">

    <div class="flex flex-wrap gap-3">

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.fio || filter.email}">
          Пользователь
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.fio"
                  class="_md_small form-control"
                  type="text"
                  autocomplete="off"
                  placeholder="ФИО"
                >
              </div>
              <div class="form-group mt-2">
                <input
                  v-model="filter.email"
                  class="form-control _md_small"
                  type="text"
                  autocomplete="off"
                  placeholder="Email"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown v-if="$store.getters['user/hasPermission']('users.role-read')">
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.roles.length > 0}">
          Роль
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllRoles" @change="selectAllRole" type="checkbox" id="roleAll">
                    <label for="roleAll">Выбрать все</label>
                  </div>
                </div>
                <div v-for="role in roles" :key="'role'+role.id" class="form-group mt-2">
                  <input v-model="filter.roles" :id="'role'+role.id" type="checkbox" :value="role.id">
                  <label :for="'role'+role.id">{{ role.title }}</label>
                </div>
              </div>
            </div>
          </div>

        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.types.length > 0}">
          Тип
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllTypes" @change="selectAllType" type="checkbox" id="typesAll">
                    <label for="typesAll">Выбрать все</label>
                  </div>
                </div>
                <div v-for="type in typeList" :key="'type'+type.key" class="form-group mt-2">
                  <input v-model="filter.types" :id="'type'+type.key" type="checkbox" :value="type.key">
                  <label :for="'type'+type.key">{{ type.title }}</label>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <div class="cbox-tag">
        <input v-model="filter.hideBlock" type="checkbox" id="checkboxOne">
        <label for="checkboxOne">Скрыть заблокированных</label>
      </div>
    </div>
    <div class="flex flex-wrap gap-3 mt-3">
      <div v-if="issetFilter" @click="resetFilter" class="filter-button filter-button-reset">
        Сбросить
      </div>
    </div>
  </div>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";

export default {
  name: "UserFilterBlock",
  components: {SvgArrowDown,},
  props: {
    filter: {
      required: true,
      type: Object,
    },
    roles: {
      type: Array
    }
  },
  data() {
    return {}
  },
  computed: {
    issetFilter() {
      return this.filter.fio ||
        this.filter.email ||
        this.filter.types.length > 0 ||
        this.filter.hideBlock
        ;
    },

    /** Список типов */
    typeList() {
      return Object.values(UserTypeEnum)
    },

    selectedAllTypes() {
      return this.filter.types.length === this.typeList.length
    },

    selectedAllRoles() {
      return this.filter.roles.length === this.roles.length
    },
  },
  methods: {
    resetFilter() {
      this.filter.fio = null;
      this.filter.email = null;
      this.filter.types = [];
      this.filter.roles = [];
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
  }
}
</script>

<style lang="scss" scoped>

</style>

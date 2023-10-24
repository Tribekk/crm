<template>
  <div class="list-filter">

    <div class="flex flex-wrap gap-3">

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.inn || filter.name}">
          Победитель
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.inn"
                  class="_md_small form-control"
                  type="text"
                  autocomplete="off"
                  placeholder="ИНН"
                >
              </div>
              <div class="form-group mt-2">
                <input
                  v-model="filter.name"
                  class="form-control _md_small"
                  type="text"
                  autocomplete="off"
                  placeholder="Наименование"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown v-if="$store.getters['user/hasPermission']('users.role-read')">
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.biddingLaws.length > 0}">
          ФЗ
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
          ОКПД2
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group mt-2">
                <input
                  v-model="filter.okpd2"
                  class="form-control _md_small"
                  type="text"
                  autocomplete="off"
                  placeholder="Наименование"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>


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

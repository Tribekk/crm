<template>
  <div class="flex items-center">
    <v-dropdown ref="userSelect">
      <button
        :disabled="disabled"
        class="btn btn-sm "
      >
        <span v-if="!selected">Выбрать</span>
        <span v-else>{{ fio }}</span>
      </button>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content p-0">
            <div class="p-2">
              <input v-model="optionsQuery" class="form-control form-control-sm" placeholder="поиск" type="text">
            </div>
            <div class="property-list text-sm">
              <div v-for="(department, i) in filterOptions" :key="i">
                <div class="dropdown-group font-bold">
                  <div class="px-1">{{ department.department }}</div>
                </div>
                <div v-for="(user, j) in department.users" :key="j" @click="select(user.id)">
                  <div :class="{selected:isSelected(user.id)}" class="dropdown-item">
                    <div class="px-3">{{ user.fio }}</div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>

<script>

import {mapGetters} from "vuex";

export default {
  name: "UserSelect",
  props: {
    value: {
      required: true
    },
    disabled: {
      required: false,
      default: false,
    },
  },
  computed: {
    ...mapGetters({
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    filterOptions() {
      return this.userGroupByDepartment.map((department) => {
        return {
          ...department,
          users: department.users.filter(user => user.fio.toLowerCase().includes(this.optionsQuery.toLowerCase()))
        };
      }).filter((department) => {
        return department.users.length !== 0;
      });
    },
    fio() {
      const users = this.userGroupByDepartment.reduce((b, a) => b.concat(a.users), [])
      const user = users.find(u => u.id === this.selected)
      return user ? (user.fio ?? '-') : '-'
    },
  },
  data() {
    return {
      optionsQuery: '',
      selected: null,
    }
  },
  async created() {
    this.init();
  },
  methods: {
    select(userId) {
      this.selected = userId;
      this.emit();
      this.$refs.userSelect.hide()
    },
    isSelected(userId) {
      return this.selected === userId;
    },
    init() {
      this.selected = this.value ?? null;
    },
    emit() {
      this.$emit('input', this.selected);
    },
  },
  watch: {
    value() {
      this.init();
    },
  }
}
</script>

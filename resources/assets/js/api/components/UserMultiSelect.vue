<template>
  <div class="flex items-end items-start">
    <button
      v-if="showAllButton"
      :class="{ 'btn-primary': type === 'all', 'btn-outline-secondary': type !== 'all'}"
      :disabled="disabled"
      class="btn ml-1 btn-sm"
      @click="selectType('all')"
    >
      Все
    </button>
    <button
      v-if="showAllButton"
      :class="{ 'btn-primary': type === 'my', 'btn-outline-secondary': type !== 'my'}"
      :disabled="disabled"
      class="btn ml-1 btn-sm"
      @click="selectType('my')"
    >
      Мои
    </button>
    <v-dropdown>
      <button
        :class="{ 'btn-primary': type === 'list', 'btn-outline-secondary': type !== 'list'}"
        :disabled="disabled"
        class="btn ml-1 btn-sm"
      >
        <span v-if="!selected.length">Выбрать</span>
        <span v-else>Выбрано: {{ selected.length }}</span>
      </button>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content p-0">
            <div class="p-2">
              <input v-model="optionsQuery" class="form-control" placeholder="поиск" type="text">
            </div>
            <div class="property-list">
              <div v-for="(department, i) in filterOptions" :key="i">
                <div class="dropdown-group font-bold cursor-pointer" :class="{selected:isSelectedDepartments(department)}" @click="selectDepartment(department)">
                  <span class="px-3">{{ department.department }}</span>
                </div>
                <div v-for="(user, j) in department.users" :key="j" @click="select(user.id)">
                  <div :class="{selected:isSelected(user.id)}" class="dropdown-item">
                    <span class="px-5">{{ user.fio }}</span>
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
  name: "UserMultiSelect",
  props: {
    options: {
      required: true
    },
    value: {
      required: true
    },
    disabled: {
      required: false,
      default: false,
    },
    showAllButton: {
      default: true
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    filterOptions() {
      return this.options.map((department) => {
        return {
          ...department,
          users: department.users.filter(user => user.fio.toLowerCase().includes(this.optionsQuery.toLowerCase()))
        };
      }).filter((department) => {
        return department.users.length !== 0;
      });
    },
  },
  data() {
    return {
      optionsQuery: '',
      selected: [],
      type: 'my',
    }
  },
  async created() {
    this.init();
  },
  methods: {
    selectType(type) {
      this.type = type;
      if (this.type === 'list') {
        return;
      }
      if (this.type === 'all') {
        this.selected = [];
      }
      if (this.type === 'my') {
        this.selected = [this.userId];
      }
      this.emit();
    },
    isSelectedDepartments(department) {
      return Object.values(department.users)
        .filter(user => this.selected.indexOf(user.id) === -1)
        .length === 0
    },
    selectDepartment(department) {
      const ids = department.users.map(user => user.id)
      if (this.isSelectedDepartments(department)) {
        this.selected = this.selected.filter(x => !ids.includes(x));
      } else {
        this.selected = this.selected.concat(ids)
      }
      this.checkType()
      this.emit()
    },
    select(userId) {
      const i = this.selected.indexOf(userId);
      if (i === -1) {
        this.selected.push(userId);
      } else {
        this.selected.splice(i, 1);
      }
      this.checkType()
      this.emit()
    },
    checkType() {
      if (this.selected.length === 0) {
        this.type = 'all';
      } else if (this.selected.length === 1 && this.isSelected(this.userId)) {
        this.type = 'my';
      } else {
        this.type = 'list';
      }
    },
    isSelected(userId) {
      return this.selected.includes(userId);
    },
    init() {
      if (!this.value) {
        return;
      }
      this.selected = this.value.selected ?? [];
      this.type = this.value.type ?? this.type;
    },
    emit() {
      this.$emit('input', {selected: this.selected, type: this.type});
    },
  },
  watch: {
    value() {
      this.init();
    },
  }
}
</script>

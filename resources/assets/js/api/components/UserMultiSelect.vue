<template>
  <div class="flex items-end items-start gap-1 flex-wrap sm:flex-nowrap">
    <!-- Кнопки "Все" и "Мои" -->
    <button
      v-if="showAllButton"
      :disabled="disabled"
      @click="selectType('all')"
      :class="['btn', 'btn-nude', { 'btn-nude-active': type === 'all' }]"
    >
      Все
    </button>

    <button
      v-if="showAllButton"
      :disabled="disabled"
      @click="selectType('my')"
      :class="['btn', 'btn-nude', { 'btn-nude-active': type === 'my' }]"
    >
      Мои
    </button>

    <!-- Кнопка выпадающего списка -->
    <v-dropdown>
      <button
        :disabled="disabled"
        :class="['btn', 'btn-nude', { 'btn-nude-active': type === 'list' }]"
      >
        <span v-if="!selected.length">Выбрать</span>
        <span v-else>Выбрано: {{ selected.length }}</span>
      </button>

      <!-- Выпадающий список -->
      <template #popper>
        <div class="dropdown-panel">
          <div class="mb-2">
            <input
              v-model="optionsQuery"
              type="text"
              placeholder="поиск"
              class="dropdown-search"
            />
          </div>

          <div v-for="(department, i) in filterOptions" :key="i">
            <div
              class="dropdown-item font-medium dropdown-rop"
              :class="{ active: isSelectedDepartments(department) }"
              @click="selectDepartment(department)"
            >
              <i class="material-icons">check</i>
              <span>{{ department.department }}</span>
            </div>

            <div
              v-for="(user, j) in department.users"
              :key="j"
              @click="select(user.id)"
              class="dropdown-item pl-8"
              :class="{ active: isSelected(user.id) }"
            >
              <i class="material-icons">check</i>
              <span>{{ user.fio }}</span>
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>


<script>
import { mapGetters } from "vuex";

export default {
  name: "UserMultiSelect",
  props: {
    options: { required: true },
    value: { required: true },
    disabled: { default: false },
    showAllButton: { default: true },
  },
  computed: {
    ...mapGetters({ userId: "user/id" }),
    filterOptions() {
      return this.options
        .map(dept => ({
          ...dept,
          users: dept.users.filter(user =>
            user.fio.toLowerCase().includes(this.optionsQuery.toLowerCase())
          ),
        }))
        .filter(dept => dept.users.length > 0);
    },
  },
  data() {
    return {
      optionsQuery: "",
      selected: [],
      type: "my",
    };
  },
  created() {
    this.init();
  },
  methods: {
    selectType(type) {
      this.type = type;
      this.selected = type === "my" ? [this.userId] : [];
      this.emit();
    },
    isSelectedDepartments(department) {
      return department.users.every(user => this.selected.includes(user.id));
    },
    selectDepartment(department) {
      const ids = department.users.map(user => user.id);
      if (this.isSelectedDepartments(department)) {
        this.selected = this.selected.filter(id => !ids.includes(id));
      } else {
        this.selected = [...this.selected, ...ids];
      }
      this.checkType();
      this.emit();
    },
    select(userId) {
      const index = this.selected.indexOf(userId);
      if (index === -1) this.selected.push(userId);
      else this.selected.splice(index, 1);
      this.checkType();
      this.emit();
    },
    checkType() {
      if (this.selected.length === 0) this.type = "all";
      else if (this.selected.length === 1 && this.selected[0] === this.userId) this.type = "my";
      else this.type = "list";
    },
    isSelected(userId) {
      return this.selected.includes(userId);
    },
    init() {
      if (!this.value) return;
      this.selected = this.value.selected ?? [];
      this.type = this.value.type ?? this.type;
    },
    emit() {
      this.$emit("input", { selected: this.selected, type: this.type });
    },
  },
  watch: {
    value() {
      this.init();
    },
  },
};
</script>

<style scoped>
.btn-nude {
  padding: 0.25rem 0.75rem;
  border-radius: 8px;
  font-size: 0.875rem;
  font-weight: 600;
  color: #999; /* $text-muted */
  background-color: #fdfdfd;
  border: 1px solid #ccc; /* $secondary */
  transition: all 0.2s ease;
  cursor: pointer;
}

.btn-nude:hover {
  background-color: rgba(0, 0, 0, 0.03); /* $hover */
}

.btn-nude-active {
  background-color: #dff3e3; /* $active */
  color: #1a1a1a;           /* $text-main */
  border-color: #bfe3cd;
}

.dropdown-search {
  width: 100%;
  padding: 0.5rem 0.75rem;
  border-radius: 8px;
  border: 1px solid #ccc; /* $secondary */
  font-size: 0.875rem;
  font-weight: 500;
  outline: none;
}

.dropdown-search:focus {
  border-color: #4caf50; /* $primary */
  box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.2);
}
.dropdown-rop {
 background-color: #bfe3cd;
}
</style>

<template>
  <div class="flex items-end items-start gap-1">
    <button
      v-if="showAllButton"
      :disabled="disabled"
      @click="selectType('all')"
      :class="[baseBtnClass, type === 'all' ? activeBtnClass : inactiveBtnClass]"
    >
      Все
    </button>

    <button
      v-if="showAllButton"
      :disabled="disabled"
      @click="selectType('my')"
      :class="[baseBtnClass, type === 'my' ? activeBtnClass : inactiveBtnClass]"
    >
      Мои
    </button>

    <v-dropdown>
      <button
        :disabled="disabled"
        :class="[baseBtnClass, type === 'list' ? activeBtnClass : inactiveBtnClass]"
      >
        <span v-if="!selected.length">Выбрать</span>
        <span v-else>Выбрано: {{ selected.length }}</span>
      </button>

      <template #popper>
        <div class="dropdown-panel">
          <div class="mb-2">
            <input
              v-model="optionsQuery"
              type="text"
              placeholder="поиск"
              class="w-full px-3 py-2 rounded-lg border border-gray-300 text-sm focus:outline-none focus:ring focus:border-primary"
            />
          </div>

          <div v-for="(department, i) in filterOptions" :key="i">
            <div
              class="dropdown-item font-medium"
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
      baseBtnClass: "px-3 py-1 rounded-lg text-sm font-medium transition cursor-pointer border backdrop-blur",
      activeBtnClass: "bg-green-100 text-black border-green-300 hover:bg-green-200",
      inactiveBtnClass: "bg-white/30 text-gray-700 border-gray-300 hover:bg-white/50",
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



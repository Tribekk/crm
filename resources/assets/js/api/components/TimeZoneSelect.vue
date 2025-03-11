<template>
  <div class="flex items-center">
    <v-dropdown ref="timeZoneSelect" class="w-full">
      <button
        :disabled="disabled"
        class="btn form-control"
      >
        <span v-if="!selected">Выбрать</span>
        <span v-else>{{ selectedLabel }}</span>
      </button>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content p-0">
            <div class="p-2">
              <input v-model="optionsQuery" class="form-control form-control-sm" placeholder="поиск" type="text">
            </div>
            <div class="property-list text-sm">
              <div v-for="(item) in filterOptions" :key="item.timezone" @click="select(item.timezone)">
                <div :class="{ selected: isSelected(item.timezone) }" class="dropdown-item">
                  <div class="px-3">{{ item.label }}</div>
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

export default {
  name: "TimeZoneSelect",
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
    options() {
      return Intl.supportedValuesOf('timeZone').map((timezone) => {
        return {
          timezone: timezone,
          label: timezone + ' (' + this.getGMT(timezone) + ')',
        }
      })
    },
    filterOptions() {
      return this.options.filter(item => item.label.toLowerCase().includes(this.optionsQuery.toLowerCase()))
    },
    selectedLabel() {
      return this.selected + ' (' + this.getGMT(this.selected) + ')'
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
    getGMT(timezone) {
      return Intl.DateTimeFormat('ru', {
        timeZoneName: "short",
        timeZone: timezone,
      }).formatToParts().find((i) => i.type === "timeZoneName").value;
    },
    select(userId) {
      this.selected = userId;
      this.emit();
      this.$refs.timeZoneSelect.hide()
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

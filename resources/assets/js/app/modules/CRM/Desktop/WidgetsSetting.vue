<template>
  <div class="widget-setting">
    <v-dropdown placement="bottom-end">
      <button class="setting-btn" v-tooltip="'Настроить виджеты'">
        <i class="material-icons">tune</i>
      </button>

      <template #popper>
        <div class="widget-dropdown">
          <div
            v-for="(option, i) in options"
            :key="i"
            @click="toggle(option)"
            :class="['dropdown-item', { active: isSelected(option.id) }]"
          >
            <i class="material-icons">check</i>
            <span>{{ option.title }}</span>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>

<script>
import { mapGetters, mapMutations } from "vuex";
import { WidgetEnum } from "@/js/api/Enums/EnumList";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "WidgetsSetting",
  computed: {
    ...mapGetters({
      userId: "user/id",
    }),
    widgets() {
      return this.$store.getters["user/widgets"].map((widget) => widget.name);
    },
  },
  data() {
    return {
      options: WidgetEnum.list(),
    };
  },
  methods: {
    ...mapMutations({
      setWidgets: "user/setWidgets",
    }),
    isSelected(name) {
      return this.widgets.includes(name);
    },
    toggle(widget) {
      ApiUserService.toggleWidget(this.userId, widget.id).then((response) => {
        this.setWidgets(response);
        this.$toast.success("Изменения сохранены");
      });
    },
  },
};
</script>

<style lang="scss" scoped>
$bg-panel: #f8f9fb;
$hover: rgba(0, 0, 0, 0.03);
$active: #dff3e3;
$text: #1a1a1a;
$icon-green: #4caf50;

.widget-setting {
  display: flex;
  align-items: center;
}

.setting-btn {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 36px;
  height: 36px;
  border-radius: 50%;
  border: none;
  background: transparent;
  color: $text;
  cursor: pointer;
  transition: background-color 0.2s ease;

  i {
    font-size: 20px;
  }

  &:hover {
    background-color: $hover;
  }
}

.widget-dropdown {
  background-color: $bg-panel;
  border-radius: 12px;
  box-shadow: 0 6px 20px rgba(0, 0, 0, 0.08);
  padding: 0.5rem;
  min-width: 240px;
  color: $text;
  max-height: 320px;
  overflow-y: auto;

  .dropdown-item {
    display: flex;
    align-items: center;
    padding: 8px 12px;
    border-radius: 8px;
    cursor: pointer;
    transition: background-color 0.2s ease;

    i {
      font-size: 16px;
      margin-right: 8px;
      color: transparent;
      transition: color 0.2s ease;
    }

    span {
      flex: 1;
      font-size: 0.95rem;
    }

    &:hover {
      background-color: $hover;
    }

    &.active {
      background-color: $active;

      i {
        color: $icon-green;
      }
    }
  }
}
</style>

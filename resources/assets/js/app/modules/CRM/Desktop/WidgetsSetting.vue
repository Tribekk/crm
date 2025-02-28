<template>
  <div>
    <v-dropdown>
      <button class="btn btn-sm btn-outline-secondary" v-tooltip="'Настроить виджеты'">
        <i class="pi pi-cog" />
      </button>
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content p-0">
            <div class="property-list">
              <div v-for="(option, i) in options" :key="i" @click="toggle(option)">
                <div :class="{selected: isSelected(option.id)}" class="dropdown-item">
                  <span class="py-1 px-4">{{ option.title }}</span>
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

import {mapGetters, mapMutations} from "vuex";
import {WidgetEnum} from "@/js/api/Enums/EnumList";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "WidgetsSetting",
  components: {

  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    widgets() {
      return this.$store.getters['user/widgets'].map(widget => widget.name);
    },
  },
  data() {
    return {
      options: WidgetEnum.list()
    }
  },
  methods: {
    ...mapMutations({
      setWidgets: 'user/setWidgets',
    }),
    isSelected(name) {
      return this.widgets.includes(name)
    },
    toggle(widget) {
      ApiUserService.toggleWidget(this.userId, widget.id).then(response => {
        this.setWidgets(response)
        this.$toast.success('Изменения сохранены')
      })
    },
  },
}
</script>

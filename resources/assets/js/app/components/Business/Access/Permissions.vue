<template>
  <div class="permission-block">
    <div class="categories">
      <div class="categories-header">
        Группы
      </div>
      <div class="categories-list">
        <div
          v-for="group in getGroups"
          @click="activeGroup = group"
          :key="group"
          class="category-item"
        >
          {{ titleGroup[group] || group}}
        </div>
      </div>
    </div>
    <div class="permissions">
      <div class="permission-header">
        {{ titleGroup[activeGroup] }}
      </div>
      <div class="permission-list">
        <div v-for="permission in getPermission(activeGroup)" :key="permission.id" class="permission-item">
          <input
            :checked="model && model.indexOf(permission.name) !== -1"
            @click="change(permission.name)"
            :id="'permission-'+permission.name"
            :value="permission.name"
            type="checkbox"
            class="switch"
          >
          <label :for="'permission-'+permission.name">{{ permission.title }}</label>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ApiPermissionService from "@/js/api/PermissionService";

export default {
  name: "Permissions",
  props: {
    value: {}
  },
  data() {
    return {
      model: [],
      permissions: [],
      activeGroup: '',
      titleGroup: {
        'bids': 'Заявки',
        'agents': ' Агенты',
        'users': 'Сотрудники',
        'access-role': 'Роли',
        'access-permission': 'Права',
        'logs': 'Логи',
        'log-filing': 'Логи подачи',
        'log-users': 'Логи активности',
        'banks': 'Банк',
        'project-setting': 'Настройки портала',
        'agent-acts': 'Акты агентов',
        'partners-acts': 'Акты партнеров',
        'abandoned-bids': 'Отказные заявки',
        'statistic': 'Статистика',
        'curator': 'Куратор',
        'manager': 'Менеджер',
        'digital': 'Маркетинг',
        'commission': 'Комиссия',
        'wallet': 'Кошелек',
        'tasks': 'Задачи',
        'bid-control-panel': 'Панель управления заявкой',
        'manager-bids': 'Рассмотрение заявок',
        'log-activity': 'Активность пользователей',
      }
    }
  },
  created() {
    if (this.value !== null && this.value !== '') {
      this.model = this.value
    }
    this.loadPermissionList();
  },
  computed: {
    getGroups() {
      let groups = []
      this.permissions.forEach(permission => {
        let group = permission.name.split('.')[0]
        if (groups.indexOf(group) === -1) {
          groups.push(group)
        }
      })
      return groups;
    },

  },
  methods: {
    async loadPermissionList() {
      const data = await ApiPermissionService.getPermissionList();
      if (data) {
        this.permissions = data
        this.activeGroup = this.getGroups[0];
      }
    },
    getPermission(searchGroup) {
      let permissions = []
      this.permissions.forEach(permission => {
        let group = permission.name.split('.')[0]
        if (searchGroup === group) {
          permissions.push(permission)
        }
      })
      return permissions;
    },

    change(val) {
      if (this.model.indexOf(val) === -1) {
        this.model.push(val);
      } else {
        this.model.splice(this.model.indexOf(val), 1);
      }
      this.$emit('input', this.model)
    }
  },
  watch: {
    value() {
      if (this.value !== null && this.value !== '') {
        this.model = this.value
      }
    },
  }
}
</script>

<style lang="scss" scoped>
.permission-block {
  display: flex;
  border-color: var(--color-gray-75);
  border-style: solid;
  border-width: 1px;
  border-radius: 8px;
  min-height: 400px;

  .categories {
    width: 250px;
    border-right: 1px solid var(--color-gray-75);

    .categories-header {
      font-size: 24px;
      font-weight: 600;
      padding: 10px 15px;
    }

    .categories-list {
      overflow-y: auto;

      .category-item {
        padding: 10px 15px;
        border-top: 1px solid var(--color-gray-75);
        cursor: pointer;
        font-weight: 600;

        &:hover {
          background: var(--color-gray-100);
        }
      }
    }
  }


  .permissions {
    overflow-y: auto;
    padding-left: 10px;

    .permission-header {
      font-size: 24px;
      font-weight: 600;
      padding: 10px 15px;
    }

    .permission-list {
      overflow-y: auto;
      padding: 20px 15px;

      .permission-item {
        margin-top: 10px;
      }
    }
  }

}


</style>

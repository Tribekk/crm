<template>
  <aside class="sidebar" :class="{ 'mobile-open': isMenuOpen }">
    <search-engine v-if="$store.getters['user/hasPermission']('search-engine')" class="search-global" />

    <nav class="sidebar-nav">
      <!-- ОБЗОР -->
      <div v-if="$store.getters['user/hasPermission']('desktop.read')">
        <div class="menu-group-title">Обзор</div>
        <router-link :to="{ name: 'desktop' }" class="nav-item" @click.native="$emit('close-menu')">
          <i class="material-icons">dashboard</i>
          Рабочий стол
        </router-link>
      </div>

      <!-- CRM -->
      <div v-if="hasCrmBoards && $store.getters['user/hasPermission']('deal.read')">
        <div class="menu-group-title">CRM</div>
        <router-link :to="{ name: 'crm-deals' }" class="nav-item" @click.native="$emit('close-menu')">
          <i class="material-icons">assignment</i>
          Сделки
        </router-link>
        <div class="nav-subitem-group">
          <router-link
            v-for="board in crmBoards"
            :key="board.id"
            :to="{ name: 'crm-deals', params: { board: board.id } }"
            class="nav-subitem"
            @click.native="$emit('close-menu')"
          >
            <!--<i class="material-icons">subdirectory_arrow_right</i> -->
            {{ board.title }}
          </router-link>
        </div>
      </div>

      <!-- КОМПАНИЯ -->
      <div class="menu-group-title">Компания</div>

      <router-link
        v-if="$store.getters['user/hasPermission']('company.read')"
        :to="{ name: 'crm-companies' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">apartment</i>
        Мои компании
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('company.write')"
        :to="{ name: 'crm-new-company' }"
        class="nav-subitem"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">add_business</i>
        Добавить новую компанию
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission'](['company.read'])"
        :to="{ name: 'contacts' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">contacts</i>
        Мои контакты
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission'](['agent.read'])"
        :to="{ name: 'agents' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">groups</i>
        Мои агенты
      </router-link>

      <!-- АДМИНИСТРИРОВАНИЕ -->
      <div class="menu-group-title">Администрирование</div>

      <router-link
        v-if="$store.getters['user/hasPermission']('task.read')"
        :to="{ name: 'tasks' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">mail</i>
        Задачи
        <span v-if="nonViewedTasksCount" class="badge">{{ nonViewedTasksCount }}</span>
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('disk')"
        :to="{ name: 'disk' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">folder</i>
        Файловое хранилище
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('document.read')"
        :to="{ name: 'documents' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">description</i>
        Документы
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('personnel.timesheet.read')"
        :to="{ name: 'timesheet' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">event_note</i>
        Табель учёта рабочего времени
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('personnel.vacations.read')"
        :to="{ name: 'vacation' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">calendar_today</i>
        График отпусков
      </router-link>

      <!-- АНАЛИТИКА -->
      <div v-if="$store.getters['user/hasPermission']('analytic.read')">
        <div class="menu-group-title">Аналитика</div>

        <a
          v-if="$store.getters['user/hasPermission']('analytic.sales.read')"
          href="/analytics/sales"
          target="_blank"
          class="nav-item"
          @click="$emit('close-menu')"
        >
          <i class="material-icons">bar_chart</i>
          Продажи
        </a>

        <a href="/analytics/main" target="_blank" class="nav-item" @click="$emit('close-menu')">
          <i class="material-icons">analytics</i>
          Аналитика
        </a>

        <a
          v-if="$store.getters['user/hasPermission']('analytic.financial.read')"
          href="/analytics/financial"
          target="_blank"
          class="nav-item"
          @click="$emit('close-menu')"
        >
          <i class="material-icons">calculate</i>
          Фин. отчёты
        </a>
      </div>

      <!-- ПРОЧЕЕ -->
      <div class="menu-group-title">Система</div>

      <router-link
        v-if="$store.getters['user/hasPermission']('user.read')"
        :to="{ name: 'users-index' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">supervisor_account</i>
        Пользователи
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('role.read')"
        :to="{ name: 'roles' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">badge</i>
        Роли
      </router-link>

      <router-link :to="{ name: 'setting-index' }" class="nav-item" @click.native="$emit('close-menu')">
        <i class="material-icons">account_circle</i>
        Мой профиль
      </router-link>

      <div v-if="$store.getters['user/hasPermission']('directory.read')">
        <router-link
          :to="{ name: 'directories' }"
          class="nav-item"
          @click.native="$emit('close-menu')"
        >
          <i class="material-icons">library_books</i>
          Справочники
        </router-link>

        <div v-if="isShow('directories')" class="nav-subitem-group">
          <router-link :to="{ name: 'directory-organizations' }" class="nav-subitem" @click.native="$emit('close-menu')">
            <i class="material-icons">chevron_right</i>
            Организации
          </router-link>
          <router-link :to="{ name: 'directory-departments' }" class="nav-subitem" @click.native="$emit('close-menu')">
            <i class="material-icons">chevron_right</i>
            Отделы
          </router-link>
          <router-link :to="{ name: 'directory-positions' }" class="nav-subitem" @click.native="$emit('close-menu')">
            <i class="material-icons">chevron_right</i>
            Должности
          </router-link>
          <router-link :to="{ name: 'directory-task-types' }" class="nav-subitem" @click.native="$emit('close-menu')">
            <i class="material-icons">chevron_right</i>
            Типы задач
          </router-link>
          <router-link :to="{ name: 'directory-documents' }" class="nav-subitem" @click.native="$emit('close-menu')">
            <i class="material-icons">chevron_right</i>
            Документы
          </router-link>
        </div>
      </div>

      <router-link
        v-if="$store.getters['user/hasPermission']('setting')"
        :to="{ name: 'project-properties' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">settings</i>
        Настройки
      </router-link>

      <router-link
        v-if="$store.getters['user/hasPermission']('history')"
        :to="{ name: 'activity-user-index' }"
        class="nav-item"
        @click.native="$emit('close-menu')"
      >
        <i class="material-icons">history</i>
        Активность
      </router-link>
    </nav>
  </aside>
</template>

<script>
import { mapGetters } from 'vuex';
import SearchEngine from '@app/components/Page/SearchEngine/SearchEngine.vue';

export default {
  name: 'AppMenu',
  components: { SearchEngine },
  props: {
    isMenuOpen: {
      type: Boolean,
      default: false,
    },
  },
  computed: {
    ...mapGetters('user', ['hasPermission']),
    ...mapGetters({
      crmBoards: 'crmBoards',
      nonViewedTasksCount: 'common/nonViewedTasksCount',
    }),
    hasCrmBoards() {
      return this.crmBoards.length > 0;
    },
  },
  methods: {
    isShow(name) {
      return (
        this.$route.name === name ||
        (!!this.$route.meta.parents && this.$route.meta.parents.includes(name))
      );
    },
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

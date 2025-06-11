<template>
  <aside class="app-menu">
    <div class="app-menu__wrapper">

      <!-- Поисковик -->
      <search-engine v-if="$store.getters['user/hasPermission']('search-engine')" />

      <!-- Рабочий стол -->
      <ul v-if="$store.getters['user/hasPermission']('desktop.read')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'desktop' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-desktop text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Рабочий стол
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- CRM -->
      <ul v-if="hasCrmBoards && $store.getters['user/hasPermission']('deal.read')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- Сделки -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'crm-deals' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-briefcase text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Сделки
              </h4>
            </router-link>
          </div>
          <!-- Борды -->
          <div class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li v-for="board in crmBoards" :key="board.id" class="sub-menu__item">
                <router-link :to="{ name: 'crm-deals', params: { board: board.id } }"
                  class="app-menu__navigation-list-item-button flex p-4">
                  <h5 class="sub-menu__item__button__title">
                    {{ board.title }}
                  </h5>
                </router-link>
              </li>
            </ul>
          </div>
        </li>

      </ul>

      <!-- Мои компании -->
      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li v-if="$store.getters['user/hasPermission']('company.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'crm-companies' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-verified text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мои компании
              </h4>
            </router-link>
          </div>
          <!-- Добавить новую -->
          <div v-if="$store.getters['user/hasPermission']('company.write')" class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li class="sub-menu__item">
                <router-link :to="{ name: 'crm-new-company' }" class="app-menu__navigation-list-item-button flex p-4">
                  <h5 class="sub-menu__item__button__title">
                    Добавить новую компанию
                  </h5>
                </router-link>
              </li>
            </ul>
          </div>
        </li>
        <li v-if="$store.getters['user/hasPermission'](['company.read'])" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'contacts' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-book text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мои контакты
              </h4>
            </router-link>
          </div>
        </li>
        <li v-if="$store.getters['user/hasPermission'](['agent.read'])" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'agents' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-users text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мои агенты
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Задачи -->
      <ul v-if="$store.getters['user/hasPermission']('task.read')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'tasks' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-calendar text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Задачи
              </h4>
              <div v-if="nonViewedTasksCount" class="ml-4 badge badge-info badge-circle">
                {{ nonViewedTasksCount }}
              </div>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Файловое хранилище -->
      <ul v-if="$store.getters['user/hasPermission']('disk')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'disk' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-database text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Файловое хранилище
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Документы и персонал -->
      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li v-if="$store.getters['user/hasPermission']('document.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'documents' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-book text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Документы
              </h4>
            </router-link>
          </div>
        </li>
        <!--        <li class="app-menu__navigation-list-item">-->
        <!--          <div class="navigation-list-item__block">-->
        <!--            <router-link :to="{name:'production-calendar'}" class="app-menu__navigation-list-item-button flex p-4">-->
        <!--              <i class="pi pi-calendar text-black mr-2"></i>-->
        <!--              <h4 class="app-menu__navigation-list-item-button__title">-->
        <!--                Производственный календарь-->
        <!--              </h4>-->
        <!--            </router-link>-->
        <!--          </div>-->
        <!--        </li>-->
        <li v-if="$store.getters['user/hasPermission']('personnel.timesheet.read')"
          class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'timesheet' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-users text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Табель учёта рабочего времени
              </h4>
            </router-link>
          </div>
        </li>
        <li v-if="$store.getters['user/hasPermission']('personnel.vacations.read')"
          class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'vacation' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-compass text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                График отпусков
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Базы -->
      <ul v-if="$store.getters['user/hasPermission']('broker.read')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- База компаний -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'broker-companies' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-building text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                База компаний
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Победы -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'broker-winners' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-briefcase text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Победы
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Аналитика -->
      <ul v-if="$store.getters['user/hasPermission']('analytic.read')"
        class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- Продажи -->
        <li v-if="$store.getters['user/hasPermission']('analytic.sales.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <a href="/analytics/sales" target="_blank" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-dollar text-black mr-2"></i>
              <h5 class="app-menu__navigation-list-item-button__title">
                Продажи
              </h5>
            </a>
          </div>
        </li>
        <!-- Аналитика -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <a href="/analytics/main" target="_blank" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-chart-line text-black mr-2"></i>
              <h5 class="app-menu__navigation-list-item-button__title">
                Аналитика
              </h5>
            </a>
          </div>
        </li>
        <!-- Фин. отчеты -->
        <li v-if="$store.getters['user/hasPermission']('analytic.financial.read')"
          class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <a href="/analytics/financial" target="_blank" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-calculator text-black mr-2"></i>
              <h5 class="app-menu__navigation-list-item-button__title">
                Фин. отчеты
              </h5>
            </a>
          </div>
        </li>
      </ul>

      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- Пользователи -->
        <li v-if="$store.getters['user/hasPermission']('user.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'users-index' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-users text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Пользователи
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Роли -->
        <li v-if="$store.getters['user/hasPermission']('role.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'roles' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-id-card text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Роли
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Профиль -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'setting-index' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-user text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мой профиль
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Справочники -->
        <li v-if="$store.getters['user/hasPermission']('directory.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'directories' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-book text-black mr-2"></i>
              <h5 class="app-menu__navigation-list-item-button__title">
                Справочники
              </h5>
              <i class="pi pi-angle-down text-gray-400 ml-1" />
            </router-link>
          </div>
          <div v-if="isShow('directories')" class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li class="sub-menu__item">
                <router-link :to="{ name: 'directory-organizations' }" class="sub-menu__item__button flex p-3 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Организации
                  </h5>
                </router-link>
              </li>
              <li class="sub-menu__item">
                <router-link :to="{ name: 'directory-departments' }" class="sub-menu__item__button flex p-3 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Отделы
                  </h5>
                </router-link>
              </li>
              <li class="sub-menu__item">
                <router-link :to="{ name: 'directory-positions' }" class="sub-menu__item__button flex p-3 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Должности
                  </h5>
                </router-link>
              </li>
              <li class="sub-menu__item">
                <router-link :to="{ name: 'directory-task-types' }" class="sub-menu__item__button flex p-3 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Типы задач
                  </h5>
                </router-link>
              </li>
              <li class="sub-menu__item">
                <router-link :to="{ name: 'directory-documents' }" class="sub-menu__item__button flex p-3 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Документы
                  </h5>
                </router-link>
              </li>
            </ul>
          </div>
        </li>
        <!-- Настройки -->
        <li v-if="$store.getters['user/hasPermission']('setting')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'project-properties' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-cog text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Настройки
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Активность -->
        <li v-if="$store.getters['user/hasPermission']('history')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{ name: 'activity-user-index' }" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-history text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Активность
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

    </div>
  </aside>
</template>

<script>

import { mapGetters } from "vuex";
import SearchEngine from "@app/components/Page/SearchEngine/SearchEngine.vue";

export default {
  name: 'AppMenu',
  components: { SearchEngine },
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
      return this.$route.name === name
        || (!!this.$route.meta.parents && this.$route.meta.parents.includes(name));
    }
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

<template>
  <aside class="app-menu mr-4">
    <div class="app-menu__wrapper">

      <!-- CRM -->
      <ul v-if="hasCrmBoards" class="app-menu__navigation-list app-menu__navigation-block mt-4"
      >
        <!-- Сделки -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'crm-boards'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-briefcase text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Сделки
              </h4>
            </router-link>
          </div>
          <!-- Борды -->
          <div class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li v-for="board in crmBoards" class="sub-menu__item" :key="board.id">
                <router-link :to="{name:'crm-deal-board', params: {id: board.id}}"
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
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name: 'crm-companies'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-verified text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мои компании
              </h4>
            </router-link>
          </div>
          <!-- Добавить новую -->
          <div class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li class="sub-menu__item">
                <router-link :to="{name:'crm-new-company'}" class="app-menu__navigation-list-item-button flex p-4">
                  <h5 class="sub-menu__item__button__title">
                    Добавить новую компанию
                  </h5>
                </router-link>
              </li>
            </ul>
          </div>
        </li>
      </ul>

      <!-- Задачи -->
      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'tasks'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-calendar text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Задачи
              </h4>
              <div
                v-if="nonViewedTasksCount"
                class="ml-4 badge badge-info badge-circle"
              >
                {{ nonViewedTasksCount }}
              </div>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Файловое хранилище -->
      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'disk'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-database text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Файловое хранилище
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

      <!-- Базы -->
      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- База компаний -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'broker-companies'}" class="app-menu__navigation-list-item-button flex p-4">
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
            <router-link :to="{name:'broker-winners'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-briefcase text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Победы
              </h4>
            </router-link>
          </div>
        </li>
      </ul>

<!--      <ul-->
<!--        v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"-->
<!--        v-tooltip="{content: 'Создать заявку', trigger: 'hover'}"-->
<!--        class="app-menu__navigation-list app-menu__navigation-block"-->
<!--      >-->
<!--        <li class="app-menu__navigation-list-item">-->
<!--          <router-link-->
<!--            :to="{name:'create-bid'}"-->
<!--            title="Создать заявку"-->
<!--            class="app-menu__navigation-list-item-button flex p-4 items-center justify-space-between p-4"-->
<!--          >-->
<!--            <h4 class="app-menu__navigation-list-item-button__title">Создать заявку</h4>-->
<!--            <i class="pi pi-plus-circle text-black mr-2"></i>-->
<!--          </router-link>-->
<!--        </li>-->
<!--      </ul>-->

      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- Заявки -->
<!--        <li v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"-->
<!--            class="app-menu__navigation-list-item">-->
<!--          <router-link :to="{name:'bid-list'}" class="app-menu__navigation-list-item-button flex p-4">-->
<!--            <i class="pi pi-list text-black mr-2"></i>-->
<!--            <h4 class="app-menu__navigation-list-item-button__title">-->
<!--              Заявки-->
<!--            </h4>-->
<!--          </router-link>-->
<!--        </li>-->
        <!-- Рассмотрение -->
<!--        <li v-if="$store.getters['user/isEmployee']" class="app-menu__navigation-list-item">-->
<!--          <div class="navigation-list-item__block">-->
<!--            <router-link :to="{name:'manager-bid-list'}" class="app-menu__navigation-list-item-button flex p-4">-->
<!--              <i class="pi pi-list text-black mr-2"></i>-->
<!--              <h4 class="app-menu__navigation-list-item-button__title">-->
<!--                Рассмотрение-->
<!--              </h4>-->
<!--              <div v-tooltip="{content:'Количество направленных заявок'}" v-if="bidPassedCount !== -1"-->
<!--                   class="ml-4 badge badge-info badge-circle">-->
<!--                {{ bidPassedCount < 100 ? bidPassedCount : 99 }}-->
<!--              </div>-->
<!--            </router-link>-->
<!--          </div>-->
<!--        </li>-->
        <!-- Акты -->
<!--        <li v-if="$store.getters['user/hasPermission']('agent-acts.read')" class="app-menu__navigation-list-item">-->
<!--          <div class="navigation-list-item__block">-->
<!--            <router-link :to="{name:'admin-agent-act-index'}" class="app-menu__navigation-list-item-button flex p-4">-->
<!--              <i class="pi pi-file text-black mr-2"></i>-->
<!--              <h4 class="app-menu__navigation-list-item-button__title">-->
<!--                Акты-->
<!--              </h4>-->
<!--            </router-link>-->
<!--          </div>-->
<!--        </li>-->
        <!-- Акты -->
<!--        <li v-if="$store.getters['user/isAgent']" class="app-menu__navigation-list-item">-->
<!--          <div class="navigation-list-item__block">-->
<!--            <router-link :to="{name:'agent-act-index'}" class="app-menu__navigation-list-item-button flex p-4">-->
<!--              <i class="pi pi-file text-black mr-2"></i>-->
<!--              <h4 class="app-menu__navigation-list-item-button__title">-->
<!--                Акты-->
<!--              </h4>-->
<!--            </router-link>-->
<!--          </div>-->
<!--        </li>-->
        <!-- Сотрудники -->
        <li v-if="$store.getters['user/hasPermission']('users.read')" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'employees-index'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-users text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Сотрудники
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Агенты -->
<!--        <li v-if="$store.getters['user/hasPermission']('agents.read')" class="app-menu__navigation-list-item">-->
<!--          <div class="navigation-list-item__block">-->
<!--            <router-link :to="{name:'agents-index'}" class="app-menu__navigation-list-item-button flex p-4">-->
<!--              <i class="pi pi-users text-black mr-2"></i>-->
<!--              <h4 class="app-menu__navigation-list-item-button__title">-->
<!--                Агенты-->
<!--              </h4>-->
<!--            </router-link>-->
<!--          </div>-->
<!--        </li>-->
        <!-- Профиль -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'setting-index'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-user text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Мой профиль
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Справочники -->
        <li v-if="isAdmin" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'project-directories'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-book text-black mr-2"></i>
              <h5 class="app-menu__navigation-list-item-button__title">
                Справочники
              </h5>
              <i class="pi pi-angle-down text-gray-400 ml-1"/>
            </router-link>
          </div>
          <div v-if="isShow('project-directories')" class="navigation-list-item__menu">
            <ul class="app-menu__navigation-list sub-menu">
              <li class="sub-menu__item">
                <router-link :to="{name:'project-directories-departments'}" class="sub-menu__item__button flex p-4 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Отделы
                  </h5>
                </router-link>
              </li>
              <li class="sub-menu__item">
                <router-link :to="{name:'project-directories-task-types'}" class="sub-menu__item__button flex p-4 pl-14">
                  <h5 class="sub-menu__item__button__title">
                    Типы задач
                  </h5>
                </router-link>
              </li>
            </ul>
          </div>
        </li>
        <!-- Настройки -->
        <li v-if="isAdmin" class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'project-properties'}" class="app-menu__navigation-list-item-button flex p-4">
              <i class="pi pi-cog text-black mr-2"></i>
              <h4 class="app-menu__navigation-list-item-button__title">
                Настройки
              </h4>
            </router-link>
          </div>
        </li>
        <!-- Активность -->
        <li class="app-menu__navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'activity-user-index'}" class="app-menu__navigation-list-item-button flex p-4">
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

import {mapGetters} from "vuex";
import ApiStatisticsService from "@/js/api/StatisticsService";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: 'AppMenu',
  computed: {
    ...mapGetters('user', ['hasPermission']),
    ...mapGetters('common', ['bidPassedCount']),
    ...mapGetters({
      crmBoards: 'crmBoards',
      nonViewedTasksCount: 'common/nonViewedTasksCount',
    }),
    hasCrmBoards() {
      return this.crmBoards.length > 0;
    },
    isAdmin() {
      return this.$store.getters['user/hasRole']('super-admin')
        || this.$store.getters['user/hasRole']('admin');
    },
  },
  mounted() {
    this.loadBidStatusesCount();
  },
  methods: {
    loadBidStatusesCount() {
      ApiStatisticsService.bidsStatusesCount().then(result => {
        const item = result.find(item => item.status === BidStatusEnum.STATUS_PASSED_TO_BANK.id)
        this.$store.commit('common/setBidPassedCount', !!item ? item.amount : 0);
      });
    },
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

<template>
  <aside class="app-menu">
    <div class="app-menu__wrapper">
      <div
        v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"
        v-tooltip="{content: 'Создать заявку', trigger: 'hover'}"
        class="app-menu__navigation-block"
      >
        <div class="app-menu__navigation-element">
          <router-link
            :to="{name:'create-bid'}"
            title="Создать заявку"
            class="navigation-element__link"
          >
            <h4 class="navigation-element__link-title">
              Создать заявку
            </h4>
            <i class="pi pi-plus-circle text-black text-xl mr-2"></i>
          </router-link>
        </div>
      </div>

      <ul class="app-menu__navigation-list app-menu__navigation-block">
        <!-- Заявки -->
        <li v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'bid-list'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-list text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Заявки
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Рассмотрение -->
        <li v-if="$store.getters['user/isEmployee']" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'manager-bid-list'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-list text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title flex">
                  Рассмотрение
                  <div v-tooltip="{content:'Количество направленных заявок'}" v-if="bidPassedCount !== -1"
                       class="ml-4 badge badge-info badge-circle">
                    {{ bidPassedCount < 100 ? bidPassedCount : 99 }}
                  </div>
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Акты -->
        <li v-if="$store.getters['user/hasPermission']('agent-acts.read')" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'admin-agent-act-index'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-file text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Акты
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Акты -->
        <li v-if="$store.getters['user/isAgent']" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'agent-act-index'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-file text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Акты
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Настройки -->
        <li class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'setting-index'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-sliders-h text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Настройки
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Сотрудники -->
        <li v-if="$store.getters['user/hasPermission']('users.read')" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'employees-index'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-users text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Сотрудники
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Агенты -->
        <li v-if="$store.getters['user/hasPermission']('agents.read')" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'agents-index'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-users text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Агенты
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Администрирование -->
        <li v-if="$store.getters['user/isEmployee']" class="navigation-list-item">
          <div class="navigation-list-item__block">
            <button @click="openSubMenu('adminInfo')" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-desktop text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Администрирование
                </h4>
                <span aria-hidden="true" class="navigation-list-item-button__arrow __open">
                  <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" focusable="false">
                    <path fill-rule="evenodd" clip-rule="evenodd"
                          d="M15.293 9.883a1 1 0 1 1 1.414 1.414L12 16.004l-4.707-4.707a1 1 0 0 1 1.414-1.414L12 13.176l3.293-3.293Z"></path>
                  </svg>
                </span>
              </div>
            </button>
          </div>

          <div v-if="activeSubMenu === 'adminInfo'" class="navigation-list-item__menu">
            <ul class="sub-menu">
              <!-- Метрики Сайта -->
              <li class="sub-menu__item">
                <router-link :to="{name:'project-metrika-setting-index'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-chart-line text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      Метрики Сайта
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!-- Информирование -->
              <li class="sub-menu__item">
                <router-link :to="{name:'project-mailing-setting-index'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-info-circle text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      Информирование
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!-- CRM -->
              <li class="sub-menu__item">
                <router-link :to="{name:'project-crm-setting-index'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-tablet text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      CRM
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!-- Отделы -->
              <li class="sub-menu__item">
                <router-link :to="{name:'project-departments-settings'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-users text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      Отделы
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!-- Обратная связь -->
              <li class="sub-menu__item">
                <router-link :to="{name:'project-feedback-setting-index'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-pencil text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      Обратная связь
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!-- Активность -->
              <li v-if="$store.getters['user/hasPermission']('log-activity.read')" class="sub-menu__item">
                <router-link :to="{name:'activity-user-index'}" class="sub-menu-item__link">
                  <div class="sub-menu-item__link-wrapper">
                    <i class="pi pi-history text-black text-xl mr-2"></i>
                    <span class="sub-menu-item__title">
                      Активность
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
            </ul>
          </div>
        </li>
      </ul>

      <!-- CRM -->
      <ul
        v-if="hasCrmBoards"
        class="app-menu__navigation-list app-menu__navigation-block mt-4"
      >
        <!-- Сделки -->
        <li class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'deals'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-briefcase text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  Сделки
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Борды -->
        <li
          v-for="board in crmBoards"
          class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link :to="{name:'board', params: {id: board.id}}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-angle-right text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  {{ board.title }}
                </h4>
              </div>
            </router-link>
          </div>
        </li>
      </ul>

      <ul class="app-menu__navigation-list app-menu__navigation-block mt-4">
        <!-- База компаний -->
        <li class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'broker-companies'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-building text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title">
                  База компаний
                </h4>
              </div>
            </router-link>
          </div>
        </li>
        <!-- Победы -->
        <li class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link :to="{name:'broker-winners'}" class="navigation-list-item-button">
              <div class="navigation-list-item-button-wrapper">
                <i class="pi pi-briefcase text-black text-xl mr-2"></i>
                <h4 class="navigation-list-item-button__title flex">
                  Победы
                </h4>
              </div>
            </router-link>
          </div>
        </li>
      </ul>
    </div>
  </aside>
</template>

<script>

import SvgPlus from "@app/components/svg/SvgPlus.vue";
import {mapGetters} from "vuex";
import SvgComment from "@app/components/svg/SvgComment.vue";
import ApiStatisticsService from "@/js/api/StatisticsService";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  name: 'AppMenu',
  components: {SvgComment, SvgPlus},
  computed: {
    ...mapGetters('user', ['isAdmin', 'hasPermission']),
    ...mapGetters('common', ['bidPassedCount']),
    ...mapGetters({
      crmBoards: 'crmBoards',
    }),
    hasCrmBoards() {
      return this.crmBoards.length > 0;
    },
  },
  mounted() {
    this.loadBidStatusesCount();
  },
  data() {
    return {
      activeSubMenu: null,
    };
  },
  methods: {
    openSubMenu(sub) {
      if (this.activeSubMenu === null || this.activeSubMenu !== sub) {
        this.activeSubMenu = sub;
      } else {
        this.activeSubMenu = null;
      }
    },
    loadBidStatusesCount() {
      ApiStatisticsService.bidsStatusesCount().then(result => {
        const item = result.find(item => item.status === BidStatusEnum.STATUS_PASSED_TO_BANK.id)
        this.$store.commit('common/setBidPassedCount', !!item ? item.amount : 0);
      });
    },
  },
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

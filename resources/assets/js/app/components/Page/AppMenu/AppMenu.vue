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
            <span
                class="navigation-list-item-action__icon"
                aria-hidden="true"
            >
              <svg-plus height="36px" width="36px"/>
            </span>
          </router-link>
        </div>
      </div>

      <ul class="app-menu__navigation-list app-menu__navigation-block">

        <li
            v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'bid-list'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/bids.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Заявки
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <li
            v-if="$store.getters['user/isEmployee']"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'manager-bid-list'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/bids.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Рассмотрение
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <!--        <li class="navigation-list-item">
                  <div class="navigation-list-item__block">
                    <router-link
                      :to="{name:'calculator-index'}"
                      class="navigation-list-item-button"
                    >
                      <div class="navigation-list-item-button-wrapper">
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__icon"
                        >
                          <img src="@/images/illustrations/calculator.png">
                        </span>
                        <h4 class="navigation-list-item-button__title">
                          Калькулятор
                        </h4>
                      </div>
                    </router-link>
                  </div>
                </li>-->

        <!--        <li class="navigation-list-item">
                  <div class="navigation-list-item__block">
                    <router-link
                      :to="{name:'winners-index'}"
                      class="navigation-list-item-button"
                    >
                      <div class="navigation-list-item-button-wrapper">
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__icon"
                        >
                          <img src="@/images/illustrations/winner-target.png">
                        </span>
                        <h4 class="navigation-list-item-button__title">
                          Победители
                        </h4>
                      </div>
                    </router-link>
                  </div>
                </li>-->

        <!--        <li
                  class="navigation-list-item"
                >
                  <div class="navigation-list-item__block">
                    <router-link
                      :to="{name:'analytics-index'}"
                      class="navigation-list-item-button"
                    >
                      <div class="navigation-list-item-button-wrapper">
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__icon"
                        >
                          <img src="@/images/illustrations/pie-chart-with-magnify-glass.png">
                        </span>
                        <h4 class="navigation-list-item-button__title">
                          Аналитика
                        </h4>
                      </div>
                    </router-link>
                  </div>
                </li>-->

        <!--        <li class="navigation-list-item">
                  <div class="navigation-list-item__block">
                    <router-link
                      :to="{name:'admin-analytics-index'}"
                      class="navigation-list-item-button"
                    >
                      <div class="navigation-list-item-button-wrapper">
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__icon"
                        >
                          <img src="@/images/illustrations/pie-chart-with-magnify-glass.png">
                        </span>
                        <h4 class="navigation-list-item-button__title">
                          Аналитика
                        </h4>
                      </div>
                    </router-link>
                  </div>
                </li>-->

        <li
            v-if="$store.getters['user/hasPermission']('agent-acts.read')"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'admin-agent-act-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/folder-file.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Акты
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <li
            v-if="$store.getters['user/isAgent']"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'agent-act-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/folder-file.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Акты
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <li class="navigation-list-item">
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'setting-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/settings.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Настройки
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <li
            v-if="$store.getters['user/hasPermission']('users.read')"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'employees-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/user.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Сотрудники
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <li
            v-if="$store.getters['user/hasPermission']('agents.read')"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'agents-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/users.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Агенты
                </h4>
              </div>
            </router-link>
          </div>
        </li>

        <!--        v-if="$store.getters['user/hasPermission']('agents.read')"-->
<!--        <li
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <router-link
                :to="{name:'project-settings-index'}"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                  <img src="@/images/illustrations/hand-wrench-setting.png">
                </span>
                <h4 class="navigation-list-item-button__title">
                  Настройка сайта
                </h4>
              </div>
            </router-link>
          </div>
        </li>-->


        <!--        <li class="navigation-list-item">
                  <div class="navigation-list-item__block">
                    <button
                      @click="openSubMenu('bankInfo')"
                      class="navigation-list-item-button"
                    >
                      <div class="navigation-list-item-button-wrapper">
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__icon"
                        >
                        <img src="@/images/illustrations/bank-icon.png">
                      </span>

                        <h4 class="navigation-list-item-button__title">
                          Банки
                        </h4>
                        <span
                          aria-hidden="true"
                          class="navigation-list-item-button__arrow __open"
                        >
                        <svg width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg" focusable="false">
                          <path fill-rule="evenodd" clip-rule="evenodd"
                                d="M15.293 9.883a1 1 0 1 1 1.414 1.414L12 16.004l-4.707-4.707a1 1 0 0 1 1.414-1.414L12 13.176l3.293-3.293Z"></path>
                        </svg>
                      </span>
                      </div>

                    </button>
                  </div>
                  <div v-if="activeSubMenu === 'bankInfo'" class="navigation-list-item__menu">
                    <ul class="sub-menu">
                      <li class="sub-menu__item">
                        <div>
                          <router-link
                            :to="{name:'banks-conditions'}"
                            class="sub-menu-item__link"
                          >
                            <div class="sub-menu-item__link-wrapper">
                              <span
                                aria-hidden="true"
                                class="sub-menu-item__icon"
                              >
                              <img src="@/images/illustrations/list-clipboard.png">
                            </span>

                              <span class="sub-menu-item__title">
                              Условия
                            </span>
                            </div>
                          </router-link>
                          <hr class="sub-menu__item-hr">
                        </div>
                      </li>
                      <li class="sub-menu__item">
                        <router-link
                          :to="{name:'banks-documents'}"
                          class="sub-menu-item__link"
                        >
                          <div class="sub-menu-item__link-wrapper">
                              <span
                                aria-hidden="true"
                                class="sub-menu-item__icon"
                              >
                              <img src="@/images/illustrations/list-clipboard.png">
                            </span>

                            <span class="sub-menu-item__title">
                              Документы
                            </span>
                          </div>
                        </router-link>

                      </li>
                    </ul>
                  </div>
                </li>-->

        <!--        v-if="$store.getters['user/hasPermission']('admin.settings')"-->
        <li
            v-if="$store.getters['user/isEmployee']"
            class="navigation-list-item"
        >
          <div class="navigation-list-item__block">
            <button
                @click="openSubMenu('adminInfo')"
                class="navigation-list-item-button"
            >
              <div class="navigation-list-item-button-wrapper">
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__icon"
                >
                <img src="@/images/illustrations/hand-wrench-setting.png">
              </span>

                <h4 class="navigation-list-item-button__title">
                  Администрирование
                </h4>
                <span
                    aria-hidden="true"
                    class="navigation-list-item-button__arrow __open"
                >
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


              <li class="sub-menu__item">
                <router-link
                    :to="{name:'project-metrika-setting-index'}"
                    class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                          aria-hidden="true"
                          class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/chart-growth-report-financial.png">
                    </span>

                    <span class="sub-menu-item__title">
                      Метрики Сайта
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>

              <li class="sub-menu__item">
                <router-link
                    :to="{name:'project-mailing-setting-index'}"
                    class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                          aria-hidden="true"
                          class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/blue-email-with-bell-notification.png">
                    </span>

                    <span class="sub-menu-item__title">
                      Информирование
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>

              <li class="sub-menu__item">
                <router-link
                    :to="{name:'project-crm-setting-index'}"
                    class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                          aria-hidden="true"
                          class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/bpm-crm.png">
                    </span>

                    <span class="sub-menu-item__title">
                      CRM
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>

              <li class="sub-menu__item">
                <router-link
                    :to="{name:'project-feedback-setting-index'}"
                    class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                          aria-hidden="true"
                          class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/support.png">
                    </span>

                    <span class="sub-menu-item__title">
                      Обратная связь
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>

              <li
                  v-if="$store.getters['user/hasPermission']('log-activity.read')"
                  class="sub-menu__item"
              >
                <router-link
                    :to="{name:'activity-user-index'}"
                    class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                          aria-hidden="true"
                          class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/pie-chart-growth-report-financial-graph-icon-isolated.png">
                    </span>

                    <span class="sub-menu-item__title">
                      Активность
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>
              <!--              <li class="sub-menu__item">
                <router-link
                  :to="{name:'news-index'}"
                  class="sub-menu-item__link"
                >
                  <div class="sub-menu-item__link-wrapper">
                      <span
                        aria-hidden="true"
                        class="sub-menu-item__icon"
                      >
                      <img src="@/images/illustrations/news.png">
                    </span>

                    <span class="sub-menu-item__title">
                      Новости
                    </span>
                  </div>
                </router-link>
                <hr class="sub-menu__item-hr">
              </li>-->


              <!--              <li class="sub-menu__item">
                              <router-link
                                :to="{name:'project-settings-index'}"
                                class="sub-menu-item__link"
                              >
                                <div class="sub-menu-item__link-wrapper">
                                    <span
                                      aria-hidden="true"
                                      class="sub-menu-item__icon"
                                    >
                                    <img src="@/images/illustrations/hand-wrench-setting.png">
                                  </span>

                                  <span class="sub-menu-item__title">
                                    Настройка сайта
                                  </span>
                                </div>
                              </router-link>
                            </li>-->

            </ul>
          </div>
        </li>

      </ul>
    </div>
  </aside>
</template>

<script>

import SvgPlus from "@app/components/svg/SvgPlus.vue";
import { mapGetters } from "vuex";

export default {
  name: 'AppMenu',
  components: {SvgPlus},
  computed: {
    ...mapGetters('user', ['isAdmin', 'hasPermission']),
  },
  data() {
    return {
      activeSubMenu: null,
    }
  },
  methods: {
    openSubMenu(sub) {
      if (this.activeSubMenu === null || this.activeSubMenu !== sub) {
        this.activeSubMenu = sub;
      } else {
        this.activeSubMenu = null;
      }
    }
  }
};
</script>

<style lang="scss" scoped>
@import 'style';
</style>

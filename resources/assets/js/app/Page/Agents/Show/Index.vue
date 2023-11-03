<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'agents-index'}">Агенты</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'agent-acts-index'}"> {{ agent?.fullName || 'Новый агент' }}</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div class="intro-y box px-5 pt-5 mt-5">
        <template v-if="agent?.priorityStatus === AgentPriorityStatusesEnum.PREMIUM.id">
          <div v-tooltip="'Премиум агент'" class="agent-priority-status">
            <svg-agent-premium width="30" height="30"/>
          </div>
        </template>
        <template v-else-if="agent?.priorityStatus === AgentPriorityStatusesEnum.GOLD.id">
          <div v-tooltip="'Агент GOLD'" class="agent-priority-status">
            <svg-agent-gold width="30" height="30"/>
          </div>
        </template>
        <div class="flex">
          <div class="flex flex-1 flex-col lg:flex-row border-b  pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
              <div class="ml-5">
                <div class="truncate sm:whitespace-normal text-lg">
                  <template v-if="agent?.shortName">
                    {{ agent.shortName }}
                  </template>
                  <div
                    v-if="agent?.inn"
                    class="text-slate-500 dark:text-gray-400 text-sm"
                  >
                    ( ИНН {{ agent?.inn }} )
                  </div>
                </div>
                <div class="text-slate-500 dark:text-gray-400">
                  {{ statusesTitle(agent.status) }}
                </div>
              </div>
            </div>

            <div class="mt-6 lg:mt-0 flex-1 px-5 border-l border-r border-slate-200 dark:border-darkmode-600 border-t lg:border-t-0 pt-5 lg:pt-0">
              <div class="font-medium text-center lg:text-left lg:mt-3">
                Контакты
              </div>
              <div class="flex flex-col justify-center items-center lg:items-start mt-4">
                <a
                  v-if="agent?.phone"
                  :href="'tel:' + agent.phone"
                  class="truncate sm:whitespace-normal flex items-center text-inherit"
                >
                  <svg-phone class="lucide w-4 h-4 mr-2"/>
                  {{ agent.phone | phoneFormat }}
                </a>
                <a
                  v-if="agent?.email"
                  :href="'mailto:' + agent.email"
                  class="truncate sm:whitespace-normal flex items-center mt-2 text-inherit"
                >
                  <svg-mail class="lucide w-4 h-4 mr-2"/>
                  {{ agent.email }}
                </a>
              </div>
            </div>

            <div
              class="mt-6 lg:mt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-0  pt-5 lg:pt-0">
              <div class="text-center rounded-md w-20 py-3">
                <div class="font-medium text-primary text-xl">{{ statisticsBidCount.total }}</div>
                <div class="text-slate-500">Заявок</div>
              </div>
              <div class="text-center rounded-md w-20 py-3">
                <div class="font-medium text-primary text-xl">{{ statisticsBidCount.released }}</div>
                <div class="text-slate-500">Выдано</div>
              </div>
              <div class="text-center rounded-md w-20 py-3">
                <div class="font-medium text-primary text-xl">{{ statisticsBidCount.work }}</div>
                <div class="text-slate-500">В работе</div>
              </div>
            </div>
          </div>
          <div class="dropdown ml-auto">

            <v-dropdown :placement="'bottom-end'">
              <a class="dropdown-toggle w-5 h-5 block">
                <svg-more-horizontal class="lucide w-5 h-5 text-slate-500 cursor-pointer"/>
              </a>
              <template #popper>
                <div class="dropdown-menu">
                  <div class="dropdown-content">
                    <div
                      v-if="$store.getters['user/hasPermission']('users.auth')"
                      @click.prevent="getUserToken(agent)"
                      class="dropdown-item cursor-pointer"
                    >
                      <svg-link class="lucide w-4 h-4 mr-2"/>
                      Ссылка для авторизации
                    </div>

                    <router-link
                      v-if="$store.getters['user/hasPermission']('users.read') && agent?.userId"
                      :to="{name:'users-view', params:{id:agent?.userId}}"
                      class="dropdown-item"
                      target="__blank"
                    >
                      <svg-user class="lucide w-4 h-4 mr-2"/>
                      Перейти к пользователю
                    </router-link>
                  </div>
                </div>
              </template>
            </v-dropdown>
          </div>
        </div>
        <ul class="nav nav-link-tabs flex-col sm:flex-row justify-center lg:justify-start text-center" role="tablist">
          <li class="nav-item ">
            <router-link
              :to="{name:'agents-view-analytics'}"
              :activeClass="'active'"
              class="nav-link py-4 flex items-center cursor-pointer">
              <svg-profile class="lucide w-4 h-4 mr-2"
              />
              Статистика
            </router-link>
          </li>

          <li class="nav-item ">
            <router-link
              :to="{name:'agents-view-profile'}"
              :activeClass="'active'"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              <svg-profile class="lucide w-4 h-4 mr-2"/>
              Профиль
            </router-link>
          </li>

          <li class="nav-item ">
            <router-link
              :to="{name:'agents-view-rate'}"
              class="nav-link py-4 flex items-center cursor-pointer"
              :activeClass="'active'"
            >
              <svg-dollar class="lucide w-4 h-4 mr-2"/>
              Ставка
            </router-link>
          </li>

          <li class="nav-item ">
            <router-link :to="{name:'agents-view-act'}" :activeClass="'active'"
                         class="nav-link py-4 flex items-center cursor-pointer">
              <svg-file-text class="lucide w-4 h-4 mr-2"/>
              Акты
            </router-link>
          </li>

          <li class="nav-item ">
            <router-link :to="{name:'agents-view-domain'}" :activeClass="'active'"
                         class="nav-link py-4 flex items-center cursor-pointer">
              <svg-security class="lucide w-4 h-4 mr-2"/>
              Домен
            </router-link>
          </li>

          <li
            v-if="$store.getters['user/hasPermission']('wallet.read')"
            class="nav-item"
          >
            <router-link
              :to="{name:'agents-view-wallet-dashboard'}"
              class="nav-link py-4 flex items-center cursor-pointer"
              :activeClass="'active'"
            >
              <svg-file-text class="lucide w-4 h-4 mr-2"/>
              Кошелек
            </router-link>
          </li>
        </ul>
      </div>
    </div>

    <router-view
      v-if="agent"
      :agent="agent"
    />


  </div>
</template>

<script>

import ApiAgentService from "@/api/AgentService";
import TopBar from "@/components/Business/Navigation/TopBar";
import YoBreadcrumb from "@/components/_ui/YoBreadcrumb/YoBreadcrumb";
import YoBreadcrumbItem from "@/components/_ui/YoBreadcrumb/YoBreadcrumbItem";
import SvgPhone from "@/components/svg/SvgPhone";
import SvgMail from "@/components/svg/SvgMail";
import SvgProfile from "@/components/svg/SvgProfile";
import SvgSecurity from "@/components/svg/SvgSecurity";
import SvgFileText from "@/components/svg/SvgFileText";
import SvgDollar from "@/components/svg/SvgDollar";
import SvgMoreHorizontal from "@/components/svg/SvgMoreHorizontal";
import SvgLink from "@/components/svg/SvgLink";
import SvgUser from "@/components/svg/SvgUser";
import { phoneFilter } from "@/util/filters";
import UserStatisticsService from "@/api/Admin/UserStatisticsService";
import SvgAgentPremium from "@/components/svg/SvgAgentPremium";
import SvgAgentGold from "@/components/svg/SvgAgentGold";
import AgentPriorityStatusesEnum from "@/api/Enums/AgentPriorityStatusesEnum";
import AgentStatusesEnum from "@/api/Enums/AgentStatusesEnum";

export default {
  name: "Index",
  components: {
    SvgAgentGold,
    SvgAgentPremium,
    SvgUser,
    SvgLink,
    SvgMoreHorizontal,
    SvgDollar,
    SvgFileText, SvgSecurity, SvgProfile, SvgMail, SvgPhone, YoBreadcrumbItem, YoBreadcrumb, TopBar
  },
  data() {
    return {
      agent: null,
      showRateBlock: false,
      AgentPriorityStatusesEnum,
      statisticsBidCount: {
        total: 0,
        released: 0,
        work: 0,
      },
    };
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
  },
  async created() {
    await this.loadMainInfo();
    this.loadStatBidsCount();
  },

  methods: {
    async loadMainInfo() {
      const data = await ApiAgentService.getAgent(this.$route.params.id)
      if (data.status === 403) {
        this.$toast.error('Отсутствует доступ');
        this.$router.push({name: 'agents-index'})
        return;
      }
      if (data) {
        this.agent = {...data};
        this.originAgent = {...data};
      }
    },
    async loadStatBidsCount() {
      UserStatisticsService.getStatisticsBidCount(this.agent.userId)
        .then(result => {
          this.statisticsBidCount = result
        })
    },

    async getUserToken(agent) {
      ApiAgentService.getAgentToken(agent.id)
        .then(response => {
          this.$clipboard(window.location.origin + '/auth/token/' + response.hash)
          this.$toast.success('Ссылка скопирована!')
        })
    },

    statusesTitle(statusId) {
      const status = Object.values(AgentStatusesEnum).find(item => item.id === +statusId);
      return status === undefined ? 'Не определен' : status.title;
    },
  },
}
</script>

<style lang="scss" scoped>
.agent-priority-status {
  position: absolute;
  top: -25px;
  left: -10px;
  background-color: rgb(var(--color-darkmode-500, var(--color-gray-50)));
  border-color: rgb(var(--color-darkmode-500, var(--color-gray-300)));
  border-radius: 50%;
  width: 45px;
  height: 45px;
  display: flex;
  align-items: center;
  justify-content: center;
  box-shadow: 1px 1px 3px #00000040;
}
</style>

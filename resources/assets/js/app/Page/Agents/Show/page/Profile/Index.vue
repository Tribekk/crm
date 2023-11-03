<template>
  <div class="content-wrapper">
    <div class="grid grid-cols-12 gap-6 mt-5">
      <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col-reverse">

        <div v-if="upcomingBirthday" class="intro-y box p-5 mt-5 bg-primary text-white">
          <div class="flex items-center">
            <svg-cake class="lucide w-12 h-12 mr-2"/>
            <div v-if="todayBirthday" class="font-medium text-base text-slate-700 ml-3">
              У руководителя сегодня день рождения!
            </div>
            <div v-else class="font-medium text-base text-slate-700 ml-3">
              У руководителя скоро день рождения!
            </div>
          </div>
          <div class="mt-2 font-medium text-lg">
            {{ agent.birthDate | dayMonthFormat }}
          </div>
        </div>

        <div class="intro-y box mt-5 bg-primary-2">
          <div class="p-5">
            <router-link
              :to="{name:'agents-view-profile-basic'}"
              :activeClass="'box-active-menu-item'"
              class="flex items-center px-3 py-2 rounded-md dark:bg-darkmode-700 font-medium text-inherit"
            >
              <svg-profile class="lucide w-4 h-4 mr-2"/>
              Основные сведения
            </router-link>
            <router-link
              :to="{name:'agents-view-profile-documents'}"
              :activeClass="'box-active-menu-item'"
              class="flex items-center px-3 py-2 rounded-md dark:bg-darkmode-700 font-medium text-inherit"
            >
              <svg-file-text class="lucide w-4 h-4 mr-2"/>
              Документы
            </router-link>
            <router-link
              :to="{name:'agents-view-profile-additional'}"
              :activeClass="'box-active-menu-item'"
              class="flex items-center px-3 py-2 rounded-md dark:bg-darkmode-700 font-medium text-inherit"
            >
              <svg-short-info class="lucide w-4 h-4 mr-2"/>
              Дополнительные сведения
            </router-link>

          </div>
          <div class="p-5 border-t  dark:border-darkmode-400">
            <router-link
              :to="{name:'agents-view-profile-feature'}"
              :activeClass="'box-active-menu-item'"
              class="flex items-center px-3 rounded-md dark:bg-darkmode-700 font-medium text-inherit"
            >
              <svg-security class="lucide w-4 h-4 mr-2"/>
              Новый функционал
            </router-link>

          </div>
          <div class="p-5 border-t  flex">
            <div
              v-if="$store.getters['user/hasPermission']('users.delete')"
              @click="deleteUser()"
              class="flex items-center px-3 cursor-pointer text-red-700"
            >
              <svg-trash class="lucide w-4 h-4 mr-2"/>
              Удалить
            </div>
          </div>
        </div>

        <div class="intro-y box p-5 mt-5 bg-primary-2">
          <div class="flex items-center">
            Привилегия
          </div>
          <div class="mt-4 text-slate-700 dark:text-gray-200">
            <div class="input-group">
              <select
                v-model="agent.priorityStatus"
                :disabled="!$store.getters['user/hasPermission'](['agents.change-status'])"
                @change="updatePriorityStatus"
                class="form-select"
              >
                <option
                  v-for="status in getPriorityStatuses"
                  :key="status.id"
                  :value="status.id"
                >
                  {{ status.title }}
                </option>
              </select>
              <loader v-if="updatingPriorityStatus" background="true" height="30" width="30"/>
            </div>
          </div>
        </div>
        <div class="intro-y box p-5 mt-5 bg-primary-2">
          <div class="flex items-center">
            Статус агента
          </div>
          <div class="mt-4 text-slate-700 dark:text-gray-200">
            <div class="input-group">
              <select
                v-model="agent.status"
                :disabled="!$store.getters['user/hasPermission'](['agents.change-status'])"
                @change="updateStatus"
                class="form-select"
              >
                <option
                  v-for="status in getStatuses"
                  :key="status.id"
                  :value="status.id"
                >
                  {{ status.title }}
                </option>
              </select>
              <loader v-if="updatingStatus" background="true" height="30" width="30"/>
            </div>
          </div>
        </div>
        <div class="intro-y box p-5 mt-5 bg-primary-2">
          <div class="flex items-center">
            Активность агента
          </div>
          <div class="mt-4 text-slate-700 dark:text-gray-200">
            <div class="input-group">
              <select
                v-model="agent.activity"
                
                @change="updateActivity"
                class="form-select"
              >
                <option
                  v-for="activity in getActivities"
                  :key="activity.id"
                  :value="activity.id"
                >
                  {{ activity.title }}
                </option>
              </select>
              <loader v-if="updatingActivity" background="true" height="30" width="30"/>
            </div>
          </div>
        </div>

        <div class="intro-y box p-5 mt-5 bg-primary-2">
          <div class="flex items-center">
            Куратор
          </div>
          <div class="mt-4">
            <curator :agent="agent"/>
          </div>
        </div>
      </div>
      <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
        <router-view
          :agent="agent"
        />

      </div>
    </div>
  </div>
</template>

<script>
import SvgFileText from "@/components/svg/SvgFileText";
import SvgShortInfo from "@/components/svg/SvgShortInfo";
import Curator from "@/modules/Admin/Agents/Show/Curator";
import ApiAgentService from "@/api/AgentService";
import mixin from "../../mixin";
import AgentStatusesEnum from "@/api/Enums/AgentStatusesEnum";
import Loader from "@/components/_ui/Loaders/Loader/Loader";
import ApiUserService from "@/api/UserService";
import SvgProfile from "@/components/svg/SvgProfile";
import SvgSecurity from "@/components/svg/SvgSecurity";
import SvgTrash from "@/components/svg/SvgTrash";
import SvgCake from "@/components/svg/SvgCake";
import { differenceInDays, format, parseISO } from "date-fns";
import { ru } from "date-fns/locale";
import AgentPriorityStatusesEnum from "@/api/Enums/AgentPriorityStatusesEnum";
import AgentActivityEnum from "@/api/Enums/AgentActivityEnum";

export default {
  name: "Profile",
  mixins: [mixin],
  components: {
    SvgCake,
    SvgTrash,
    SvgSecurity,
    SvgProfile,
    Loader,
    Curator,
    SvgShortInfo,
    SvgFileText
  },
  props: {
    agent: {
      type: Object
    },
  },
  filters: {
    dayMonthFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'd LLLL', {locale: ru})
    },
  },
  data() {
    return {
      calendarStatistic: [],
      updatingStatus: false,
      updatingActivity: false,
      updatingPriorityStatus: false,
    };
  },
  computed: {
    getStatuses() {
      return Object.values(AgentStatusesEnum)
    },
    getActivities() {
      return Object.values(AgentActivityEnum)
    },
    getPriorityStatuses() {
      return Object.values(AgentPriorityStatusesEnum)
    },
    upcomingBirthday() {
      if (this.agent.birthDate) {
        let now = new Date();
        let birthDay = parseISO(this.agent.birthDate);
        birthDay.setFullYear(now.getFullYear());
        let diff = differenceInDays(birthDay, now);
        return diff >=0 && diff < 10;
      }
      return false;
    },
    todayBirthday() {
      if (this.agent.birthDate) {
        let now = new Date();
        let birthDay = parseISO(this.agent.birthDate);
        return birthDay.getDate() === now.getDate() && birthDay.getMonth() === now.getMonth();
      }
      return false;
    }
  },
  methods: {
    async updatePriorityStatus() {
      this.updatingPriorityStatus = true;
      ApiAgentService.updateAgentPriorityStatus(this.agent.id, this.agent.priorityStatus)
        .then(() => {
          this.$toast.success('Статус изменен');
        })
        .catch(() => {
          this.$toast.error('Возникла ошибка');
        })
        .finally(() => {
          this.updatingPriorityStatus = false;
        })
    },
    
    async updateStatus() {
      this.updatingStatus = true;
      ApiAgentService.updateAgentStatus(this.agent.id, this.agent.status)
        .then(() => {
          this.$toast.success('Статус изменен');
        })
        .catch(() => {
          this.$toast.error('Возникла ошибка');
        })
        .finally(() => {
          this.updatingStatus = false;
        })
    },
    
    async updateActivity() {
      this.updatingActivity = true;
      ApiAgentService.updateAgentActivity(this.agent.id, this.agent.activity)
        .then(() => {
          this.$toast.success('Признак активности изменен');
        })
        .catch(() => {
          this.$toast.error('Возникла ошибка');
        })
        .finally(() => {
          this.updatingActivity = false;
        })
    },

    async deleteUser() {
      if (!confirm('Удалить ' + this.agent.user.fio + '?')) {
        return;
      }
      await ApiUserService.delete(this.agent.user.id);
      this.$router.push({name: 'agents-index'})
    }
  }
}
</script>

<style scoped>

</style>

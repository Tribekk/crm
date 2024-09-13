<template>
  <div class="content">

    <div v-if="user" class="content-wrapper content_lg-width">
      <div class="intro-y box px-5 pt-5 mt-5">
        <div class="flex">
          <div
            class="flex flex-1 flex-col lg:flex-row border-b  pb-5 -mx-5">
            <div class="flex flex-1 px-5 items-center justify-center lg:justify-start">
              <div class="ml-5">
                <div class="truncate sm:whitespace-normal text-lg">
                  {{ user.fioStr }}
                  <div class="text-slate-500 dark:text-gray-400 text-sm">{{ getUserTypeName(user.type) }}</div>
                </div>
              </div>
            </div>
          </div>
          <div class="dropdown ml-auto">

            <v-dropdown :placement="'bottom-end'">
              <a class="dropdown-toggle w-5 h-5 block">
                <svg-more-vertical class="lucide w-5 h-5 text-slate-500 cursor-pointer"/>
              </a>
              <template #popper>
                <div class="dropdown-menu">
                  <div class="dropdown-content">
                    <div
                      v-if="$store.getters['user/hasPermission']('users.auth')"
                      @click.prevent="getUserToken"
                      class="dropdown-item cursor-pointer"
                    >
                      <svg-link class="lucide w-4 h-4 mr-2"/>
                      Ссылка для авторизации
                    </div>

                  </div>
                </div>

              </template>
            </v-dropdown>
          </div>
        </div>
        <ul class="nav nav-link-tabs flex-col sm:flex-row justify-center lg:justify-start text-center" role="tablist">
          <li class="nav-item">
            <router-link
              :to="{name:'employees-view-profile'}"
              :activeClass="'active'"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              <svg-profile class="lucide w-4 h-4 mr-2"/>
              Профиль
            </router-link>
          </li>
          <li
            v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key && ($store.getters['user/hasPermission']('users.permission-read') || $store.getters['user/hasPermission']('users.role-read'))"
            class="nav-item"
          >
            <router-link
              :to="{name:'employees-view-permissions'}"
              :activeClass="'active'"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              <svg-lock class="lucide mr-2 h-4 w-4"/>
              Права доступа
            </router-link>
          </li>
        </ul>
      </div>

      <template v-if="user">

        <router-view
          :user="user"
          @update="onUpdate"
        />

      </template>

    </div>
  </div>
</template>

<script>
import ApiUserService from "@/js/api/UserService";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import SvgLock from "@app/components/svg/SvgLock.vue";
import SvgMoreVertical from "@app/components/svg/SvgMoreVertical.vue";
import SvgProfile from "@app/components/svg/SvgProfile.vue";
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";

export default {
  name: "Index",
  components: {
    SvgLink,
    SvgUser,
    SvgProfile,
    SvgMoreVertical,
    SvgLock,
  },
  data() {
    return {
      user: null,
    };
  },
  created() {
    this.loadMainInfo();
  },
  computed: {
    userTypeEnum() {
      return UserTypeEnum;
    },
  },
  methods: {
    async loadMainInfo() {
      const data = await ApiUserService.getUser(this.$route.params.id)
      if (data) {
        this.user = {...data};
      }
    },
    getUserTypeName(slug) {
      return Object.values(UserTypeEnum).find(item => item.key === slug)?.title || '-';
    },
    async getUserToken() {
      ApiUserService.getUserToken(this.$route.params.id)
        .then(response => {
          this.$clipboard(window.location.origin + '/auth/token/' + response.hash)
          this.$toast.success('Ссылка скопирована!')
        })
    },
    onUpdate(user) {
      this.user = { ...user };
    },
  },
}
</script>

<style lang="scss" scoped>

</style>

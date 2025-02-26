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
                <i class="pi pi-ellipsis-v"/>
              </a>
              <template #popper>
                <div class="dropdown-menu">
                  <div class="dropdown-content">
                    <div
                      v-if="$store.getters['user/hasPermission']('user.auth')"
                      class="dropdown-item cursor-pointer"
                      @click.prevent="getUserToken"
                    >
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
              :activeClass="'active'"
              :to="{name:'users-profile'}"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              Профиль
            </router-link>
          </li>
          <li v-if="user.type === userTypeEnum.TYPE_AGENT.key" class="nav-item">
            <router-link
              :activeClass="'active'"
              :to="{name:'users-entity'}"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              Агент
            </router-link>
          </li>
          <li
            v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key"
            class="nav-item"
          >
            <router-link
              :activeClass="'active'"
              :to="{name:'users-employee'}"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              Сотрудник
            </router-link>
          </li>
          <li
            v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key"
            class="nav-item"
          >
            <router-link
              :activeClass="'active'"
              :to="{name:'users-permissions'}"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              Права доступа
            </router-link>
          </li>
          <li
            v-if="user.type === userTypeEnum.TYPE_EMPLOYEE.key"
            class="nav-item"
          >
            <router-link
              :activeClass="'active'"
              :to="{name:'user-mail'}"
              class="nav-link py-4 flex items-center cursor-pointer"
            >
              Почта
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

export default {
  name: "Index",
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
      ApiUserService.getUserToken(this.$route.params.id).then(response => {
        this.$clipboard(window.location.origin + '/auth/token/' + response.hash)
        this.$toast.success('Ссылка скопирована!')
      })
    },
    onUpdate(user) {
      this.user = {...user};
    },
  },
}
</script>


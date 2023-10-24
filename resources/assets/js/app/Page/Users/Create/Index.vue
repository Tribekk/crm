<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'users-index'}">Пользователи</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'users-create'}">Новый</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>
    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">Создание администратора</h2>
      </div>


        <div class="box">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <h2 class="font-medium text-base mr-auto">
              Основные сведения
            </h2>
            <div class="text-slate-500 text-xs mt-0.5">
              Информация о пользователе (ФИО, телефон, email и т.д.)
            </div>
          </div>
          <div class="p-5">
            <basic-info v-if="user" :user="user"/>
          </div>
        </div>

        <div class="box mt-6">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <h2 class="font-medium text-base mr-auto">
              Права доступа
            </h2>
            <div class="text-slate-500 text-xs mt-0.5">
              Роль пользователя и его права
            </div>
          </div>
          <div class="p-5">
            <admin-info v-if="user" :user="user"/>
          </div>
        </div>
        <div>
          <button @click="create" class="btn  _outline-secondary _sm-12">
            Создать
          </button>
        </div>
    </div>
  </div>
</template>

<script>
import UserTypeEnum from '@/js/api/Enums/UserTypeEnum';
import BasicInfo from "@/modules/Admin/Users/Create/BasicInfo";
import AdminInfo from "@/modules/Admin/Users/Create/AdminInfo";
import ApiUserService from "@/js/api/UserService";

export default {
  name: "Index",
  components: {AdminInfo, BasicInfo},
  data() {
    return {
      user: {
        roles: [],
        permissions: [],
      },
      token: null
    };
  },
  created() {
  },
  computed: {
    userTypeEnum() {
      return UserTypeEnum;
    }
  },
  methods: {
    async create() {
      const data = await ApiUserService.create(this.user);
      if (data) {
        if (data.id) {
          this.$toast.success('Пользователь создан')
          this.$router.push({name: 'users-view', params: {id: data.id}})
        }
      }
    }
  },
}
</script>

<style scoped>

</style>

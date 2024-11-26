<template>
  <div class="w-100">
    <div class="row">
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="position">CRM API</label>
        </div>
      </div>
      <div class="gap-2 mt-4">
        <template v-if="!api.createdAt">
          <div class="alert alert-secondary">
            Нет доступа к API
          </div>
          <div>
            <button @click="createApiAccess" type="button" class="btn btn-primary">
              Предоставить доступ
            </button>
          </div>
        </template>
        <template v-else>
          <div v-if="api.token" class="alert alert-success">
            Доступ предоставлен. Ключ доступа:
            <b
              class="text-decoration cursor-pointer"
              v-tooltip="{content:'Скопировать ключ'}"
              v-clipboard="() => api.token"
              v-clipboard:success="()=>{$toast.success('Ключ скопирован')}"
            >
              {{ api.token }}
            </b>.
            <br>Внимание! Скопируйте и сохраните ключ. Вы не сможете увидеть его в дальнейшем
          </div>
          <div v-else-if="!api.expiresAt" class="alert alert-secondary">
            Предоставлен бессрочный доступ
          </div>
          <div v-else class="alert alert-secondary">
            Предоставлен до {{ api.expiresAt | dateFormat}}
          </div>
          <div class="text-right">
            <button @click="createApiAccess" type="button" class="btn btn-primary mr-2">
              Перегенерировать ключ доступа
            </button>
            <button @click="deleteApiAccess" type="button" class="btn btn-primary">
              Удалить доступ
            </button>
          </div>
        </template>
      </div>
    </div>
  </div>
</template>
<script>
import ApiUserService from "@/js/api/UserService";

export default {
  name: "IntegrationSetting",
  props: {
    user: {
      required: true
    }
  },
  computed: {

  },
  data() {
    return {
      api: {
        createdAt: null,
        expiresAt: null,
        token: null,
      }
    }
  },
  created() {
    this.load(this.user.id)
  },
  methods: {
    async load() {
      const response = await ApiUserService.getUserApiAccess(this.user.id);
      if (!response) {
        return;
      }
      this.api = { ...response };
    },
    async createApiAccess() {
      const response = await ApiUserService.createUserApiAccess(this.user.id);
      this.api = { ...response };
      this.$toast.success('Доступ предоставлен');
    },
    async deleteApiAccess() {
      await ApiUserService.deleteUserApiAccess(this.user.id);
      this.$toast.success('Доступ отозван');
      this.api = {
        createdAt: null,
        expiresAt: null,
        token: null,
      };
    },
  },
}
</script>

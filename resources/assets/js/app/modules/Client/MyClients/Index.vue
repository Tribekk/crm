<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">
            Главная
          </yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'my-clients-index'}">
            Мои клиенты
          </yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>
    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Мои клиенты
        </h2>
        <div class="content-head_actions">
          <router-link
            :to="{name: 'my-clients-create'}"
            @click="$refs.modalAddSubUser.show()"
            class="btn btn-primary _hide_sm_text"
          >
            <svg-user-plus class="lucide w-4 h-4 mr-2"/>
            Добавить
          </router-link>
        </div>
      </div>
      <table class="table max-md:table-adaptive">
        <thead>
        <tr>
          <th class="w-16">ИНН</th>
          <th class="w-16">Тип</th>
          <th>Наименование</th>
          <th class="w-16">Статус</th>
          <th class="w-16"></th>
        </tr>
        </thead>
        <tbody>
        <tr
          v-for="client in clients"
          :key="client.uuid"
        >
          <td>
            {{ client.inn }}
          </td>
          <td>
            {{ getType(client) }}
          </td>
          <td>
            {{ client.full_name }}
          </td>
          <td>
            {{ getStatus(client) }}
          </td>
          <td class="table-action-cell">
            <router-link
              v-if="editingEnable(client)"
              :to="{name:'my-clients-edit', query: { uuid: client.uuid }}"
              class="btn btn-outline-secondary py-1"
            >
              Редактировать
            </router-link>
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>

import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import ApiMyClientsService from "@/js/api/MyClientsService";

export default {
  name: 'Index',

  components: {SvgUserPlus},

  data() {
    return {
      clients: [],
    }
  },

  created() {
    this.load()
  },

  methods: {
    async load() {
      this.$loader.show();
      this.clients = await ApiMyClientsService.index()
      this.$loader.hide();
    },
    editingEnable(client) {
      return !client?.is_send_to_digital_face
    },
    getStatus(client) {
      return this.editingEnable(client) ? 'Черновик': 'Отправлен'
    },
    getType(client) {
      return client.type === 'IP' ? 'ИП': 'ЮЛ'
    }
  }

};
</script>

<style lang="scss" scoped>
  .table-action-cell {
    padding: 0.25rem 0.5rem;
  }
</style>

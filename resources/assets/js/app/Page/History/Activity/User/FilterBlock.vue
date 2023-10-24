<template>
  <div class="list-filter">
    <div class="flex flex-wrap gap-3">

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.causerId || filter.causerFio}">
          Пользователь
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.causerId"
                  class="form-control mt-2"
                  type="text"
                  autocomplete="off"
                  placeholder="ID"
                >
              </div>
              <div class="form-group">
                <input
                  v-model="filter.causerFio"
                  class="form-control mt-2"
                  type="text"
                  autocomplete="off"
                  placeholder="ФИО"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.subjectId || filter.subjectType}">
          Цель
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.subjectId"
                  class="form-control mt-2"
                  type="text"
                  autocomplete="off"
                  placeholder="ID"
                >
              </div>
              <div class="form-group">
                <input
                  v-model="filter.subjectType"
                  class="form-control mt-2"
                  type="text"
                  autocomplete="off"
                  placeholder="Тип"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.events.length > 0}">
          Действие
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllEvents" @change="selectAll" type="checkbox" id="statusAll">
                    <label for="statusAll">Выбрать все</label>
                  </div>
                </div>
                <div v-for="event in events" :key="'event-'+event.key" class="form-group">
                  <input v-model="filter.events" :id="'event-'+event.key" type="checkbox" :value="event.key">
                  <label :for="'event-'+event.key">{{ event.title }}</label>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

    </div>

    <div class="flex flex-wrap gap-3 mt-3">
      <div v-if="issetFilter" @click="resetFilter" class="filter-button filter-button-reset">
        Сбросить
      </div>
    </div>
  </div>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterBlock",
  components: {SvgArrowDown},
  props: {
    filter: {
      required: true,
      type: Object,
      events: Object,
    }
  },
  data() {
    return {
      events: [
        {
          'title': 'Редактирование учетной записи',
          'key': 'edit-user',
        },
        {
          'title': 'Получение ссылки на авторизацию',
          'key': 'users-auth-link',
        },
        {
          'title': 'Генерация актов',
          'key': 'generate-acts',
        },
        {
          'title': 'Редактирование заявки',
          'key': 'edit-bid',
        },
        {
          'title': 'Создание заявки',
          'key': 'created-bid',
        },
        {
          'title': 'Обновление акта',
          'key': 'update-act',
        },
        {
          'title': 'Блокировка пользователя',
          'key': 'blocked-user',
        },
        {
          'title': 'Разблокировка пользователя',
          'key': 'unblocked-user',
        },
        {
          'title': 'Смена статуса агента',
          'key': 'change-status-agent',
        },
        {
          'title': 'Скрытие актов',
          'key': 'hide-month-acts',
        },
        {
          'title': 'Изменение статуса оплаты акта',
          'key': 'payment-status-act',
        },
        {
          'title': 'Генерация акта',
          'key': 'generation-act',
        },
        {
          'title': 'Перегенерация акта',
          'key': 'refresh-act',
        },
        {
          'title': 'Подписание акта контр-агентом',
          'key': 'signing-of-act-by-employee',
        },
        {
          'title': 'Подписание акта администратором',
          'key': 'signing-of-act-by-admin',
        },
      ]
    }
  },
  computed: {
    issetFilter() {
      return this.filter.causerId ||
        this.filter.causerFio ||
        this.filter.subjectId ||
        this.filter.subjectType ||
        this.filter.description;
    },
    selectedAllEvents() {
      return this.filter.events.length === this.events.length
    },
  },
  methods: {
    resetFilter() {
      this.filter.causerId = null;
      this.filter.causerFio = null;
      this.filter.subjectId = null;
      this.filter.subjectType = null;
      this.filter.description = null;
    },

    selectAll() {
      let isSelectedAll = this.filter.events.length === this.events.length;
      if (!isSelectedAll) {
        this.filter.events = this.events.map(item => item.key);
        return
      }
      this.filter.events = [];
    },
  }
}
</script>

<style lang="scss" scoped>

</style>

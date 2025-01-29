<template>
  <div class="list-filter">
    <div class="flex flex-wrap gap-3">

      <v-dropdown>
        <div :class="{'_active-filter':filter.causerId || filter.causerFio}" class="filter-button filter-tag">
          Пользователь
          <i class="pi pi-angle-down ml-2"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.causerId"
                  autocomplete="off"
                  class="form-control mt-2"
                  placeholder="ID"
                  type="text"
                >
              </div>
              <div class="form-group">
                <input
                  v-model="filter.causerFio"
                  autocomplete="off"
                  class="form-control mt-2"
                  placeholder="ФИО"
                  type="text"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div :class="{'_active-filter':filter.subjectId || filter.subjectType}" class="filter-button filter-tag">
          Цель
          <i class="pi pi-angle-down ml-2"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="form-group">
                <input
                  v-model="filter.subjectId"
                  autocomplete="off"
                  class="form-control mt-2"
                  placeholder="ID"
                  type="text"
                >
              </div>
              <div class="form-group">
                <input
                  v-model="filter.subjectType"
                  autocomplete="off"
                  class="form-control mt-2"
                  placeholder="Тип"
                  type="text"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div :class="{'_active-filter':filter.events.length > 0}" class="filter-button filter-tag">
          Действие
          <i class="pi pi-angle-down ml-2"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input id="statusAll" :checked="selectedAllEvents" type="checkbox" @change="selectAll">
                    <label for="statusAll">Выбрать все</label>
                  </div>
                </div>
                <div v-for="event in events" :key="'event-'+event.key" class="form-group">
                  <input :id="'event-'+event.key" v-model="filter.events" :value="event.key" type="checkbox">
                  <label :for="'event-'+event.key">{{ event.title }}</label>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

    </div>

    <div class="flex flex-wrap gap-3 mt-3">
      <div v-if="issetFilter" class="filter-button filter-button-reset" @click="resetFilter">
        Сбросить
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: "FilterBlock",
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

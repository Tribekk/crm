<template>
  <modal ref="modalActivity" size="full">
    <template v-slot:title>
      История
    </template>

    <template v-slot:body>
      <table class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
        <tr>
          <th>Пользователь</th>
          <th>Действие</th>
          <th>Дата</th>
          <th>Цель</th>
          <th>ID цели</th>
          <th>Изменения</th>
        </tr>
        </thead>
        <tbody>
        <template
          v-for="log in logs"
        >
          <tr :key="log.id">
            <td data-col-name="causer">
              <div>
                {{ log.causer ? log.causer.fio : '-' }}
              </div>
              <small>
                IP: {{ log.ip || '-' }}
              </small>
            </td>
            <td data-col-name="description">
              {{ log.description }}
            </td>
            <td data-col-name="created-at">{{ log.createdAt | dateFormat }}</td>
            <td data-col-name="subject_type">{{ log.subjectTypeTitle }}</td>
            <td data-col-name="subject_id">{{ log.subjectId }}</td>
            <td v-if="log.properties && log.properties.length > 0" data-col-name="properties">
              <button @click="$set(log,'showInfo', !log.showInfo)" class="btn  btn-primary">
                Изменения
              </button>
            </td>
            <td v-else>
            </td>
          </tr>
          <tr v-if="log.properties && log.showInfo" :key="log.id">
            <td colspan="6">
              <table class="table table-report">
                <thead>
                <tr>
                  <th>Поле</th>
                  <th>Было</th>
                  <th>Стало</th>
                </tr>
                </thead>
                <tbody>

                <template
                  v-for="(field,key) in log.properties"
                >
                  <tr :key="key" class="cursor-pointer">
                    <td>
                      {{ field.title }}
                    </td>
                    <td>
                      <div>
                        {{ field.oldValue || '-' }}
                      </div>
                    </td>
                    <td>
                      <div>
                        {{ field.newValue || '-' }}
                      </div>
                    </td>

                  </tr>
                </template>
                </tbody>
              </table>
            </td>
          </tr>
        </template>
        </tbody>
      </table>

      <template v-if="loading">
        <line-loader/>
      </template>
      <template v-if="!loading && logs.length === 0">
        <yo-table-result-not-found/>
      </template>

      <yo-pagination
        v-if="logs.length !== 0"
        v-model="page"
        :pageCount="pagination.lastPage"
      />
    </template>
  </modal>
</template>

<script>
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import { format, parseISO } from "date-fns";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import { priceFilter } from "@app/util/filters";
import ApiLogActivityUserService from "@/js/api/LogActivityUserService";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";

export default {
  name: "ActivityHistoryModal",
  components: {Modal, YoPagination, YoTableResultNotFound, LineLoader},
  data() {
    return {
      logs: [],
      loading: false,
      filter: {
        subjectId: null,
        subjectType: null,
      },
      page: 1,
      itemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      filter_delay: 500,
      /** Таймер для отложенного поиска */
      searchTimer: null,
      /** Флаг блокировки отслеживания изменений */
      blockWatcher: false,
      changes: null,
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    dateFormat(v) {
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  methods: {
    show(id, type) {
      this.filter.subjectId = id;
      this.filter.subjectType = type;
      this.loadLogs();
      this.$refs.modalActivity.show()
    },

    async loadLogs() {
      this.loading = true;
      const result = await ApiLogActivityUserService.getList(
        {
          page: this.page,
          itemsPerPage: this.itemsPerPage,
          filter: this.filter,
          sort: this.sort,
        }
      )
      if (result) {
        this.logs = result.items;
        this.itemsPerPage = result.itemsPerPage;
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
    },

  },
}
</script>

<style lang="scss" scoped>

.table.table-bid-logs {
  tbody {
    tr {
      cursor: pointer;

      td[data-col-name="id"]:before {
        content: 'ID';
      }

      td[data-col-name="bank"]:before {
        content: 'Банк';
      }

      td[data-col-name="created-at"]:before {
        content: 'Дата подачи';
      }

      td[data-col-name="bid-type"]:before {
        content: 'Тип заявки';
      }

      td[data-col-name="user-fio"]:before {
        content: 'Пользователь';
      }

      td[data-col-name="status"]:before {
        content: 'Текущий статус';
      }
    }

  }
}

@media (max-width: 1200px) {
  .table-bid-logs {
    tr {
      td[data-col-name="id"] {
        flex-basis: 50%;
        order: 1;
      }

      td[data-col-name="bank"] {
        flex-basis: 50%;
        order: 2;
      }

      td[data-col-name="created-at"] {
        order: 3;
        flex-basis: 50%;
      }

      td[data-col-name="status"] {
        order: 4;
        flex-basis: 50%;
      }

      td[data-col-name="bid-type"] {
        order: 5;
        flex-basis: 100%;
      }

      td[data-col-name="user-fio"] {
        order: 7;
      }
    }
  }
}

</style>

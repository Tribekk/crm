<template>
  <div class="mt-12">
    <div class="index-block-wrapper">
      <div class="index-block-title">
        Выданные заявки
      </div>
    </div>
    <div v-if="lazyLoading || !loading">
      <table class="table table-report max-md:table-adaptive">
        <tbody>
          <tr v-for="bid in items" :key="bid.id">
            <td>
              <active-bid-item
                :bid="bid"
                data-col-name="number"
              />
            </td>
          </tr>
        </tbody>
      </table>
    </div>
    <div v-if="!loading && items.length === 0" class="index-bids-not-found result-not-found">
      Пока отсутствуют
      <img class="result-not-found__image" src="../../../../../images/icons/empty-box.png">
    </div>
    <line-loader v-if="lazyLoading || loading"/>
    <div v-if="pagination.lastPage !== 1" class="flex flex-col sm:flex-row justify-space-between">
      <yo-pagination
        v-if="items.length !== 0"
        v-model="page"
        :pageCount="pagination.lastPage"
        :arrowFormat="true"
      />
    </div>
  </div>
</template>

<script>
import ApiStatisticsService from "@/js/api/StatisticsService";
import {priceFilter} from "@app/util/filters";
import ActiveBidItem from "@app/Page/Index/components/ActiveBidItem.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import tableFilterMixin from "@app/mixins/table-filter";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: "ActiveBids",
  components: {LineLoader, YoPagination, ActiveBidItem},
  mixins: [tableFilterMixin],
  data() {
    return {
      itemsPerPage: 6
    }
  },
  async created() {
    await this.loadItems()
  },
  methods: {
    async loadItems() {
      this.loading = true;
      await ApiStatisticsService.getLastReleasedBids({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
      }).then(result => {
        if (!this.lazyLoading) {
          this.items = result.data;
        } else {
          this.items.push(...result.data);
        }
        this.pagination = {
          total: result.total,
          lastPage: result.last_page,
        }
      }).finally(() => {
        this.loading = false;
        this.lazyLoading = false;
      });
    },
  }
}
</script>

<style scoped lang="scss">

.table {
  tbody {
    tr {
      cursor: pointer;

      td[data-col-name="kv"]:before {
        content: 'Кв Агента';
      }

      td[data-col-name="commission"]:before {
        content: 'Ставка банка';
      }

      td[data-col-name="status"]:before {
        content: 'Статус';
      }
    }

  }
}

td {
  text-align: start;
}

th {
  font-size: 12px;
  line-height: 140%;
  color: #66717E;
}

@media (max-width: 1200px) {
  .table {
    tbody {
      td {
        border-bottom: 1px solid var(--color-gray-150);
        padding: 10px !important;
      }

      tr {
        td[data-col-name="kv"] {
          flex-basis: 50%;
        }

        td[data-col-name="commission"] {
          flex-basis: 50%;
        }

        td[data-col-name="status"] {
          text-align: start;
        }
      }
    }
  }
}

</style>

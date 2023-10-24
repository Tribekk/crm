<template>
  <div class="mt-12">
    <div class="index-block-wrapper">
      <div class="index-block-title">
        Выданные заявки
      </div>

    </div>
    <div v-if="lazyLoading || !loading">
      <table class="table table-report max-md:table-adaptive">
        <thead>
        <tr>
          <th>Номер заявки и клиент</th>
          <th>Кв Агента</th>
          <th>Ставка банка</th>
        </tr>
        </thead>
        <tbody>

        <tr v-for="bid in items" :key="bid.id">
          <td>
            <active-bid-item
              :key="bid.id"
              :bid="bid"
              data-col-name="number"
            />
          </td>
          <td class="column-rate" data-col-name="kv">
            <div class="kv">
              <div v-if="bid.final_reward_percent">{{ bid.final_reward_percent | priceFormat }}%</div>
              <div class="ml">{{ bid.final_reward | priceFormat }} ₽</div>
            </div>
          </td>
          <td class="column-commission" data-col-name="commission">
            {{ bid.tariff_value | priceFormat }} {{ isCurrency(bid.tariff_type) }}
          </td>
        </tr>
        </tbody>
      </table>
    </div>
    <div v-if="!loading && items.length === 0" class="index-bids-not-found result-not-found">
      Пока отсутствуют
      <img class="result-not-found__image" src="@/images/icons/empty-box.png">
    </div>
    <line-loader v-if="lazyLoading || loading"/>
    <div class="flex flex-col sm:flex-row justify-space-between">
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
import {getBidStatusesTitle} from "@/js/api/Enums/BidStatusesEnum";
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
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
  },
  async created() {
    this.loading = true;
    await this.loadItems()
  },
  methods: {
    getBidStatusesTitle,
    async loadItems() {
      await ApiStatisticsService.getLatestReleasedBids(
        {
          page: this.page,
          itemsPerPage: this.itemsPerPage,
          filter: this.filter,
          sort: this.sort,
        }
      ).then(result => {
        if (!this.lazyLoading) {
          this.items = result.items
        } else {
          this.items.push(...result.items)
        }
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        }
      })
        .finally(() => {
          this.loading = false;
          this.lazyLoading = false;
        });
    },
    isCurrency(type) {
      if (type === 'PPY' || type === 'PPA') {
        return '%';
      }
      return '₽';
    }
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

<template>
  <div class="content">
    <div class="page-head-card">
      <return-route route="broker-winners"/>
      <h1 class="dashboard-title">
        Победа по закупке № {{ winnerNumber }}
        <span
          v-if="!!winner.link"
          v-tooltip="'Перейти к закупке'"
          class="ml-2 text-success text-decoration-underline cursor-pointer"
          @click.prevent="toWinner(winner)"
        >
          <i class="pi pi-link"/>
        </span>
      </h1>
    </div>
    <div>
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12">
          <div class="box">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Закупка №{{ winner.purchase_number ?? '-' }}
              </h2>
            </div>
            <div class="p-5">
              <div>
                <div class="flex gap-4 mb-2">
                  <div class="flex flex-column gap-1 mt-2">
                    <div class="tag tag_bg-success">{{ winner.bidding_law | fzFormat }}</div>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <b>{{ winner.purchase_name ?? '' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Дата протокола</small>
                    <b>{{ winner.protokol_date | dateFormat }}</b>
                  </div>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <small>Регион</small>
                  <b>{{ winner.purchase_region ?? '-' }}</b>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Дата публикации</small>
                    <b>{{ winner.publish_date | dateFormat }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ОКПД2</small>
                    <b>{{ winner.mainokpd2 ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Начальная цена, руб.</small>
                    <b>{{ winner.start_price | priceFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Сумма гарантии</small>
                    <b>{{ winner.guarantee | priceFilter }}</b>
                  </div>
                </div>
              </div>
            </div>
          </div>
          <div class="text-right mt-4">
            <button class="btn btn-success" @click="toCreateBid">
              Создать заявку <i class="pi pi-plus-circle ml-2"></i>
            </button>
          </div>
          <div class="box mt-4">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Победитель
              </h2>
            </div>
            <div class="p-5">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Полное наименование</small>
                    <b>{{ winner.full_name ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Краткое наименование</small>
                    <b>{{ winner.short_name ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ИНН</small>
                    <b>{{ winner.inn ?? '-' }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>КПП</small>
                    <b>{{ winner.kpp ?? '-' }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ОГРН</small>
                    <b>{{ winner.ogrn ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Адрес</small>
                    <b>{{ winner.address ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <small>Регион</small>
                  <b>{{ winner.region_name ?? '-' }}</b>
                </div>
                <div class="text-right">
                  <router-link
                    v-tooltip="'Перейти в карточку компании'"
                    :to="{name: 'broker-company', params: {id: winner.company_id}}"
                    class="btn btn-success cursor-pointer"
                    tag="button"
                  >
                    Подробнее
                  </router-link>
                </div>
              </div>
            </div>
          </div>
          <div class="box mt-4">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Заказчик
              </h2>
            </div>
            <div class="p-5">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Полное наименование</small>
                    <b>{{ winner.customer_full_name ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Краткое наименование</small>
                    <b>{{ winner.customer_short_name ?? winner.customer_full_name ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ИНН</small>
                    <b>{{ winner.customer_inn ?? '-' }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>КПП</small>
                    <b>{{ winner.customer_kpp ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Адрес</small>
                    <b>{{ winner.customer_address ?? '-' }}</b>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@/js/api/filters/filters";
import BrokerWinnerService from "@/js/api/Broker/WinnerService";
import ReturnRoute from "@app/components/ReturnRoute.vue";

export default {
  name: 'Winner',
  components: {
    ReturnRoute

  },
  data() {
    return {
      winner: {},
    };
  },
  computed: {
    winnerId() {
      return this.$route.params.id;
    },
    winnerNumber() {
      return this.winner.purchase_number ?? '-';
    },
  },
  created() {
    this.getWinner();
  },
  methods: {
    toWinner() {
      window.open(this.winner.link, '_blank');
    },
    async getWinner() {
      this.loading = true;
      const result = await BrokerWinnerService.get(this.winnerId).catch(error => this.$toast.error(error));
      this.winner = {...result};
      this.loading = false;
    },
    toCreateBid() {
      this.$router.push({
        name: 'create-bid-bg-classic',
        query: {
          principalInn: this.winner.inn,
          purchase: this.winner.purchase_number,
        },
      });
    },
    toCompany(winner) {
      this.$router.push({name: 'broker-company', params: {id: this.winner.company_id}});
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
    fzFormat(v) {
      if (!v) return '-'
      switch (v) {
        case 223:
          return '223-ФЗ';
        case 1:
        case 44:
          return '44-ФЗ';
        case 615:
          return '615-ФЗ';
        default:
          return '-';
      }
    },
  },
};
</script>

<style lang="scss" scoped>
.dashboard-title {
  text-align: left;
  margin: 0;
  padding: 0;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 26px;
  line-height: 40px;
  letter-spacing: -0.3px;
}
</style>

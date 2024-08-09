<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-welcome'}">ЕИС Закупки</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-winners'}">Победители</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'broker-winner', params: { id: winnerId }}">{{
              winnerNumber
            }}
          </yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper content_lg-width">
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12">
          <div class="box">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Закупка №{{ winner.purchase_number ?? '-' }}
              </h2>
            </div>
            <div class="p-5">
              <div class="flex gap-4">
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
                </div>
                <div>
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
          </div>
          <div class="text-right mt-4">
            <button class="btn btn-primary" @click="createBid">
              Создать заявку на БГ
            </button>
          </div>
          <div class="box mt-4">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Победитель
              </h2>
            </div>
            <div class="p-5">
              <div class="flex gap-4">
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
                  <div class="flex flex-column gap-1 mt-2">
                    <router-link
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
          </div>
          <div class="box mt-4">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-medium text-base mr-auto">
                Заказчик
              </h2>
            </div>
            <div class="p-5">
              <div class="flex gap-4">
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
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@/util/filters";
import BrokerWinnerService from "@/api/Broker/WinnerService";

export default {
  name: 'Winner',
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
    async getWinner() {
      this.loading = true;
      const result = await BrokerWinnerService.get(this.winnerId).catch(error => this.$toast.error(error));
      this.winner = {...result};
      console.log(this.winner);
      this.loading = false;
    },
    createBid() {
      this.$router.push({
        name: 'create-bid',
        query: {
          principalInn: this.winner.inn,
          purchase: this.winner.purchase_number,
        },
      });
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


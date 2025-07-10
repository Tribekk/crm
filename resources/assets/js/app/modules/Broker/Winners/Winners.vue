<template>
  <div class="content">
    <div class="content-wrapper">
      <smart-filter
        :disabled="loading"
        :list="filterList"
        name="broker.winners"
        @change="filterChange"
      />
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="intro-y col-span-12 text-right">
            <span v-tooltip="{content: 'Скачать список победителей'}">
              <a
                :href="$server.downloadUrl('/api/broker/winners/excel?'+ stringifyFilter)"
                class="text-inherit btn btn-sm"
                target="_blank"
              >
                Выгрузить в Excel
              </a>
            </span>
        </div>
      </div>
      <div>
        <table class="table table-report max-md:table-adaptive table-winners">
          <thead>
          <tr>
            <th class="pointer" @click="sortByKey('winner_inn')">
              <div class="flex items-center">
                Победитель
                <i :class="getSortClass('winner_inn')"></i>
              </div>
            </th>
            <th class="pointer" @click="sortByKey('purchase_number')">
              <div class="flex items-center">
                Закупка
                <i :class="getSortClass('purchase_number')"></i>
              </div>
            </th>
            <th class="pointer" @click="sortByKey('customer_inn')">
              <div class="flex items-center">
                Заказчик
                <i :class="getSortClass('customer_inn')"></i>
              </div>
            </th>
            <th class="pointer" @click="sortByKey('sum')">
              <div class="flex items-center">
                Сумма гарантии, руб.
                <i :class="getSortClass('sum')"></i>
              </div>
            </th>
            <th class="pointer" @click="sortByKey('protokol_date')">
              <div class="flex items-center">
                Дата протокола
                <i :class="getSortClass('protokol_date')"></i>
              </div>
            </th>
            <th></th>
          </tr>
          </thead>
          <tbody v-if="!loading">
          <router-link
            v-for="(winner, i) in winners"
            :key="i"
            :to="{name: 'broker-winner', params: { id: winner.id }}"
            class="navigation_item cursor-pointer"
            tag="tr"
          >
            <td data-col-name="winner-principal">
              <div>
                {{ winner | winnerNameFilter }}
                <i
                  v-if="!!winner.company_id"
                  v-tooltip="'Перейти в карточку компании'"
                  class="pi pi-sign-in text-black text-sm mx-1 cursor-pointer text-success"
                  @click.prevent="toCompany(winner)"
                ></i>
              </div>
              <div class="mt-2">
                <small class="text-gray-500 mr-2 vertical-align-middle">ИНН</small>
                <span class="inline-block vertical-align-middle">{{ winner.inn }}</span>
                <span
                  v-if="winner.inn"
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                  @click.prevent
                >
                  <i
                    v-clipboard="() => winner.inn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    v-tooltip="{content: 'Копировать'}"
                    class="pi pi-copy text-gray-400 cursor-pointer"
                  />
                </span>
              </div>
              <div v-if="winner.ogrn" class="mt-2">
                <small class="text-gray-500 mr-2 vertical-align-middle">ОГРН</small>
                <span class="inline-block vertical-align-middle">{{ winner.ogrn }}</span>
                <span
                  v-if="winner.ogrn"
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                  @click.prevent
                >
                  <i
                    v-clipboard="() => winner.ogrn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    v-tooltip="{content: 'Копировать'}"
                    class="pi pi-copy text-gray-400 cursor-pointer"
                  />
                </span>
              </div>
              <div class="inline-block mt-2" v-html="statusFormat(winner)"></div>
            </td>
            <td data-col-name="winner-purchase">
              <div>
                <span
                  v-if="!!winner.link"
                  v-tooltip="'Перейти к закупке'"
                  class="text-success text-decoration-underline"
                  @click.prevent="toWinner(winner)"
                >
                  {{ winner.purchase_number }}
                </span>
                <span v-else>
                  {{ winner.purchase_number }}
                </span>
                <span
                  class="text-gray-500 ml-1 pt-1 hidden sm:inline-block sm:vertical-align-middle"
                  @click.prevent
                >
                  <i
                    v-clipboard="() => winner.purchase_number"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    v-tooltip="{content: 'Копировать'}"
                    class="pi pi-copy text-gray-400 cursor-pointer"
                  />
                </span>
              </div>
              <div class="mt-2">
                <small class="text-gray-500 mr-2 vertical-align-middle">НМЦК</small>
                <small class="inline-block vertical-align-middle">{{ winner.start_price | priceFilter }} руб.</small>
              </div>
              <div class="mt-2">
                <small class="inline-block vertical-align-middle"><b>{{ winner.bidding_law | fzFormat }}</b></small>
              </div>
            </td>
            <td data-col-name="winner-beneficiary">
              <div>
                {{ winner.customer_short_name }}
              </div>
              <div class="mt-2">
                <small class="text-gray-500 mr-2 vertical-align-middle">ИНН</small>
                <span class="inline-block vertical-align-middle">{{ winner.customer_inn }}</span>
                <span
                  v-if="winner.customer_inn"
                  class="text-gray-500 ml-1 inline-block vertical-align-middle"
                  @click.prevent
                >
                  <i
                    v-clipboard="() => winner.customer_inn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                    v-tooltip="{content: 'Копировать'}"
                    class="pi pi-copy text-gray-400 cursor-pointer"
                  />
                </span>
              </div>
            </td>
            <td data-col-name="winner-price">
              {{ winner.sum | priceFilter }}
            </td>
            <td data-col-name="winner-date">
              {{ winner.protokol_date | dateFormat }}
            </td>
            <td data-col-name="winner-date">
              <button
                v-if="!!winner.inn && !!winner.purchase_number && hasBoards"
                v-tooltip="'Создать сделку'"
                class="btn btn-primary btn-sm"
                @click.prevent="createDeal(winner)"
              >
                <i class="pi pi-plus-circle"></i>
              </button>
            </td>
          </router-link>
          </tbody>
        </table>
        <line-loader v-if="loading"/>
      </div>
    </div>
    <template v-if="!loading">
      <div v-if="winners.length !== 0" class="content-wrapper">
        <div class="flex flex-col sm:flex-row items-center justify-space-between">
          <div>
            <yo-cursor-pagination :next="next" :previous="previous" @input="cursorChange"/>
          </div>
          <yo-number-items-per-page
            v-model="perPage"
            class="mt-2"
            @input="perPageChange"
          />
        </div>
      </div>
      <div v-else class="alert alert-secondary">
        Не найдено ни одного победителя для заданных параметров фильтрации.
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import BrokerWinnerService from "@/js/api/Broker/WinnerService";
import {priceFilter} from "@/js/api/filters/filters";
import qs from "qs";
import SmartFilter from "@app/components/_ui/SmartFilter/SmartFilter.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoCursorPagination from "@app/components/_ui/YoPagination/YoCursorPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import {mapGetters} from "vuex";
import {DealProductType} from "@app/modules/CRM/Enum/EnumList";
import {integerStorage, objectStorage, remember, storage} from "@/js/api/utils/storage";
import _ from "lodash";

export default {
  name: 'Winners',
  components: {
    YoNumberItemsPerPage,
    YoCursorPagination,
    LineLoader,
    SmartFilter

  },
  data() {
    return {
      loading: false,
      winners: [],
      filter: [],
      sort: {
        order_by: 'protokol_date',
        direction: 'desc',
      },
      next: null,
      previous: null,
      cursor: null,
      perPage: 50,
      filterList: {
        inn: {label: 'ИНН победителя', value: 'inn'},
        name: {label: 'Наименование победителя', value: 'name'},
        statuses: {
          label: 'Статусы',
          value: 'statuses',
          type: 'multiselect',
          options: [
            {label: 'Действующая', value: 0},
            {label: 'В процессе реорганизации', value: 1},
            {label: 'В процессе ликвидации', value: 2},
            {label: 'В процессе банкротства', value: 3},
            {label: 'Ликвидированная', value: 4}
          ],
        },
        date_reg_from: {
          label: 'Дата регистрации победителя, с',
          value: 'date_reg_from',
          type: 'date',
        },
        date_reg_to: {
          label: 'Дата регистрации победителя, по',
          value: 'date_reg_to',
          type: 'date',
        },
        gos: {
          label: 'Государственные компании (победителя)',
          value: 'gos',
          type: 'select-checkbox',
          options: [
            {label: 'Исключить государственные компании', value: 'is_gos_exclude',},
            {label: 'Только государственные компании', value: 'is_gos_only'}
          ]
        },
        number: {label: 'Номер закупки', value: 'number'},
        is_smp: {
          label: 'Закупка для СМП',
          value: 'is_smp',
          type: 'checkbox',
        },
        guarantee_from: {
          label: 'Обеспечение контракта (руб.), от',
          value: 'guarantee_from',
          type: 'price',
        },
        guarantee_to: {
          label: 'Обеспечение контракта (руб.), до',
          value: 'guarantee_to',
          type: 'price',
        },
        contract_count_from: {
          label: 'Количество заключенных контрактов, от',
          value: 'contract_count_from',
          type: 'price',
        },
        contract_count_to: {
          label: 'Количество заключенных контрактов, до',
          value: 'contract_count_to',
          type: 'price',
        },
        contract_completed_count_from: {
          label: 'Завершенных контрактов, от',
          value: 'contract_completed_count_from',
          type: 'price',
        },
        contract_completed_count_to: {
          label: 'Завершенных контрактов, до',
          value: 'contract_completed_count_to',
          type: 'price',
        },
        contract_sum_from: {
          label: 'Сумма заключенных контрактов, от',
          value: 'contract_sum_from',
          type: 'price',
        },
        contract_sum_to: {
          label: 'Сумма заключенных контрактов, до',
          value: 'contract_sum_to',
          type: 'price',
        },
        is_no_experience: {
          label: 'Без опыта',
          value: 'is_no_experience',
          type: 'checkbox',
        },
        protokol_date_from: {
          label: 'Дата протокола, с',
          value: 'protokol_date_from',
          type: 'date',
        },
        protokol_date_to: {
          label: 'Дата протокола, по',
          value: 'protokol_date_to',
          type: 'date',
        },
        revenue_from: {
          label: 'Выручка (тыс. руб.), от',
          value: 'revenue_from',
          type: 'price',
        },
        revenue_to: {
          label: 'Выручка (тыс. руб.), до',
          value: 'revenue_to',
          type: 'price',
        },
        profit_from: {
          label: 'Прибыль, от',
          value: 'profit_from',
          type: 'price',
        },
        profit_to: {
          label: 'Прибыль, до',
          value: 'profit_to',
          type: 'price',
        },
        start_price_from: {
          label: 'Начальная цена, от',
          value: 'start_price_from',
          type: 'price',
        },
        start_price_to: {
          label: 'Начальная цена, до',
          value: 'start_price_to',
          type: 'price',
        },
        warranty_from: {
          label: 'Размер ГО, от',
          value: 'warranty_from',
          type: 'price',
        },
        warranty_to: {
          label: 'Размер ГО, до',
          value: 'warranty_to',
          type: 'price',
        },
        sum_from: {
          label: 'Размер гарантии, от',
          value: 'sum_from',
          type: 'price',
        },
        sum_to: {
          label: 'Размер гарантии, до',
          value: 'sum_to',
          type: 'price',
        },
        delivery_date_from: {
          label: 'Дата завершения, от',
          value: 'delivery_date_from',
          type: 'date',
        },
        delivery_date_to: {
          label: 'Дата завершения, до',
          value: 'delivery_date_to',
          type: 'date',
        },
        is_rnp_exclude: {
          label: 'Исключить контрагентов, находящихся в РНП',
          value: 'is_rnp_exclude',
          type: 'checkbox',
        },
        bidding_law: {
          label: 'ФЗ',
          value: 'bidding_law',
          type: 'multiselect',
          options: [
            {label: '44-ФЗ', value: 44},
            {label: '223-ФЗ', value: 223},
          ],
        },
      },
    };
  },
  computed: {
    ...mapGetters({
      boards: 'list/boards',
    }),
    hasBoards() {
      return this.boards.length > 0;
    },
    stringifyFilter() {
      return qs.stringify({
        filter: this.filter,
        sort: this.sort
      });
    },
  },
  created() {
    this.cursor = storage('broker.winners.cursor', this.cursor);
    this.perPage = integerStorage('broker.winners.perPage', this.perPage)
    this.sort = objectStorage('broker.winners.sort', this.sort);
  },
  methods: {
    async getWinners() {
      this.loading = true;
      const result = await BrokerWinnerService.list(this.filter, this.sort, this.perPage, this.cursor).catch(error => {
        this.$toast.error(error);
      });
      this.loading = false;
      this.winners = result.items ?? [];
      this.next = result.next;
      this.previous = result.previous;
      this.cursor = result.cursor;
    },
    filterChange(value) {
      if (_.isEqual(value, this.filter)) {
        return;
      }
      this.filter = {...value};
      this.next = null;
      this.previous = null;
      this.cursor = null;
      this.getWinners();
    },
    cursorChange(value) {
      this.cursor = value;
      this.getWinners();
      remember('broker.winners.cursor', value);
    },
    perPageChange(value) {
      this.getWinners();
      remember('broker.winners.perPage', value);
    },
    sortByKey(key) {
      if (this.sort.order_by === key) {
        this.sort.direction = this.sort.direction === 'asc' ? 'desc' : 'asc';
      } else {
        this.sort.order_by = key;
        this.sort.direction = 'desc';
      }
      this.next = null;
      this.previous = null;
      this.cursor = null;
      this.getWinners();
      remember('broker.winners.sort', this.sort)
    },
    getSortClass(key) {
      if (this.sort.order_by === key) {
        return this.sort.direction === 'desc' ? 'pi pi-sort-amount-down text-black text-sm mx-1'
          : 'pi pi-sort-amount-down-alt text-black text-sm mx-1'
      }
      return 'pi pi-sort-amount-down text-black text-sm mx-1';
    },
    toWinner(winner) {
      window.open(winner.link, '_blank');
    },
    toCompany(winner) {
      this.$router.push({name: 'broker-company', params: {id: winner.company_id}});
    },
    createDeal(winner) {
      this.$loader.show()
      this.$server.get('/company/broker/' + winner.company_id).then(response => {
          const entity = {
            address: response.data?.data?.address?.str ?? null,
            brokerId: response.data?.data?.brokerId ?? null,
            director: response.data?.data?.director ?? {},
            founders: response.data?.data?.founders ?? [],
            fullName: response.data?.data?.fullName ?? null,
            shortName: response.data?.data?.shortName ?? null,
            inn: response.data?.data?.inn ?? null,
            kpp: response.data?.data?.kpp ?? null,
            ogrn: response.data?.data?.ogrn ?? null,
            registrationDate: response.data?.data?.registrationDate ?? null,
        };
        this.$router.push({
          name: 'crm-deal-create',
          query: {boardId: this.boards[0].id},
          params: {
            company: {entity},
            title: `БГ на ${winner.guarantee}`,
            productType: this.getDealProductType(winner),
            execSum: winner.guarantee,
            purchaseLink: winner.link,
            purchaseNumber: winner.purchase_number,
            procurementObject: winner.purchase_name,
          }
        })
      }).finally(() => this.$loader.hide());
    },
    getDealProductType(winner) {
      switch (winner.bidding_law) {
        case 223:
          return DealProductType.FZ_223.id;
        case 1:
        case 44:
          return DealProductType.FZ_44.id;
        case 615:
          return DealProductType.FZ_615.id;
        default:
          return null;
      }
    },
    statusFormat(company) {
      switch (company.status) {
        case 'ACTUAL':
          return '<div class="badge badge-success mb-2">Действующая</div>'
            + (company.egrul_status_name ? ` <small class="text-gray-400">${company.egrul_status_name}</small>` : '');
        case 'BAD':
          return '<div class="badge badge-danger mb-2">Не действующая</div>'
            + (company.egrul_status_name ? ` <small class="text-warning inline-block">${company.egrul_status_name}</small>` : '');
        case 'LIQUIDATED':
          return '<div class="badge badge-danger mb-2">Ликвидирована</div>'
            + (company.egrul_status_name ? ` <small class="text-warning inline-block">${company.egrul_status_name}</small>` : '');
        default:
          return '<div class="badge badge-secondary">Нет данных</div>'
            + (company.egrul_status_name ? ` <small class="text-gray-400 inline-block">${company.egrul_status_name}</small>` : '');
      }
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
    winnerNameFilter(winner) {
      return winner.short_name ?? winner.full_name ?? '-';
    },
  },
};
</script>


<template>
  <div class="content">

    <div>
      <div class="content-head">
        <div class="content-head_actions flex gap-2">
          <button
            @click="toggleFilter"
            class=" btn _outline-light _sm filter-open-button ms-2"
            :class="{'__open':showFilter, 'notification-bullet':!isCleanFilters}"
          >
            <svg-filter class="lucide w-4 h-4 mr-0"/>
          </button>

          <v-dropdown>
            <button
              class=" btn _outline-light _sm ms-2 block sm:hidden"
            >
              <svg-line-sort class="lucide w-4 h-4 mr-0"/>
            </button>

            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div class="form-group">
                    <button
                      @click="sortByKey('external_id')"
                      :class="{'btn-primary' : sort.order_by === 'external_id', 'btn-outline-primary': sort.order_by !== 'external_id'}"
                      class="btn w-full mb-3"
                    >
                      <svg-sort
                        :sort="getSortDirection('external_id')"
                        class="mr-2"
                      />
                      По номеру заявки
                    </button>
                  </div>
                  <div class="form-group">
                    <button
                      @click="sortByKey('created_at')"
                      :class="{'btn-primary' : sort.order_by === 'created_at', 'btn-outline-primary': sort.order_by !== 'created_at'}"
                      class="btn w-full mb-3"
                    >
                      <svg-sort
                        :sort="getSortDirection('created_at')"
                        class="mr-2"
                      />
                      Дата создания
                    </button>
                  </div>
                  <div class="form-group">
                    <button
                      @click="sortByKey('release_date')"
                      :class="{'btn-primary' : sort.order_by === 'release_date', 'btn-outline-primary': sort.order_by !== 'release_date'}"
                      class="btn w-full mb-3"
                    >
                      <svg-sort
                        :sort="getSortDirection('release_date')"
                        class="mr-2"
                      />
                      Дата выдачи
                    </button>
                  </div>
                  <div class="form-group">
                    <button
                      @click="sortByKey('exec_sum')"
                      :class="{'btn-primary' : sort.order_by === 'exec_sum', 'btn-outline-primary': sort.order_by !== 'exec_sum'}"
                      class="btn w-full mb-3"
                    >
                      <svg-sort
                        :sort="getSortDirection('exec_sum')"
                        class="mr-2"
                      />
                      По сумме заявки
                    </button>
                  </div>
                  <div class="form-group">
                    <button
                      @click="sortByKey('bg_days')"
                      :class="{'btn-primary' : sort.order_by === 'bg_days', 'btn-outline-primary': sort.order_by !== 'bg_days'}"
                      class="btn w-full mb-3"
                    >
                      <svg-sort
                        :sort="getSortDirection('bg_days')"
                        class="mr-2"
                      />
                      По сроку заявки
                    </button>
                  </div>
                </div>
              </div>
            </template>
          </v-dropdown>
        </div>
      </div>

      <div
        :class="{__hide_filter:!showFilter}"
        class="filter-block"
      >
        <div class="box p-5 px-3 intro-y">
          <filter-block
            :filter="filter"
            :statusAmount="statusAmount"
            :resetSort="resetSort"
            :resetFilter="resetFilter"
            :isCleanSort="isCleanSort"
            :isCleanFilters="isCleanFilters"
            @applyFilter="resetPageAndLoadItems"
          />
        </div>
      </div>

      <div class="overflow-x-auto -mx-2 px-3 mt-6">
        <div v-if="lazyLoading || !loading">
          <div
            v-for="(bid) in items"
            :key="bid.id"
            class="box p-5 mb-6 relative"
          >
            <!-- Данные заявки -->
            <bid-item-content :bid="bid"
                              :commentCount="itemsComments[bid.id]"
                              :messageCount="itemsMessages[bid.id]"
                              @onComment="$refs.addCommentModal.show(bid)"
            />
            <!-- Сотрудники заявки -->
            <bid-item-employee :bid="bid"/>
            <!-- Дополнительные действия с заявкой -->
            <bid-item-actions :bid="bid"/>
          </div>
        </div>
      </div>

      <div>
        <line-loader v-if="lazyLoading || loading"/>
        <template v-if="!loading && items.length === 0">
          <yo-table-result-not-found/>
        </template>
        <div
          v-if="items.length !== 0"
          class="flex flex-col sm:flex-row justify-space-between "
        >
          <div
            @click="lazyLoad"
            class="btn  another-load"
            :disabled="page === pagination.lastPage"
          >
            Показать еще
          </div>

          <yo-pagination
            v-model="page"
            :pageCount="pagination.lastPage"
          />
          <yo-number-items-per-page
            v-model="itemsPerPage"
          />
        </div>
      </div>
      <add-comment-modal ref="addCommentModal"/>
    </div>
  </div>
</template>

<script>

import FilterBlock from "./BidsFilterBlock.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import SvgSort from "@app/components/svg/SvgSort.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import SvgFilter from "@app/components/svg/SvgFilter.vue";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import {isMobile} from "mobile-device-detect";
import ApiBidService from "@/js/api/BidService";
import AddCommentModal from "./AddCommentModal.vue";
import {message} from "@app/util/i18n/numeral-messages";
import SvgLineSort from "@app/components/svg/SvgLineSort.vue";
import {getBankName} from "@/js/api/Enums/BankSlugEnum";
import {BidStatusesEnum, getBidStatusesTitle} from "@/js/api/Enums/BidStatusesEnum";
import tableFilterMixin from "@app/mixins/table-filter";
import BankService from "@app/service/Bank/BankService";
import {getContractTypeName} from "@/js/api/Enums/ContractTypesEnum";
import ReleaseDate from "@app/components/Business/Filters/ReleaseDate/ReleaseDate.vue";
import BidComments from "@app/Page/Bid/_components/BidComments.vue";
import BidChat from "@app/Page/Bid/_components/BidChat.vue";
import BidItemContent from "@app/Page/Bid/List/_components/BidItemContent.vue";
import BidItemEmployee from "@app/Page/Bid/List/_components/BidItemEmployee.vue";
import BidItemActions from "@app/Page/Bid/List/_components/BidItemActions.vue";

export default {
  name: 'Index',
  mixins: [tableFilterMixin],
  components: {
    BidItemEmployee,
    BidItemContent,
    BidItemActions,
    BidChat,
    BidComments,
    ReleaseDate,
    SvgLineSort,
    AddCommentModal,
    BankLogo,
    SvgFilter,
    YoNumberItemsPerPage,
    SvgSort,
    YoTableResultNotFound,
    YoPagination,
    LineLoader,
    FilterBlock,
  },
  data() {
    return {
      defaultFilter: {
        bidId: null,
        purchase: null,
        multibidGroup: null,
        principalInn: null,
        principalName: null,
        sumFrom: null,
        sumTo: null,
        statuses: [],
        banks: [],
        contractTypes: [],
        bgTypes: [],
        favorite: false,
        sortByUrgency: false,
        activeBid: null,
        deliveryStates: [],
        urgencyLevels: [],
        allegedDateIssueEnd: null,
        allegedDateIssueStart: null,
      },
      filter: {
        bidId: null,
        purchase: null,
        multibidGroup: null,
        principalInn: null,
        principalName: null,
        sumFrom: null,
        sumTo: null,
        statuses: [],
        banks: [],
        contractTypes: [],
        bgTypes: [],
        sortByUrgency: false,
        favorite: false,
        activeBid: null,
        deliveryStates: [],
        urgencyLevels: [],
        allegedDateIssueEnd: null,
        allegedDateIssueStart: null,
      },
      defaultColumns: {
        external_id: {
          show: true,
          title: 'Номер заявки',
          canHide: false,
        },
        entity_short_name: {
          show: true,
          title: 'Клиент',
        },
        purchase: {
          show: true,
          title: 'Номер закупки',
        },
        created_at: {
          show: true,
          title: 'Создана',
        },
        release_date: {
          show: true,
          title: 'Выдана',
        },
        exec_sum: {
          show: true,
          title: 'Размер, ₽',
        },
        bg_days: {
          show: true,
          title: 'Срок, дн.',
        },
        status: {
          show: true,
          title: 'Статус',
        },
        bgType: {
          show: true,
          title: 'Тип заявки',
        },
        agent: {
          show: true,
          title: 'Агент',
        },
        kv: {
          show: true,
          title: 'КВ',
        },
        employee: {
          show: true,
          title: 'Сотрудник',
        },
      },
      columns: {},
      bankService: new BankService(this.$store),
      defaultSort: {
        order_by: 'id',
        direction: 'desc',
      },
      cacheName: 'bid-list',
      BidStatusesEnum,
      itemsComments: {},
      itemsMessages: {},
    };
  },
  computed: {
    isMobile() {
      return isMobile;
    },
    query() {
      return this.$route.query;
    },
  },
  async created() {
    this.$set(this, 'columns', this.defaultColumns);

    if (localStorage.getItem('BidList.columns')) {
      const columns = JSON.parse(localStorage.getItem('BidList.columns'));
      Object.keys(this.columns).forEach((key) => {
        if (columns[key] && this.columns[key].canHide !== false) {
          this.columns[key].show = columns[key].show;
        }
      });
    }
    this.showFilter = !this.isMobile;
    this.blockWatcher = true;

    if (Object.values(this.query).length !== 0) {
      this.initQueryFilter();
    } else {
      this.initFilter();
    }

    const localSort = JSON.parse(localStorage.getItem('bid-list.sort'));
    this.sort = localSort ? {...localSort} : {...this.defaultSort};

    this.synchronizeQueryFilter();
    await this.loadItems()
    this.blockWatcher = false;
  },

  methods: {
    message,
    getBankName,
    getContractTypeName,
    getBidStatusesTitle,
    initQueryFilter() {
      this.filter.bidId = this.query?.bidId ?? this.defaultFilter.bidId;
      this.filter.purchase = this.query?.purchase ?? this.defaultFilter.purchase;
      this.filter.principalInn = this.query?.principalInn ?? this.defaultFilter.principalInn;
      this.filter.statuses = this.query.status ? [this.query.status] : this.defaultFilter.statuses;
    },
    initFilter() {
      const localFilter = JSON.parse(localStorage.getItem('bid-list.filter'));
      this.filter.bidId = localFilter?.bidId || this.defaultFilter.bidId;
      this.filter.multibidGroup = localFilter?.multibidGroup || this.defaultFilter.multibidGroup;
      this.filter.purchase = localFilter?.purchase || this.defaultFilter.purchase;
      this.filter.principalInn = localFilter?.principalInn || this.defaultFilter.principalInn;
      this.filter.principalName = localFilter?.principalName || this.defaultFilter.principalName;
      this.filter.sumFrom = localFilter?.sumFrom || this.defaultFilter.sumFrom;
      this.filter.sumTo = localFilter?.sumTo || this.defaultFilter.sumTo;
      this.filter.statuses = localFilter?.statuses ?? this.defaultFilter.statuses;
      this.filter.banks = localFilter?.banks || this.defaultFilter.banks;
      this.filter.contractTypes = localFilter?.contractTypes || this.defaultFilter.contractTypes;
      this.filter.bgTypes = localFilter?.bgTypes || this.defaultFilter.bgTypes;
      this.filter.favorite = localFilter?.favorite || this.defaultFilter.favorite;
      this.filter.activeBid = localFilter?.activeBid || this.defaultFilter.activeBid;
      this.filter.kv = localFilter?.kv || this.defaultFilter.kv;
      this.filter.employee = localFilter?.employee || this.defaultFilter.employee;
      this.filter.deliveryStates = localFilter?.deliveryStates || this.defaultFilter.deliveryStates;
      this.filter.urgencyLevels = localFilter?.urgencyLevels || this.defaultFilter.urgencyLevels;
      this.filter.allegedDateIssueEnd = localFilter?.allegedDateIssueEnd || this.defaultFilter.allegedDateIssueEnd;
      this.filter.allegedDateIssueStart = localFilter?.allegedDateIssueStart || this.defaultFilter.allegedDateIssueStart;
      this.filter.sortByUrgency = localFilter?.sortByUrgency || this.defaultFilter.sortByUrgency;
    },
    async loadItems() {
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      localStorage.setItem(this.cacheName + '.itemsPerPage', this.itemsPerPage);
      this.loading = true;
      const result = await ApiBidService.all(
        {
          page: this.page,
          itemsPerPage: this.itemsPerPage,
          filter: this.filter,
          sort: this.sort,
        }
      );

      if (result) {
        if (!this.lazyLoading) {
          this.items = result.items
          this.statusAmount = result.statusAmount
        } else {
          this.items.push(...result.items)
          this.statusAmount.push(...result.statusAmount)
        }
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
      this.lazyLoading = false;

      // Загрузка дополнительной информации по заявкам
      this.loadComments();
      this.loadMessages();
    },

    /**
     * Загрузка комментариев к списку заявок
     *
     * @returns {Promise<void>}
     */
    async loadComments() {
      this.itemsComments = await ApiBidService.getBidsComments(
        this.items.map((item) => item.id)
      );
    },

    /**
     * Загрузка комментариев к списку заявок
     *
     * @returns {Promise<void>}
     */
    async loadMessages() {
      this.itemsMessages = await ApiBidService.getBidsMessages(
        this.items.map((item) => item.id)
      );
    },

    /**
     * Загружается список агентов
     * @returns {Promise<void>}
     */
    async loadAgents() {
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      localStorage.setItem(this.cacheName + '.itemsPerPage', this.itemsPerPage);
      const result = await ApiBidService.getAgents(
        {
          filter: this.filter,
        }
      );

      if (result) {
        !this.lazyLoading
          ? this.agentsAmount = result
          : this.agentsAmount.push(...result)
      }
    },

    /**
     * Синхронизация фильтра с параметрами запроса
     */
    synchronizeQueryFilter() {
      this.page = parseInt(this.$route.query.page) || 1;
      this.filter.agentEntity = this.$route.query.agentEntity || this.filter.agentEntity;
      this.filter.multibidGroup = this.$route.query.multibidGroup || this.filter.multibidGroup;
    },

    resetPageAndLoadItems() {
      this.page = 1;
      this.loadItems();
      this.loadAgents()
    },

  },
  watch: {
    page(newPage) {
      this.$store.commit('setBidListLastPage', newPage);
    },
  },
};
</script>

<style lang="scss" scoped>
@import "style";
</style>

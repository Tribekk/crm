<template>
  <div class="content">

    <div class="">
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
              v-for="(bid, index) in items"
              :key="bid.id"
              :class="[getClassByStatus(bid.status)]"
              class="box p-5 mb-6 relative"
          >
            <div class="flex flex-wrap">
              <div class="flex items-center">

                <!--                <div class="bank-logo mr-2">
                                  <bank-logo
                                    :bank-slug="bid.bankSlug"
                                    height="40"
                                    width="40"
                                  />
                                </div>-->
                <div class="flex flex-wrap flex-col ml-3">
                  <div class="nowrap flex items-center">
                    <router-link
                        class="bid-number text-lg text-inherit"
                        :to="{name :'manager-bid-index', params:{id:bid.id}}"
                    >
                      {{ bid.number }}
                    </router-link>
                    <svg-clipboard
                        @click.prevent
                        v-tooltip="{content:'Скопировать'}"
                        v-clipboard="() => bid.number"
                        v-clipboard:success="()=>{$toast.success('Номер заявки скопирован')}"
                        height="14"
                        width="14"
                        class="ml-2 hidden sm:block cursor-pointer"
                    />
                  </div>
                  <div>
                    <div class="nowrap flex items-center">
                        <span class="truncate principal-name text-sm">
                          {{ bid.principal.shortName }}
                        </span>
                      <span class="nowrap flex items-center text-xs text-gray-500 ml-2">
                          (ИНН {{ bid.principal.inn }})
                        </span>

                      <svg-clipboard
                          @click.prevent
                          v-tooltip="{content:'Скопировать'}"
                          v-clipboard="() => bid.principal.shortName + '(ИНН ' + bid.principal.inn + ')'"
                          v-clipboard:success="()=>{$toast.success('Клиент скопирован')}"
                          height="14"
                          width="14"
                          class="text-gray-500 ml-2 hidden sm:block cursor-pointer"
                      />

                    </div>
                  </div>
                </div>
              </div>

              <div class="flex flex-wrap mt-3 md:mt-0 gap-4 md:gap-10 md:ml-20">
                <div>
                  <label class="text-gray-500">
                    Сумма
                  </label>
                  <div class=" text-lg">
                    {{ bid.execSum | priceFormat }}
                  </div>
                </div>

                <div>
                  <label class="text-gray-500">
                    Срок
                  </label>
                  <div class=" text-lg">
                    {{ bid.bgDays | daysFormat }}
                  </div>
                </div>

                <div>
                  <label class="text-gray-500">
                    Комиссия
                  </label>
                  <div class=" text-lg">
                    {{ bid.desiredCommission | priceFormat(true) }}
                  </div>
                </div>
                <div>
                  <label class="text-gray-500">
                    КВ
                  </label>
                  <div class=" text-lg">
                    {{ bid.rewardValue | priceFormat(true) }}
                  </div>
                </div>
              </div>

            </div>


            <div class="flex flex-wrap gap-2 mt-4">
              <template v-if="!isMultiBank(bid)">
                <div
                    :class="getClassStatus(bid.status)"
                    class="tag tag-sm"
                >
                  {{ getBidStatusesTitle(bid.status) }}
                </div>
                <div class="tag tag-sm bg-primary">
                  {{ getContractTypeName(bid.contractType) }}
                </div>
                <div class="tag tag-sm bg-primary">
                  {{ bgTypeName(bid.bgType) }}
                </div>


                <router-link
                    v-if="bid.multibidGroup"
                    :to="{name:'bid-list',query:{multibidGroup:bid.multibidGroup}}"
                    v-tooltip="{content: 'Перейти к группе №' + bid.multibidGroup, trigger:'hover'}"
                    class="multibid-group"
                    target="_blank"
                >
                  Группа №{{ bid.multibidGroup }}
                </router-link>


                <div
                    v-if="bid.purchase"
                    @click.prevent="blankPurchase(bid.purchase )"
                    class="nowrap flex items-center cursor-pointer"
                >
                  <img src="@/images/emblem_gold.svg" height="24" class="mr-2">
                  {{ bid.purchase }}

                  <svg-clipboard
                      @click.prevent
                      v-tooltip="{content:'Скопировать номер закупки'}"
                      v-clipboard="() => bid.purchase"
                      v-clipboard:success="()=>{$toast.success('Номер закупки скопирован')}"
                      height="16"
                      class="text-gray-500 ml-2 hidden sm:inline-block cursor-pointer"
                  />

                </div>

              </template>
              <div v-if="isMultiBank(bid)">
                <div v-html="multiBankSubText(bid)"></div>
              </div>
            </div>

            <div class="flex flex-wrap gap-2 mt-3">
              <sup
                  v-if="bid.autoOffer"
                  v-tooltip="{content: 'Автопредложение', trigger:'hover'}"
                  class="badge"
              >
                A
              </sup>
              <sup
                  v-if="bid.verificationPassed"
                  v-tooltip="{content: 'Верификация пройдена', trigger:'hover'}"
                  class="badge"
              >
                В
              </sup>
              <sup
                  v-if="bid.profSigned"
                  v-tooltip="{content: 'Профсуждение подписано', trigger:'hover'}"
                  class="badge"
              >
                П
              </sup>
              <sup
                  v-if="bid.paymentReceived"
                  v-tooltip="{content: 'Комиссия оплачена', trigger:'hover'}"
                  class="badge"
              >
                ₽
              </sup>

            </div>

            <div class="flex flex-wrap gap-6 mt-4">
              <div>
                <label class="text-gray-500">
                  Создана
                </label>
                <div class="text-sm">
                  {{ bid.createdAt | dateFormat }}
                </div>
              </div>

              <div>
                <label class="text-gray-500">
                  Выдана
                </label>
                <div class="text-sm text-center">
                  <release-date
                      v-if="$store.getters['user/hasPermission'](['bids.update-release-date'])"
                      :bid="bid"
                      class="nowrap"
                      @applyUpdateField="changeReleaseDate($event, bid)"
                  >
                    <template v-slot:fieldTitle>
                      {{ bid.releaseDate | dateFormatNotTime }}
                    </template>
                  </release-date>
                  <span v-else>
                  {{ bid.releaseDate | dateFormatNotTime }}
                  </span>
                </div>
              </div>

              <div
                  v-if="showBidTaskButton(bid)"
                  @click.prevent.stop="$refs.bidTaskModal.show(bid)"
              >
                <svg-calendar-check-outline/>
              </div>
              <div
                  @click.prevent="showAddCommentModal(bid)"
              >
                <svg-comment
                    v-tooltip="getLastComment(bid)"
                />
              </div>

            </div>

            <div class="border-t-2 flex gap-4 mt-4 pt-4">

              <div>
                <label class="text-gray-500">
                  Менеджер
                </label>
                <template v-if="bid.managerFio">
                  <div class="flex">
                    {{ bid.managerFio }}

                    <span
                        v-if="$store.getters['user/hasPermission']('bids.remove-manager')"
                        @click.prevent="removeManager(bid, index)"
                    >
                      <svg-x
                          v-tooltip="{content: 'Снять менеджера', trigger:'hover'}"
                      ></svg-x>
                    </span>
                  </div>
                </template>
                <template v-else-if="$store.getters['user/hasRole']('manager')">
                  <button
                      @click.prevent="managerMe(bid, index)"
                      class="btn btn-sm nowrap _outline-light w-100"
                      :disabled="bid.managerLoading"
                  >
                    <template v-if="!bid.managerLoading">
                      Сделать меня
                    </template>
                    <template v-else>
                      ...
                    </template>
                  </button>
                </template>
                <template v-else>
                  Отсутствует
                </template>
              </div>

              <div>
                <label class="text-gray-500">
                  Куратор
                </label>
                <template v-if="bid.bidCuratorFio">
                  <div class="flex">
                    {{ bid.bidCuratorFio }}
                    <span
                        v-if="$store.getters['user/hasPermission']('bids.remove-curator')"
                        @click.prevent="removeCurator(bid, index)"
                    >
                      <svg-x
                          v-tooltip="{content: 'Снять куратора', trigger:'hover'}"
                      ></svg-x>
                    </span>
                  </div>
                </template>
                <template v-else-if="$store.getters['user/hasRole']('bid-curator')">
                  <button
                      @click.prevent="curatorMe(bid, index)"
                      class="btn btn-sm nowrap _outline-light w-100"
                      :disabled="bid.curatorLoading"
                  >
                    <template v-if="!bid.curatorLoading">
                      Сделать меня
                    </template>
                    <template v-else>
                      ...
                    </template>
                  </button>
                </template>
                <template v-else>
                  Отсутствует
                </template>
              </div>

              <div>
                <template v-if="bid.subAgentFio">
                  <div class="nowrap">
                    <small>Сотрудник</small> <br>
                    {{ bid.subAgentFio | shortFioFormat }}
                  </div>
                </template>

              </div>
            </div>

            <div class="absolute top-3 right-12">
              <div @click.prevent="turnFavorite(bid)">
                <svg-bookmark
                    v-tooltip="{content: 'Добавить в избранное', trigger:'hover'}"
                    :class="{'__active':bid.favorite}"
                    class="favorite"
                />
              </div>
            </div>
            <div
                v-if="canShare"
                @click.prevent="share(bid)"
                class="absolute bottom-3 right-3 cursor-pointer"
            >
              <svg-share
                  class="lucide w-6 h-6 mt-4"
              />
            </div>

            <div
                @click.prevent=""
                class="absolute top-3 right-3"
            >
              <v-dropdown ref="bidSync" popover-class="popover-list" :blur="false">
                <svg-more-vertical class="_icon cursor-pointer"/>
                <template #popper>
                  <div class="dropdown-menu">
                    <ul class="dropdown-content">
                      <li v-if="!isMultiBank(bid)">
                        <router-link
                            v-if="$store.getters['user/hasPermission'](['log-filing.read'])"
                            :to="{name:'history-bid-filing-view', params:{id:bid.id}}"
                            class="dropdown-item cursor-pointer"
                        >
                          <svg-calendar class="lucide w-4 h-4 mr-2"/>
                          История подачи
                        </router-link>
                      </li>
                      <li>
                        <router-link
                            v-if="$store.getters['user/hasPermission']('agents.read') && bid.agentId"
                            :to="{name:'agents-view-profile', params:{id:bid.agentId}}"
                            class="dropdown-item cursor-pointer"
                        >
                          <svg-user class="lucide w-4 h-4 mr-2"/>
                          Перейти к агенту
                        </router-link>
                      </li>
                      <li>
                        <router-link
                            v-if="$store.getters['user/hasPermission']('users.read') && bid.subAgentId"
                            :to="{name:'users-view-profile', params:{id:bid.subAgentId}}"
                            class="dropdown-item cursor-pointer"
                        >
                          <svg-user class="lucide w-4 h-4 mr-2"/>
                          Перейти к Сотруднику
                        </router-link>
                      </li>
                    </ul>
                  </div>
                </template>
              </v-dropdown>
            </div>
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
    </div>


    <modal-manager-bid-filter
        :filter="filter"
        ref="modalFilter"
    />
    <modal-change-bank
        ref="modalChangeBank"
        @changeBank="loadItems"
        :bidId="changeBankBid"
    />
    <add-comment-modal ref="addCommentModal"/>

  </div>
</template>

<script>

import FilterBlock from "./BidsFilterBlock.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import SvgSort from "@app/components/svg/SvgSort.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import ModalChangeBank from "@app/components/Business/Modals/ModalChangeBank.vue";
import SvgBookmark from "@app/components/svg/SvgBookmark.vue";
import SvgFilter from "@app/components/svg/SvgFilter.vue";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import SvgSlider from "@app/components/svg/SvgSlider.vue";
import { isMobile } from "mobile-device-detect";
import SvgShare from "@app/components/svg/SvgShare.vue";
import ApiBidService from "@/js/api/BidService";
import _ from "lodash";
import AddCommentModal from "./AddCommentModal.vue";
import SvgMail from "@app/components/svg/SvgMail.vue";
import { message } from "@app/util/i18n/numeral-messages";
import ApiSubAgentService from "@/js/api/SubAgentService";
import EmployeeList from "@app/components/Business/EmployeeList/EmployeeList.vue";
import SvgLineSort from "@app/components/svg/SvgLineSort.vue";
import { daysFilter, priceFilter, shortFio } from "@app/util/filters";
import { format, parseISO } from "date-fns";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import { BidStatusesEnum, getBidStatusesTitle } from "@/js/api/Enums/BidStatusesEnum";
import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";
import tableFilterMixin from "@app/mixins/table-filter";
import BankService from "@app/service/Bank/BankService";
import { getContractTypeName } from "@/js/api/Enums/ContractTypesEnum";
import SvgCalendarCheckOutline from "@app/components/svg/SvgCalendarCheckOutline.vue";
import SvgComment from "@app/components/svg/SvgComment.vue";
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import SvgMoreVertical from "@app/components/svg/SvgMoreVertical.vue";
import ReleaseDate from "@app/components/Business/Filters/ReleaseDate/ReleaseDate.vue";
import SvgX from "@app/components/svg/SvgX.vue";
import ModalManagerBidFilter from "@app/Page/Bid/ManagerBidList/ModalManagerBidFilter.vue";

export default {
  name: 'Index',
  mixins: [tableFilterMixin],
  components: {
    ModalManagerBidFilter,
    SvgX,
    ReleaseDate,
    SvgMoreVertical,
    SvgCalendar,
    SvgUser,
    SvgComment,
    SvgCalendarCheckOutline,
    SvgLineSort,
    EmployeeList,
    AddCommentModal,
    SvgShare,
    SvgSlider,
    SvgClipboard,
    SvgRefresh,
    BankLogo,
    SvgFilter,
    SvgBookmark,
    ModalChangeBank,
    YoNumberItemsPerPage,
    SvgSort,
    YoTableResultNotFound,
    YoPagination,
    LineLoader,
    FilterBlock,
    SvgMail,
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
      changeBankBid: null,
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
    };
  },
  filters: {
    shortFioFormat(v) {
      return shortFio(v)
    },
    priceFormat(v, replaceNull = false) {
      if (!v && replaceNull) return '-'
      return priceFilter(v)
    },
    daysFormat(v) {
      if (!v) return '-'
      return daysFilter(v)
    },
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy HH:mm');
    },
    dateFormatNotTime(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy');
    },
  },
  computed: {
    isMobile() {
      return isMobile;
    },
  },
  async created() {
    this.loadEmployees();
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
    const localFilter = JSON.parse(localStorage.getItem('bid-list.filter'));
    const localSort = JSON.parse(localStorage.getItem('bid-list.sort'));
    const query = this.$route.query;

    this.filter.bidId = query?.bidId || localFilter?.bidId || this.defaultFilter.bidId;
    this.filter.multibidGroup = localFilter?.multibidGroup || this.defaultFilter.multibidGroup;
    this.filter.purchase = query?.purchase || localFilter?.purchase || this.defaultFilter.purchase;
    this.filter.principalInn = query?.principalInn || localFilter?.principalInn || this.defaultFilter.principalInn;
    this.filter.principalName = localFilter?.principalName || this.defaultFilter.principalName;
    this.filter.sumFrom = localFilter?.sumFrom || this.defaultFilter.sumFrom;
    this.filter.sumTo = localFilter?.sumTo || this.defaultFilter.sumTo;
    this.filter.statuses = localFilter?.statuses || this.defaultFilter.statuses;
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
     * Вывести наименование продукта
     */
    bgTypeName(type) {
      const bgType = Object.values(BgTypesEnum).find(item => item.id === parseInt(type, 10));
      return bgType === undefined ? 'Не определен' : bgType.name;
    },

    getClassByStatus(statusId) {
      if (
          statusId === BidStatusesEnum.STATUS_PRESCORE_DECLINED.id ||
          statusId === BidStatusesEnum.NOT_COMPLETED.id
      ) {
        return 'error-row'
      }
    },

    turnFavorite(bid) {
      ApiBidService.turnFavorite(bid.id)
          .then(() => {
            bid.favorite = !bid.favorite;
          });
    },
    /**
     * обновить поле
     * @param {*} bid
     */
    applyUpdateField(id, fieldName, fieldValue) {
      const data = {
        field: fieldName,
        fieldValue: fieldValue,
        bidId: id
      };
      ApiBidService.updateFieldBid(data)
          .then(() => {
            this.$toast.success(`Поле успешно обновлено для заявки ${ id }.`);
          });
    },
    /**
     * Синхронизация фильтра с параметрами запроса
     */
    synchronizeQueryFilter() {
      this.page = parseInt(this.$route.query.page) || 1;
      this.filter.agentEntity = this.$route.query.agentEntity || this.filter.agentEntity;
      this.filter.multibidGroup = this.$route.query.multibidGroup || this.filter.multibidGroup;
    },

    openBidInNewWindow(bid) {
      if (bid.status === BidStatusesEnum.NOT_COMPLETED.id) {
        window.open(`/bids/${ bid.id }/continue`, '_blank');
      } else {
        window.open(this.bankService.getAnketaEntryUrl(bid.bankSlug, bid.id), '_blank');
      }
    },
    resetPageAndLoadItems() {
      this.page = 1;
      this.loadItems();
      this.loadAgents()
    },
    changeBank(id) {
      this.changeBankBid = id;
      this.$refs.modalChangeBank.show()
    },
    /**
     * Обновить данные
     */
    changeColumnsSettingsModal() {
      localStorage.setItem('BidList.columns', JSON.stringify(this.columns));
    },
    /**
     * Отображать ли колонку
     *
     * @param name
     */
    isShowColumn(name) {
      if (this.columns[name] === undefined) {
        this.columns[name] = {
          title: this.defaultColumns[name],
          show: false,
        };
        localStorage.setItem('BidList.columns', JSON.stringify(this.columns));
        return false;
      }
      return this.columns[name].show === true;
    },
    managerMe(bid, index) {
      this.$set(this.items[index], 'managerLoading', true)
      ApiBidService.managerMe(bid.id)
          .then(response => {
            console.log(response);
            this.$set(this.items[index], 'managerFio', response.managerFio)
          });
    },
    curatorMe(bid, index) {
      this.$set(this.items[index], 'curatorLoading', true)
      ApiBidService.curatorMe(bid.id)
          .then(response => {
            console.log(response);
            this.$set(this.items[index], 'bidCuratorFio', response.bidCuratorFio)
          });
    },
    /**
     * Снять менеджера с заявки
     */
    removeManager(bid, index) {
      return ConfirmModal.show({
        title: 'Снять менеджера с заявки?',
        message: null,
        confirmHandler: () => {
          ConfirmModal.hide();
          ApiBidService.removeManager(bid.id)
              .then(response => {
                console.log(response);
                this.$set(this.items[index], 'managerFio', null)
                this.$set(this.items[index], 'managerLoading', false)
              })
              .catch(() => {
                this.$toast.error(`Произошла ошибка`);
              });
        },
        confirmText: 'Снять',
        declineText: 'Отмена',
      });
    },
    removeCurator(bid, index) {
      return ConfirmModal.show({
        title: 'Снять менеджера с заявки?',
        message: null,
        confirmHandler: () => {
          ConfirmModal.hide();
          ApiBidService.removeCurator(bid.id)
              .then(response => {
                console.log(response);
                this.$set(this.items[index], 'bidCuratorFio', null)
                this.$set(this.items[index], 'curatorLoading', false)
              })
              .catch(() => {
                this.$toast.error(`Произошла ошибка`);
              });
        },
        confirmText: 'Снять',
        declineText: 'Отмена',
      });
    },
    getRouteNameForBid(bid) {
      if (bid.status === BidStatusesEnum.NOT_COMPLETED.id) {
        return {name: 'continue-create-bid', params: {id: bid.id}};
      }
      if (bid.isMultiBankMasterBid) {
        return {name: 'client-bid-related-bids', params: {id: bid.id}}
      }
      const desiredIndexPage = this.bankService.getAnketaEntryPage(bid.bankSlug);
      return {name: desiredIndexPage, params: {id: bid.id}};
    },
    canShare() {
      return window.navigator.canShare
    },
    getLink(bidId) {
      const location = window.location
      return location.protocol + '//' + location.host + '/bids/' + bidId;
    },
    share(bid) {
      navigator.share({
        title: 'Заявка ' + bid.number,
        text: 'Заявка ' + bid.number + ' - ' + this.bgTypeName(bid.bgType) + '; Клиент ' + bid.principal.shortName + ' (' + bid.principal.inn + '). ',
        url: this.getLink(bid.id),
      })
          .catch(error => {
            console.log(error);
          });
    },
    showBidTaskButton(bid) {
      if (!bid.agentId) {
        return false;
      }
      return this.$store.getters['user/hasPermission']('tasks.assign');
    },
    showAddCommentModal(bid) {
      this.$refs.addCommentModal.show(bid);
    },
    getLastComment(bid) {
      let comment = () => {
        return new Promise(resolve => {
          ApiBidService.getLastBidComment(bid.id)
              .then(result => {
                if (_.isEmpty(result)) {
                  return resolve('Нет комментариев');
                }
                return resolve('Последний комментарий оставлен ' + result.createdAt + ': ' + '<br>' + result.note)
              })
              .catch(e => {
                console.error(e);
                resolve('Не удалось получить данные');
              });
        });
      }

      return {
        content: comment,
        html: true,
        loadingContent: 'Загрузка...',
      }
    },

    async loadEmployees() {
      const result = await ApiSubAgentService.subAgentAll()
      if (result) {
        this.employees = result;
      }
    },

    async changeEmployee(bid) {
      console.log(bid);
      console.log(bid.subAgentId);
      await ApiSubAgentService.changeEmployeeBid(bid.id, bid.subAgentId)
          .then(response => {
            bid.subAgentId = response.subAgentId;
            bid.subAgentFio = response.subAgentFio;
          });
    },

    getClassStatus(status) {
      if (status === 2 || status === 3 || status === 20) {
        return 'tag_bg-info'
      }
      if (status === 13 || status === 3) {
        return 'tag_bg-warning'
      }
      if (status === 4 || status === 5 || status === 6 || status === 15 || status === 7) {
        return 'tag_bg-success'
      }
      if (status === 11 || status === 18 || status === 12) {
        return 'tag_bg-danger'
      }
      return 'tag_default'
    },


    isMultiBank(bid) {
      return bid.isMultiBankMasterBid;
    },
    multiBankSubText(bid) {
      const amount = bid.multiBankChildrenAmount;
      return `Подано <b>${ amount }</b> ${ message('to_partner', amount) }`;
    },
    multiBankTooltipText(bid) {
      return bid.multiBankChildBankSlugs.join('<br>');
    },
    /**
     * Название банка(-ов) для тултипа лого
     * @param bid
     * @returns {string|*}
     */
    logoTooltipText(bid) {
      if (this.isMultiBank(bid)) {
        return this.multiBankTooltipText(bid)
      }
      return bid.humanityBankName;
    }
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

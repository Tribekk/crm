<template>
  <div v-if="bidLoaded" class="content">
    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <div class="create-bid-dashboard-card">
              <div class="flex justify-space-between">

                <h1 class="create-bid-dashboard-title">
                  Заявка № {{ bid.number_request }}
                  <bid-badges/>
                </h1>
                <button
                  v-if="maybeNotActual"
                  @click="notActualConfirm"
                  title="Отказ от заявки"
                  class="icon-button cursor-pointer text-red-700"
                >
                  <svg-trash class="icon lucide w-4 h-4 mr-2"/>
                  <label class="cursor-pointer">Неактуальна</label>
                </button>
                <button
                  v-if="isRemovable"
                  @click="removeBidConfirm"
                  title="Удалить заявку"
                  class=" cursor-pointer text-red-700"
                >
                  <svg-trash class="lucide w-4 h-4 mr-2"/>
                  Удалить
                </button>
              </div>

              <div class="create-bid-dashboard-description">
                <p v-if="shouldDisplayBidStatus">
                  <span class="font-normal text-sm text-gray-500 mr-2">Статус:</span>
                  <span class="font-medium text-base text-gray-700">
                    {{
                      BidStatusEnum.from(bid.status).getTitle()
                    }}
                  </span>
                </p>
              </div>

              <div class="flex items-center mt-6">
                <img src="@/images/emblem_gold.svg" height="24" class="mr-2">
                <a :href="bid.extended.link" class="font-medium text-gray-700 text-xl" target="_blank">
                  {{ bid.extended.purchase }}
                </a>
                <span class="ml-2">({{ bid.bidding_law }})</span>
              </div>

              <div
                v-if="shouldDisplayRefusalReasons"
                class="alert alert-danger mt-4"
              >
                {{ bid.reasons_refusal }}
              </div>

              <div class="box p-5 flex justify-space-between mt-8">
                <div>
                  <div class="font-medium text-xl sm:text-2xl">
                    {{ bid.principal.short_name || bid.principal.full_name }}
                  </div>
                  <div class="font-normal text-lg text-gray-500 mr-2">
                    ИНН {{ bid.principal.inn }}
                  </div>
                </div>

                <div
                  v-if="canChangeUrgencyLevel"
                  class="flex urgency-controls mt-2"
                >
                  <v-dropdown class="w-max">
                    <button
                      @click.prevent
                      v-tooltip="'Срочная заявка будет отмечена для сотрудников банка, как приоритетная для рассмотрения'"
                      class="btn btn-sm btn-outline-pending mf-2"
                    >
                      Ускорить рассмотрение
                    </button>
                    <template #popper>
                      <div class="dropdown-menu">
                        <div class="dropdown-content">
                          <div
                            v-for="level in urgencyLevelsList"
                            @click="changeUrgencyLevel(level.id)"
                            :key="level.id"
                            class="dropdown-item"
                          >
                            {{ level.title }}
                          </div>
                        </div>
                      </div>
                    </template>
                  </v-dropdown>
                  <button
                    v-if="canResetUrgencyLevel"
                    @click="resetUrgencyLevel"
                    class="btn btn-sm btn-outline-pending ml-2"
                  >
                    Отменить срочность
                  </button>
                </div>
              </div>

              <div class="box p-5 flex-1 mt-8">
                <div class="grid grid-cols-12 gap-6">
                  <div class="col-span-12 sm:col-span-3">
                    <div class="truncate sm:whitespace-normal text-inherit">
                      <span class="font-normal text-sm text-gray-500">
                        Срок
                      </span>
                      <div class="text-xl">{{ bid.bg_days }} дней</div>
                    </div>

                    <div class="truncate sm:whitespace-normal text-inherit">
                      <span class="font-normal text-sm text-gray-500">
                        Сумма
                      </span>
                      <div class="text-xl">
                        {{ bid.extended.exec_sum | priceFilter }}
                      </div>
                    </div>
                  </div>

                  <div class="col-span-12 sm:col-span-6">
                    <div class="truncate sm:whitespace-normal text-inherit">
                      <span class="font-normal text-sm text-gray-500">
                        Продукт
                      </span>
                      <div class="text-xl">
                        {{ ContractTypeEnum.from(bid.contract_type).getTitle() }}
                      </div>
                    </div>
                    <div class="truncate sm:whitespace-normal text-inherit">
                      <span class="font-normal text-sm text-gray-500">
                        Тип
                      </span>
                      <div class="text-xl">
                        {{ BidTypeEnum.from(bid.bg_type).getTitle() }}
                      </div>
                    </div>
                  </div>
                </div>
              </div>

              <client-bid-status-actions class="my-4 flex gap-2"/>

            </div>

          </div>

        </div>

      </div>
    </div>

    <div class=" mt-32 md:mt-0">
      <div
        class="bid-menu intro-y"
      >
        <div class="bid-menu_wrapper">

          <ul class="nav nav-link-tabs flex-col sm:flex-row lg:justify-start text-center sm:px-5">

            <li class="nav-item">
              <router-link
                :to="{name:'client-bid-card'}"
                class="nav-link py-4 cursor-pointer"
                exact-active-class="active"
                exact
              >
                <svg-home class="lucide w-4 h-4 mr-2"/>
                Карточка
              </router-link>
            </li>

            <li class="nav-item">
              <router-link
                :to="{name:'client-bid-new'}"
                class="nav-link py-4 cursor-pointer"
                exact-active-class="active"
                exact
              >
                <svg-edit class="lucide w-4 h-4 mr-2"/>
                Анкета
              </router-link>
            </li>

            <li
              v-if="showBalancesLink"
              v-tooltip="pageLinkTooltip('client-bid-new-balances')"
              :class="{disabled: isPageLinkDisabledByValidation('client-bid-new-balances')}"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-balances'}"
                class="nav-link py-4 cursor-pointer "
                exact-active-class="active"
                exact
              >
                <svg-finance class="lucide w-4 h-4 mr-2"/>
                Балансы
              </router-link>
            </li>

            <li
              v-tooltip="pageLinkTooltip('client-bid-new-documents')"
              :class="{disabled: isPageLinkDisabledByValidation('client-bid-new-documents')}"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-documents'}"
                class="nav-link py-4 cursor-pointer "
                exact-active-class="active"
                exact
              >
                <svg-file-text class="lucide w-4 h-4 mr-2"/>
                Документы
              </router-link>
            </li>

            <li
              v-if="isSigningLinkAvailable"
              v-tooltip="{content: signingPageLinkTooltip, html: true}"
              :class="{disabled: isSigningPageDisabled}"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-signing'}"
                class="nav-link py-4 cursor-pointer "
                exact-active-class="active"
                exact
              >
                <svg-key class="lucide w-4 h-4 mr-2"/>
                Подписание
              </router-link>
            </li>

            <li
              v-if="isOfferPageAvailable"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-offer'}"
                class="nav-link py-4 cursor-pointer "
                exact-active-class="active"
                exact
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide w-4 h-4 mr-2">
                  <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Выпуск
              </router-link>
            </li>

            <li
              v-if="showChangesLink"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-changes'}"
                class="nav-link py-4 cursor-pointer"
                exact-active-class="active"
                exact
              >
                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none"
                     stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"
                     class="lucide w-4 h-4 mr-2">
                  <path d="M20 21v-2a4 4 0 00-4-4H8a4 4 0 00-4 4v2"></path>
                  <circle cx="12" cy="7" r="4"></circle>
                </svg>
                Изменения в гарантию
              </router-link>
            </li>

            <li
              v-if="showChat"
              class="nav-item"
            >
              <router-link
                :to="{name:'client-bid-new-discussions'}"
                class="nav-link py-4 cursor-pointer"
                exact-active-class="active"
                exact
              >
                <svg-chat class="lucide w-4 h-4 mr-2"/>
                <span class="badge-count-container pr-4">
                  Чат
                  <span v-if="chatMessageCount" class="badge-count">
                    {{ chatMessageCount }}
                  </span>
                </span>
              </router-link>
            </li>

            <li
              v-if="showHistory"
              class="nav-item"
            >
              <router-link
                :to="{name: 'bid-history-new'}"
                class="nav-link py-4 cursor-pointer"
                exact-active-class="active"
                exact
              >
                <svg-history class="lucide w-4 h-4 mr-2"/>
                История
              </router-link>
            </li>

            <li v-if="isMultiBankMasterBid" class="nav-item">
              <router-link
                :to="{name:'client-bid-related-bids'}"
                class="nav-link py-4 cursor-pointer nowrap"
                exact-active-class="active"
                exact
              >
                <svg-link class="lucide w-4 h-4 mr-2"/>
                Связанные заявки
              </router-link>
            </li>

          </ul>
        </div>
      </div>
      <div class="mobile-wraper"/>
      <div v-if="fieldsLoaded">
        <bid-alerts/>
        <div class="grid grid-cols-12 gap-6 mt-8">
          <div
            :class="[showAttachedBankSlugs ? 'lg:col-span-8 2xl:col-span-9' : '']"
            class="col-span-12 pr-0 sm:pr-4"
          >
            <div v-if="isAccessibleOnlyInMultiBankMasterBid && !$store.getters['user/isAdmin']">
              Для работы с заявкой необходимо перейти в
              <router-link :to="{name: 'client-bid-new', params: {id: bid.multi_bank_parent_id}}">
                мастер заявку
              </router-link>
            </div>
            <router-view v-else/>
          </div>
          <div
            v-if="showAttachedBankSlugs"
            class="col-span-12 lg:col-span-4 2xl:col-span-3"
          >
            <div
              v-if="countFilledProgressBars"
              class="mb-4"
            >
              Вы можете подать в {{ countFilledProgressBars }} {{ message('bank', countFilledProgressBars) }}
            </div>
            <div
              @click="bankMenu = !bankMenu"
              class="block sm:hidden absolute bid-bank-list_button"
            >
              <svg-entity
                class="lucide w-8 h-8 cursor-pointer"
              />
            </div>
            <div
              class="box bid-bank-list"
              :class="{'open-bank-list':bankMenu}"
            >
              <div class="bid-bank-list_wrapper" v-click-outside="()=>{bankMenu = false}">
                <div class="truncate sm:whitespace-normal font-medium text-xl sm:text-2xl">
                  <span
                    @click="bankMenu = false"
                    class="sm:hidden absolute top-2 right-2"
                  >
                    <svg-x/>
                  </span>
                </div>
                <div
                  v-for="bidItem in bid.attachedBankSlugs"
                  :key="bidItem.bankSlug"
                  class="flex flex-col items-start bank-item"

                >
                  <div
                    class="bank-item_checkbox"
                  >
                    <div class="flex flex-col">
                      <div class="flex items-center">
                        <input
                          v-if="shouldDisplayBankCheckbox(bidItem)"
                          v-model="bid.selected_banks"
                          v-tooltip="getBankSelectionTooltip(bidItem)"
                          @change="saveSelectedBanksAndRevalidateWithLoader()"
                          :value="bidItem.bankSlug"
                          :id="'selectBank-'+bidItem.bankSlug"
                          :disabled="isBankSelectionDisabled(bidItem)"
                          type="checkbox"
                          class="mr-3"
                        >
                        <bank-logo :bank-slug="bidItem.bankSlug" class="mr-3"/>
                        <span class="text-lg font-normal">{{ getBankName(bidItem.bankSlug) }}</span>
                      </div>
                    </div>
                  </div>
                  <div class="flex">
                    <attached-bid-number :bid="bidItem" :display-as-link="shouldRenderBidLink(bidItem)"/>
                    <div v-tooltip="'Статус заявки'" class="ml-2"> - <b>{{ bidItem.statusTitle }}</b></div>
                  </div>
                  <div class="mt-3">
                    <!--                    <div v-tooltip="'Статус заявки'">Статус: <b>{{ bidItem.statusTitle }}</b></div>-->
                    <div v-tooltip="'Итоговая комиссия'">Комиссия: <b>{{ bidItem.finalCommission | priceFilter }}</b> ₽
                    </div>
                    <div
                      v-if="shouldRenderProgress(bidItem)"
                      :class="{'bid-processing-filled': isQuestionnaireProgressFilled(bidItem)}"
                    >
                      Заполнение: <span class="text-gray-500">{{ getQuestionnaireProgressString(bidItem) }}</span>
                    </div>
                    <div
                      v-if="shouldDisplayProcessingStatus(bidItem)"
                      class="mt-2"
                    >
                      <template v-if="shouldRenderBidLinkForProcessingStatus(bidItem.processingStatus)">
                        <router-link
                          :to="{name: 'client-bid-index-new', params: {id: bidItem.id}}"
                          class="bid-processing-status"
                          target="_blank"
                        >{{ BidProcessingStatusEnum.from(bidItem.processingStatus).getTitle() }}
                        </router-link>
                      </template>
                      <template v-else>
                        <span>{{ BidProcessingStatusEnum.from(bidItem.processingStatus).getTitle() }}</span>
                      </template>
                      <span
                        v-if="shouldDisplayProcessingStatusInfo(bidItem)"
                        class="ml-2"
                      >
                        <svg-info
                          v-tooltip="{content: getDisplayProcessingStatusTooltip(bidItem), html: true}"
                          class="lucide w-4 h-4 mr-2"
                        />
                      </span>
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
  <div v-else></div>
</template>

<script>
import { register as registerBidStore } from '@app/store/bid'
import { required, length, max_value, min_value, email, regex, is_not, min, numeric } from "vee-validate/dist/rules";
import { extend, localize } from "vee-validate";
import ru_not from "@app/util/validate/messages-empty.json";
import { mapActions, mapGetters } from "vuex";
import {
  BidStatusEnum,
  UrgencyLevelEnum,
  ContractTypeEnum,
  BidTypeEnum,
  BidProcessingStatusEnum
} from "@/js/api/Enums/EnumList";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import {
  notFuture,
  notTooOld,
  adult,
  validBik,
  validBankAccountNumber,
  notEmptyAddress,
  isVerifiedAddress,
  validSnils,
  notEmptyShare,
  shareholdersShareSumValid,
  greaterThanZero,
  validAssetsAndObligations,
  phoneWithoutMultiRepetitions,
  validInn,
  validPhone,
  validContactName,
  onlyCyrillic,
  okpd,
  okato,
} from '@app/util/validate/custom-rules';
import PageService from "@app/service/Page/PageService";
import BidBadges from "@app/components/Business/Bid/_components/BidBadges.vue";
import BidSaveMixin from '@app/modules/Client/Bid/mixins/bid-save';
import BidAlerts from "@app/components/Business/Bid/_components/BidAlerts.vue";
import SvgFileText from "@app/components/svg/SvgFileText.vue";
import SvgChat from "@app/components/svg/SvgChat.vue";
import SvgFinance from "@app/components/svg/SvgFinance.vue";
import SvgEdit from "@app/components/svg/SvgEdit.vue";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import SvgCircle from "@app/components/svg/SvgCircle.vue";
import SvgBurger from "@app/components/svg/SvgBurger.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import NotActualModal from "@app/components/Business/Modals/NotActualModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ApiBidService from "@/js/api/BidService";
import ApiBidServiceV2 from "@/js/api/Bid/BidService";
import SvgQuestionInCircle from "@app/components/svg/SvgQuestionInCircle.vue";
import SvgHistory from "@app/components/svg/SvgHistory.vue";
import { priceFilter } from "@app/util/filters";
import SvgEntity from "@app/components/svg/SvgEntity.vue";
import vClickOutside from "v-click-outside";
import SvgX from "@app/components/svg/SvgX.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import { is } from "date-fns/locale";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import _ from "lodash";
import { message } from "@app/util/i18n/numeral-messages";
import AttachedBidNumber from "@app/modules/Client/Bid/New/_components/AttachedBidNumber.vue";
import SvgHome from "@app/components/svg/SvgHome.vue";
import ClientBidStatusActions from "@app/modules/Client/Bid/New/ClientBidStatusActions.vue";
import ManagerBidStatusActions from "@app/Page/Bid/Show/Manager/Index/ManagerBidStatusActions.vue";

extend("required", required);
extend("length", length);
extend("max_value", max_value);
extend("min_value", min_value);
extend("min", min);
extend("email", email);
extend("regex", regex);
extend("notFuture", notFuture);
extend("notTooOld", notTooOld);
extend("validBik", validBik);
extend("validBankAccountNumber", validBankAccountNumber);
extend("adult", adult);
extend("notEmptyAddress", notEmptyAddress);
extend("isVerifiedAddress", isVerifiedAddress);
extend("validSnils", validSnils);
extend("is_not", is_not);
extend("notEmptyShare", notEmptyShare);
extend("shareholdersShareSumValid", shareholdersShareSumValid);
extend("validAssetsAndObligations", validAssetsAndObligations);
extend("greaterThanZero", greaterThanZero);
extend("phoneWithoutMultiRepetitions", phoneWithoutMultiRepetitions);
extend("validInn", validInn);
extend("validPhone", validPhone);
extend("validContactName", validContactName);
extend("onlyCyrillic", onlyCyrillic);
extend("numeric", numeric);
extend("okpd", okpd);
extend("okato", okato);
localize("ru_not", ru_not);

export default {
  name: "ClientBidIndex",
  components: {
    ManagerBidStatusActions,
    ClientBidStatusActions,
    SvgHome,
    AttachedBidNumber,
    SvgInfo,
    SvgKey,
    SvgLink,
    SvgX,
    SvgEntity,
    SvgHistory,
    SvgQuestionInCircle,
    SvgTrash,
    SvgBurger,
    SvgCircle,
    BankLogo,
    SvgEdit,
    SvgFinance, SvgChat, SvgFileText, BidAlerts, BidBadges,
    NotActualModal,
  },
  mixins: [BidSaveMixin],
  filters: {
    priceFilter,
  },
  directives: {
    clickOutside: vClickOutside.directive,
  },
  data() {
    return {
      BidStatusEnum,
      BidProcessingStatusEnum,
      bidLoaded: false,
      fieldsLoaded: false,
      bankMenu: false,
      urgencyLevelArray: UrgencyLevelEnum.array(),
      ContractTypeEnum,
      BidTypeEnum,
      pageService: new PageService(this.$store),
    }
  },
  computed: {
    is() {
      return is
    },
    ...mapGetters({
      bid: 'bid/bid',
      fieldList: 'bid/fieldList',
      balancesFieldList: 'bid/balancesFieldList',
      isEditable: 'bid/isEditable',
      integrationSettings: 'bid/integrationSettings',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      hasValidationErrors: 'bid/hasValidationErrors',
      hasValidationErrorsForPage: 'bid/hasValidationErrorsForPage',
      fillingProgress: 'bid/fillingProgress',
      isAccessibleOnlyInMultiBankMasterBid: 'bid/isAccessibleOnlyInMultiBankMasterBid',
    }),
    ...mapGetters('user', ['isAgent', 'isClient']),
    bidId() {
      return this.$route.params.id;
    },

    isVisiblePopup() {
      return this.bid.status === BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        && this.$store.getters['user/isAgent']
        && !this.$isMobile
        && !checkPromoPopupIngoreList(this.bid.principal.inn);
    },

    externalIdExist() {
      return !(this.bid.external_id === '0' || this.bid.external_id === null);
    },

    isOfferPageAvailable() {
      return this.pageService.shouldDisplayPageLink('client-bid-new-offer');
    },

    showBalancesLink() {
      return this.pageService.shouldDisplayPageLink('client-bid-new-balances');
    },

    isSigningLinkAvailable() {
      return this.pageService.shouldDisplayPageLink('client-bid-new-signing');
    },

    showChangesLink() {
      return this.pageService.shouldDisplayPageLink('client-bid-new-changes');
    },

    showChat() {
      if (this.bid.bank_slug === 'local') {
        return true
      }
      if (this.$store.getters['user/userForSign']) {
        return false
      }
      // у заявки нет идентификатора банка, поэтому скрываем чат
      if (this.bid.external_id === '0' || !this.integrationSettings.chat_enabled) {
        return false
      }
      return !this.bid.is_multi_bank_master_bid;
    },

    chatMessageCount() {
      return this.bid.chatMessages.filter(message => !message.is_viewed).length;
    },

    showHistory() {
      return this.$store.getters['user/isAgent'] || this.$store.getters['user/hasPermission'](['bids.history'])
    },

    showAttachedBankSlugs() {
      return false;
      return this.$route.name !== 'client-bid-related-bids';
    },

    /**
     * Доступно ли удаление заявки
     *
     * @returns {boolean}
     */
    isRemovable() {
      return this.bid.id != null && this.bid.status === BidStatusEnum.STATUS_DRAFT.id && !this.$store.getters['user/userForSign'];
    },

    /**
     * Можно ли перевести заявку в статус "Неактуальна"
     * @returns {boolean}
     */
    maybeNotActual() {
      return (
        this.bid.status !== BidStatusEnum.STATUS_CLIENT_DECLINED.id && // Если статус не Отказ клиента
        this.bid.status !== BidStatusEnum.STATUS_BANK_DECLINED.id && // Если статус не Отказ банка
        this.bid.status !== BidStatusEnum.STATUS_DRAFT.id && // Если статус не черновик
        this.bid.status !== BidStatusEnum.STATUS_RELEASED.id && // Если статус не БГ выдана
        this.bid.status !== BidStatusEnum.STATUS_CLOSED.id // Если статус не Закрыта
      );
    },

    showMenu() {
      return (
        this.isRemovable || this.maybeNotActual || this.canChangeUrgencyLevel
      );
    },

    canChangeUrgencyLevel() {
      if (!this.integrationSettings.urgency_level_update_enabled) {
        return false;
      }
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_PASSED_TO_BANK,
        BidStatusEnum.STATUS_REVIEW,
        BidStatusEnum.STATUS_RETURNED_TO_REWORK,
        BidStatusEnum.STATUS_PROPOSAL_PREPARATION,
        BidStatusEnum.STATUS_PROPOSAL_SENT,
        BidStatusEnum.STATUS_MATCHING,
        BidStatusEnum.STATUS_PROPOSAL_ACCEPTED
      );
    },

    canResetUrgencyLevel() {
      return this.bid.urgency_level !== UrgencyLevelEnum.DEFAULT.id;
    },

    urgencyLevelsList() {
      return UrgencyLevelEnum.array()
        .filter(level => level.id !== UrgencyLevelEnum.DEFAULT.id);
    },

    shouldDisplayRefusalReasons() {
      if (!this.bid.reasons_refusal) {
        return false;
      }
      return BidStatusEnum.from(this.bid.status).in(
        BidStatusEnum.STATUS_CLIENT_DECLINED,
      );
    },

    isMultiBank() {
      return this.isMultiBankMasterBid;
    },

    currentBankSlugs() {
      return this.bid.selected_banks;
    },

    isCurrentPageValidationPassed() {
      return !this.hasValidationErrorsForPage(this.$route.name);
    },

    signingPageEntryRestrictions() {
      const list = [];
      if (this.isPageLinkDisabledByValidation('client-bid-new-signing')) {
        list.push('Заполните предыдущие разделы');
      }
      if (!this.pageService.canViewPage('client-bid-new-signing')) {
        list.push('Раздел недоступен до прохождения автопроверок');
      }
      return list;
    },

    isSigningPageDisabled() {
      return this.signingPageEntryRestrictions.length > 0;
    },

    shouldDisplayBidStatus() {
      return !this.isMultiBankMasterBid;
    },

    previousInvalidPage() {
      return this.pageService.getPreviousInvalidPage(this.$route.name);
    },

    signingPageLinkTooltip() {
      return this.signingPageEntryRestrictions.join('<br>');
    },

    countFilledProgressBars() {
      if (!this.isEditable) {
        return false;
      }
      return _.sumBy(this.bid.attachedBankSlugs, bid => {
        return this.shouldCalculateProgressForBid(bid) && this.isQuestionnaireProgressFilled(bid) ? 1 : 0
      });
    },

  },
  created() {
    registerBidStore(this.$store);
    this.fillBid(this.bidId);
  },

  methods: {
    ...mapActions({
      loadBid: 'bid/loadBid',
      loadQuestionnaireFields: 'bid/loadQuestionnaireFields',
      loadBalancesFields: 'bid/loadBalancesFields',
      loadQuestionnairePackage: 'bid/loadQuestionnairePackage',
      loadPostScoringResult: 'bid/loadPostScoringResult',
      revalidateQuestionnaire: 'bid/revalidateQuestionnaire',
    }),
    getBankName,
    message,
    fillBid(bidId) {
      this.$loader.show();
      return this.$store.dispatch('bid/loadBid', bidId)
        .then(async () => {
          await Promise.all(
            [
              this.loadQuestionnaireFields(this.bid.id),
              this.loadBalancesFields(this.bid.id),
              this.loadQuestionnairePackage(this.bid.id),
            ]
          ).then(async () => {
            await this.revalidateQuestionnaire(this.currentBankSlugs);
            await this.handleFillingPostScoringResult();
          })
          this.fieldsLoaded = true;
        })
        .then(this.handleRouteAvailability)
        .then(() => this.bidLoaded = true)
        .finally(() => this.$loader.hide())
    },

    async handleRouteAvailability() {
      if (!this.pageService.canViewPage(this.$route.name)) {
        await this.$router.push({name: 'client-bid-new'});
      } else if (this.isPageLinkDisabledByValidation(this.$route.name)) {
        await this.$router.push({name: this.previousInvalidPage});
      }
      return Promise.resolve();
    },
    notActualConfirm() {
      return this.$refs.notActualModal.show({
        title: "Отправка заявки в отказ",
        confirmText: "Отправить в отказ",
        declineText: "Отменить",
        bidId: this.bid.id,
        confirmHandler: (data) => {
          this.$refs.notActualModal.hide();
          this.notActual(this.bid.id, data);
        },
      });
    },
    removeBidConfirm() {
      return ConfirmModal.show({
        title: "Удаление заявки",
        message: "Вы уверены, что хотите удалить заявку?",
        confirmHandler: () => {
          ConfirmModal.hide();
          this.removeBid(this.bid.id);
        },
      });
    },
    notActual(bidId, data) {
      return ApiBidService.notActual(bidId, data)
        .then(() => {
          this.$router.push({name: "bid-list"});
        })
        .catch((error) => {
          console.error(error);
        });
    },
    removeBid(bidId) {
      return ApiBidService.remove(bidId)
        .then(() => {
          this.$router.push({name: "bid-list"});
        })
        .catch((error) => {
          console.error(error);
        });
    },

    resetUrgencyLevel() {
      this.changeUrgencyLevel(UrgencyLevelEnum.DEFAULT.id);
    },

    /**
     * @param {string} urgencyLevel @see UrgencyLevelEnum.getId()
     * @returns {*}
     */
    changeUrgencyLevel(urgencyLevel) {
      this.$loader.show();

      return ApiBidServiceV2.changeUrgencyLevel(this.bid.id, urgencyLevel)
        .then(() => {
          this.bid.urgency_level = urgencyLevel;
        })
        .catch(e => {
          this.$toast.error("Произошла ошибка");
          console.error(e);
        })
        .finally(() => {
          this.$loader.hide();
        });
    },

    isPageLinkDisabledByValidation(pageName) {
      return !this.pageService.isPageAvailableByValidation(pageName);
    },

    pageLinkTooltip(pageName) {
      if (this.isPageLinkDisabledByValidation(pageName)) {
        return 'Заполните предыдущие разделы';
      }
      return '';
    },

    shouldDisplayProcessingStatus(bid) {
      if (!this.isMultiBankMasterBid && bid.id !== this.bid.id) {
        return false;
      }
      if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return false;
      }
      return !BidProcessingStatusEnum.from(bid.processingStatus).in(BidProcessingStatusEnum.FILLING);
    },

    shouldDisplayProcessingStatusInfo(bid) {
      if (bid.id === this.bid.id) {
        return false;
      }
      return this.getProcessingStatusNotifications(bid).length > 0;
    },

    getDisplayProcessingStatusTooltip(bid) {
      return this.getProcessingStatusNotifications(bid).join('<br>');
    },

    getProcessingStatusNotifications(bid) {
      if (bid.scoringErrors.length) {
        return bid.scoringErrors;
      }

      const processingStatus = BidProcessingStatusEnum.from(bid.processingStatus);

      if (processingStatus.equals(BidProcessingStatusEnum.REFILLING)) {
        return ['Обнаружились ошибки заполнения. Перейдите в заявку для устранения'];
      }

      if (bid.isDetachedFromMultiBank && processingStatus.equals(BidProcessingStatusEnum.READY_FOR_SIGN)) {
        return ['Перейдите в заявку для подписания в индивидуальном порядке']
      }

      return [];
    },

    handleFillingPostScoringResult() {
      if (this.isMultiBankMasterBid) {
        return Promise.resolve();
      }
      if (!this.isEditable) {
        return Promise.resolve();
      }
      //return this.loadPostScoringResult(this.bid.id);
    },

    shouldRenderBidLink(bid) {
      if (!this.isMultiBankMasterBid) {
        return false;
      }
      if (bid.isDetachedFromMultiBank) {
        return true;
      }
      if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
        return true;
      }
      return !BidProcessingStatusEnum.from(bid.processingStatus).in(BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.READY_FOR_SIGN);
    },

    isQuestionnaireProgressFilled(bid) {
      if (!this.fillingProgress[bid.bankSlug]) {
        return false;
      }
      return this.fillingProgress[bid.bankSlug].successFieldsAmount === this.fillingProgress[bid.bankSlug].totalFieldsAmount
        && !this.fillingProgress[bid.bankSlug].failedDocumentsAmount
    },

    getQuestionnaireProgressString(bid) {
      if (!this.fillingProgress[bid.bankSlug]) {
        return '0%';
      }
      const percentageFilled = ~~(this.fillingProgress[bid.bankSlug].successFieldsAmount / this.fillingProgress[bid.bankSlug].totalFieldsAmount * 100);

      const successDocumentsAmount = this.fillingProgress[bid.bankSlug].totalDocumentsAmount - this.fillingProgress[bid.bankSlug].failedDocumentsAmount;
      const totalDocumentsAmount = this.fillingProgress[bid.bankSlug].totalDocumentsAmount;

      return `${ percentageFilled }% (${ successDocumentsAmount }/${ totalDocumentsAmount })`;
    },

    shouldRenderProgress(bid) {
      if (!this.shouldCalculateProgressForBid(bid)) {
        return false;
      }
      return BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK);
    },

    async revalidateWithLoader() {
      this.$loader.show();
      try {
        await this.revalidateQuestionnaire(this.currentBankSlugs);
      } catch (e) {
        this.$toast.error('Ошибка валидации анкеты');
        console.error(e);
      }
      this.$loader.hide();
    },

    isBankSelectionDisabled(bid) {
      if (!BidProcessingStatusEnum.from(this.bid.processing_status).in(BidProcessingStatusEnum.FILLING)) {
        return true;
      }
      if (this.bid.selected_banks.length <= 1) {
        return this.bid.selected_banks.includes(bid.bankSlug);
      }
      return false;
    },

    saveSelectedBanksAndRevalidateWithLoader() {
      this.revalidateWithLoader();
      this.saveSelectedBanks();
    },

    saveSelectedBanks() {
      return ApiBidServiceV2.saveSelectedBanks(this.bid.id, this.bid.selected_banks)
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка сохранения выбранных банков');
        })
    },

    /**
     * @param {string} processingStatus
     */
    shouldRenderBidLinkForProcessingStatus(processingStatus) {
      if (!this.bid.isMultiBankMasterBid) {
        return false;
      }
      return processingStatus === BidProcessingStatusEnum.REFILLING.getId();
    },

    shouldCalculateProgressForBid(bid) {
      return bid.id === this.bid.id || this.isMultiBankMasterBid;
    },

    shouldDisplayBankCheckbox(bid) {
      return this.isMultiBankMasterBid || bid.bankSlug === this.bid.bank_slug;
    },

    getBankSelectionTooltip(bid) {
      if (!this.shouldDisplayProcessingStatus(bid) || this.isBankSelectionDisabled(bid)) {
        return null;
      }
      return 'Вы уверены?';
    },

  },

  async beforeRouteUpdate(to, from, next) {
    if (this.isEditable && to.params.shouldSave !== false) {
      if (this.pageService.shouldPersistAsync(to, from)) {
        this.debounceSave();
      }
    }
    next();
  },

  watch: {
    bidId(value) {
      this.fillBid(value);
    }
  }

}
</script>
<style lang="scss" scoped>
.nav-item-action {
  margin-left: auto;
}

.bid-menu {
  box-shadow: 0px 0px 10px 4px rgb(0 0 0 / 4%);
  margin-bottom: 1.25rem;
  transition: height .3s;
  transition-duration: .3s;
  border-radius: 15px;
  z-index: 99;

  .bid-menu_wrapper {
    position: relative;
    background-color: rgb(var(--color-white));
    border: 1px solid rgb(var(--color-gray-100));
    border-radius: 15px;
  }

  .nav-item {
    &.disabled {
      cursor: not-allowed;

      a.nav-link {
        pointer-events: none;
      }
    }
  }
}

.dark .bid-menu {
  border-color: transparent;
  background-color: rgb(var(--color-darkmode-800));
}

.urgency-controls {
  & * {
    margin-right: 0;
  }
}

.bid-bank-list {
  .bid-bank-list_wrapper {
    display: flex;
    padding: 1.5rem;
    flex-direction: column;

    .bank-item {
      &:not(:last-child) {
        border-bottom: 1px solid rgb(var(--color-gray-200));
        margin-bottom: 0.75rem;
        padding-bottom: 0.75rem;
      }

      &_checkbox {
        color: rgb(var(--color-black));
        font-size: 1.5rem;
        display: flex;
        align-items: center;
      }

      .bank-logo_small {
        width: 2em;
        height: 2em;
      }

      a.bid-processing-status {
        text-decoration: underline;
        color: rgb(var(--color-gray-500));
      }

      .bid-processing-filled {
        color: rgb(var(--color-green-500));
        font-weight: bold;

        span {
          color: rgb(var(--color-green-500));
        }
      }
    }
  }
}

@media (max-width: 768px) {
  .bid-bank-list_button {
    box-shadow: 0px 0px 4px 0 rgb(94 115 120);
    position: fixed;
    right: 10px;
    bottom: 120px;
    background-color: rgb(234 240 240);
    padding: 10px;
    width: 50px;
    height: 50px;
    border-radius: 10px;
    z-index: 100;
    color: rgba(94 115 120);
  }

  .bid-bank-list {
    display: none;
    position: fixed;
    bottom: 0px;
    right: 0px;
    left: 0px;
    height: 100%;
    z-index: 110;
    transition: top 0.4s ease-in-out;

    .bid-bank-list_wrapper {
      top: -1000px;
      background-color: rgb(var(--color-white));
    }

    &.open-bank-list {
      background-color: rgba(0, 0, 0, 0.4);
      display: flex;
      flex-direction: column;

      .bid-bank-list_wrapper {
        top: 0;
      }
    }
  }
}

@media (max-width: 480px) {
  .mobile-wraper {
    margin-bottom: 60px;
  }


  .bid-menu {
    position: fixed;
    top: 0;
    left: 0;
    right: 0;

    .bid-menu_wrapper {
      border-radius: 0;
    }

    .nav-link-tabs {

      .nav-link {
        height: 0;
        margin: 0;
        padding: 0 10px;
        border-width: 0;
        overflow: hidden;
        transition: height 400ms cubic-bezier(0.23, 1, 0.32, 1);
      }
    }

    &.bid-menu_open {
      background-color: rgba(0, 0, 0, 0.4);
      height: 100%;

      .nav-link-tabs {
        margin-top: 10px;
        margin-bottom: 10px;

        .nav-item-action {
          margin-top: 20px;
          margin-left: 0;
          border-top: 1px solid rgb(var(--color-gray-300));
        }

        .nav-link {
          height: auto;
          padding-top: 1rem;
          padding-bottom: 1rem;
          border-width: 4px;

          &.active {
            border-left-color: rgb(var(--color-primary) / var(--tw-border-opacity));
            border-right-color: rgb(var(--color-primary) / var(--tw-border-opacity));
            background-color: rgb(var(--color-primary) / 0.3);
            border-bottom-color: transparent;
          }
        }
      }
    }
  }
}

@media (max-width: 768px) {
  .short-info {
    &.text-left {
      text-align: left;
      padding-bottom: 1em;
    }
  }
}


.create-bid-dashboard {
  position: relative;
  padding-bottom: 32px;
}

.create-bid-dashboard-content {
  position: relative;
  z-index: 1;
}


.create-bid-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-content {
    width: 100%;
  }
}

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}

.create-bid-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 26px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.create-bid-dashboard-description {
  margin-top: 12px;
}


@media (max-width: 735.98px) {
  .create-bid-dashboard-image {
    display: none;
  }
}


@media (min-width: 736px) and (max-width: 1359.98px) {

  .create-bid-dashboard-image {
    height: 95%;
    transform: translateX(50%);
  }
}

</style>

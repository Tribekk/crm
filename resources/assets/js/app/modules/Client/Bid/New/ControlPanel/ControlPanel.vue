<template>
  <div>
    <div class="text-right mb-4">
      <a :href="downloadLog" target="_blank">Скачать лог</a>
    </div>

    <section
      class="box p-5"
    >
      <h3 class="text-lg font-medium">Данные заявки</h3>

      <div class="row mt-2 gap-y-4">
        <div class="col-sm-3">
          <yo-select
            v-model="bidData.status"
            @change="confirmStatusChange"
            :list="BidStatusEnum.array()"
            :disabled="bidStatusChangeDisabled"
            label="Статус"
            option-key="title"
            value-key="id"
          />
        </div>
        <div class="col-sm-3">
          <yo-select
            v-model="bidData.contract_type"
            @change="confirmContractTypeChange"
            :list="ContractTypeEnum.array()"
            :disabled="contractTypeChangeDisabled"
            label="Тип продукта"
            option-key="title"
            value-key="id"
          />
        </div>
        <div class="col-sm-3">
          <yo-select
            v-model="bidData.bg_type"
            @change="confirmBgTypeChange"
            :list="BidTypeEnum.array()"
            :disabled="bidTypeChangeDisabled"
            label="Тип заявки"
            option-key="title"
            value-key="id"
          />
        </div>
        <div class="col-sm-3">
          <yo-select
            v-model="bidData.bidding_law"
            @change="confirmBiddingLawChange"
            :list="BiddingLawEnum.array()"
            :disabled="biddingLawChangeDisabled"
            label="ФЗ"
            option-key="title"
            value-key="id"
          />
        </div>
        <div
          v-if="shouldDisplayMultiBidGroupInput"
          class="col-sm-3"
        >
          <yo-input
            v-model="bidData.multibid_group"
            @change="confirmMultiBidGroupChange"
            :disabled="isMultiBidGroupInputDisabled"
            type="number"
            label="№ групповой заявки"
            placeholder="Не указан"
          />
        </div>
        <div
          v-if="shouldDisplayMultiBankParentIdInput"
          class="col-sm-3"
        >
          <yo-input
            v-model="bidData.multi_bank_parent_id"
            @change="confirmParentBidIdChange"
            :disabled="isMultiBankParentIdInputDisabled"
            type="number"
            label="№ мастер-заявки"
            placeholder="Не указан"
          />
        </div>

      </div>

    </section>

    <section
      v-if="canClearCache"
      class="box p-5 mt-4"
    >
      <h3 class="text-lg font-medium">Управление кешем</h3>
      <yo-button
        @click="confirmClearCache"
        class="mt-2"
        class-list="btn-primary"
        label="Очистить кеш у текущей заявки"
      />
      <yo-button
        v-if="this.bid.multibid_group"
        @click="confirmClearCacheForGroup"
        class="mt-2"
        class-list="btn-primary"
        label="Очистить кеш у всей группы"
      />
    </section>

    <section
      class="box p-5 mt-4"
      v-if="canGetIntegrationData"
    >
      <h3 class="text-lg font-medium">Интеграция с банком</h3>
      <div class="row mt-2">
        <div class="col-sm-3">
          <yo-input
            v-model="integration.external_id"
            label="Внешний идентификатор"
          />
        </div>
        <div class="col-sm-3">
          <yo-select
            v-model="integration.credentials_version"
            :list="integration.credentials_versions"
            label="Версия внешнего аккаунта"
            option-key="mask"
            value-key="key"
          />
        </div>
        <div v-if="Object.entries(integration.foreign_state).length > 0">
          <accordion
            title="Состояние заявки"
          >
            {{ JSON.stringify(integration.foreign_state) }}
          </accordion>
        </div>
      </div>
      <yo-button
        @click="confirmIntegrationData"
        class="mt-2"
        class-list="btn-primary"
        label="Применить"
        :disabled="!canChangeIntegrationData"
      />
    </section>

    <section class="box p-5 mt-5">
      <h3 class="text-lg font-medium">Пользователь заявки</h3>
      <template v-if="dataLoaded">
        <p class="mt-2">
          <b>{{ info.fio }} ({{ info.email }})</b> - {{ UserTypeEnum.from(info.type).getTitle() }}
        </p>

        <hr class="my-3"/>

        <p>
          Сменить:
        </p>

        <div>
          <yo-select
            v-model="currentAgentUserId"
            :list="agents"
            label="Агент"
            option-key="name"
            value-key="user_id"
            class="flex-1"
          />
          <yo-button
            @click="confirmApplyAgent"
            :disabled="applyAgentButtonDisabled"
            label="Применить"
            class="mt-2 apply-button"
            class-list="btn-primary"
          />
        </div>
      </template>
      <line-loader v-else/>
    </section>

    <documents-section
      v-if="canSendDocumentsToBank"
      @on-send="confirmDocumentsSending"
      class="box p-5 mt-5"
    />

    <section
      v-if="canResetProcessingStatus"
      class="box p-5 mt-4"
    >
      <h3 class="text-lg font-medium">Статус отправки запроса в банк</h3>
      <div class="mt-2">

        <template v-if="this.bid.meta.postscoring_info.startedAt">
          <div>
            <span>Запрос отправлен:</span>&nbsp;
            <span>{{ this.bid.meta.postscoring_info.startedAt }}</span>
          </div>
          <div>
            <span>Ответ получен:</span>&nbsp;
            <span>{{ this.bid.meta.postscoring_info.finishedAt || 'Нет данных' }}</span>
          </div>
        </template>
        <template v-else>
          <span>Нет данных</span>
        </template>
        <div
          v-if="shouldDisplayResetProcessingStatusButton"
        >
          <div
            v-tooltip="'Суб. статус заявки будет переведен на \'Заполнение\''"
            class="inline-block"
          >
            <yo-button
              @click="confirmResetProcessingStatus"
              class="mt-2"
              class-list="btn-primary"
              label="Сбросить суб. статус"
            />
          </div>
        </div>
      </div>
    </section>

  </div>
</template>

<script>
import YoButton from "@app/components/_ui/YoButton.vue";
import {
  BidStatusEnum,
  BidTypeEnum,
  ContractTypeEnum,
  BiddingLawEnum,
  UserTypeEnum,
  BidPackageTypeEnum, BidProcessingStatusEnum
} from "@/js/api/Enums/EnumList";
import { mapActions, mapGetters } from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import PromptModal from "@app/components/_ui/Modals/PromptModal";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import ApiControlPanelService from "@/js/api/Bid/ControlPanelService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import ApiBidService from "@/js/api/Bid/BidService";
import YoInput from "@app/components/_ui/YoInput.vue";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import DocumentsSection from "@app/modules/Client/Bid/New/ControlPanel/DocumentsSection/DocumentsSection.vue";
import {handleRequestException} from "@app/util/helper";
import {parseISO, differenceInMinutes} from "date-fns";

export default {
  name: "ControlPanel",
  components: {DocumentsSection, Accordion, YoInput, LineLoader, YoButton, YoSelect,},
  data() {
    return {
      bidData: {
        status: null,
        contract_type: null,
        bg_type: null,
        bidding_law: null,
        multibid_group: null,
        multi_bank_parent_id: null,
      },
      info: {
        user_id: null,
        fio: null,
        email: null,
        type: null,
      },
      integration: {
        external_id : null,
        credentials_version: null,
        credentials_versions: [],
        foreign_state: {},
      },
      UserTypeEnum,
      currentAgentUserId: null,
      agents: [],
      dataLoaded: false,
      BidStatusEnum,
      ContractTypeEnum,
      BidTypeEnum,
      BiddingLawEnum,
    }
  },
  computed: {

    ...mapGetters({
      bid: 'bid/bid',
    }),

    bidStatusChangeDisabled() {
      return !this.$store.getters['user/hasPermission'](['bid-control-panel.status.change']);
    },

    contractTypeChangeDisabled() {
      return !this.$store.getters['user/hasPermission'](['bid-control-panel.contract_type.change']);
    },

    bidTypeChangeDisabled() {
      return !this.$store.getters['user/hasPermission'](['bid-control-panel.bg_type.change']);
    },

    biddingLawChangeDisabled() {
      return !this.$store.getters['user/hasPermission'](['bid-control-panel.bidding_law.change']);
    },

    canClearCache() {
      return this.$store.getters['user/hasPermission'](['bid-control-panel.cache.clear']);
    },

    canGetIntegrationData() {
      return this.$store.getters['user/hasPermission'](['bid-control-panel.integration_data.get']);
    },

    canChangeIntegrationData() {
      return this.$store.getters['user/hasPermission'](['bid-control-panel.integration_data.update']);
    },

    canSendDocumentsToBank() {
      return this.$store.getters['user/hasPermission'](['bid-control-panel.documents.send-to-bank']);
    },

    applyAgentButtonDisabled() {
      return this.info.user_id === this.currentAgentUserId
        || this.currentAgentUserId === null;
    },

    downloadLog(){
      return this.$server.downloadUrl(`/bids/${this.bid.id}/debug/logs`);
    },

    shouldDisplayMultiBidGroupInput() {
      return !this.bid.is_multi_bank_master_bid;
    },

    isMultiBidGroupInputDisabled() {
      return !(this.$store.getters['user/hasPermission'](['bid-control-panel.multibid_group.change'])
        && this.bid.multi_bank_parent_id === null);
    },

    shouldDisplayMultiBankParentIdInput() {
      return !this.bid.is_multi_bank_master_bid;
    },

    isMultiBankParentIdInputDisabled() {
      return !(this.$store.getters['user/hasPermission'](['bid-control-panel.multi-bank-parent-id.change'])
        && this.bid.multibid_group === null);
    },

    canResetProcessingStatus() {
      return this.$store.getters['user/hasPermission'](['bid-control-panel.reset-processing-status']);
    },

    shouldDisplayResetProcessingStatusButton() {
      if (!BidProcessingStatusEnum.from(this.bid.processing_status).equals(BidProcessingStatusEnum.WAITING_FOR_BANK)) {
        return false;
      }
      if (this.bid.meta.postscoring_info.finishedAt)  {
        return false;
      }
      const startedAt = parseISO(this.bid.meta.postscoring_info.startedAt);
      return differenceInMinutes(new Date, startedAt) > 5;
    },

  },
  created() {
    this.fillBidData();
    Promise.all(
      [
        this.fillUserInfo(),
        this.fillBidPossibleAgents(),
      ]
    ).then(() => {
      const currentAgent = this.agents.find(agent => agent.user_id === this.info.user_id);
      if (currentAgent) {
        this.currentAgentUserId = currentAgent.user_id;
      }
    }).finally(() => this.dataLoaded = true);

    if (this.canGetIntegrationData) {
      this.fillIntegrationData()
    }
  },
  methods: {

    ...mapActions({
      loadBid: 'bid/loadBid',
      loadQuestionnaireFields: 'bid/loadQuestionnaireFields',
      loadBalancesFields: 'bid/loadBalancesFields',
    }),

    async reloadBid() {
      this.$loader.show();

      await this.loadBid(this.bid.id);
      await this.loadQuestionnaireFields(this.bid.id);
      await this.loadBalancesFields(this.bid.id);

      this.fillBidData();

      this.$loader.hide();
    },

    fillBidData() {
      this.bidData = {
        status: this.bid.status,
        contract_type: this.bid.contract_type,
        bg_type: this.bid.bg_type,
        bidding_law: this.bid.bidding_law,
        multibid_group: this.bid.multibid_group,
        multi_bank_parent_id: this.bid.multi_bank_parent_id,
      };
    },

    confirmStatusChange() {
      return PromptModal.show({
        title: 'Изменение статуса заявки',
        message: 'Введите причину изменения статуса',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.status = this.bid.status;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeBidStatus(comment);
        },
        clickOutside: false,
      });
    },

    confirmContractTypeChange() {
      return PromptModal.show({
        title: 'Изменение типа продукта',
        message: 'Введите причину изменения типа продукта',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.contract_type = this.bid.contract_type;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeBidContractType(comment);
        },
        clickOutside: false,
      });
    },

    confirmBgTypeChange() {
      return PromptModal.show({
        title: 'Изменение типа заявки',
        message: 'Введите причину изменения типа заявки',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.bg_type = this.bid.bg_type;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeBidType(comment);
        },
        clickOutside: false,
      });
    },

    confirmBiddingLawChange() {
      return PromptModal.show({
        title: 'Изменение ФЗ',
        message: 'Введите причину изменения ФЗ',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.bidding_law = this.bid.bidding_law;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeBiddingLaw(comment);
        },
        clickOutside: false,
      });
    },

    confirmMultiBidGroupChange() {
      return PromptModal.show({
        title: 'Изменение номера',
        message: 'Введите причину изменения номера групповой заявки',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.multibid_group = this.bid.multibid_group;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeMultiBidGroup(comment);
        },
        clickOutside: false,
      });
    },

    confirmParentBidIdChange() {
      return PromptModal.show({
        title: 'Изменение номера',
        message: 'Введите причину изменения номера мастер зявки',
        allowSendOnEmpty: false,
        declineText: 'Отмена',
        declineHandler: () => {
          this.bidData.multi_bank_parent_id = this.bid.multi_bank_parent_id;
          PromptModal.hide();
        },
        confirmHandler: async comment => {
          await this.changeParentBidId(comment);
        },
        clickOutside: false,
      });
    },

    confirmClearCache() {
      return ConfirmModal.show({
        title: 'Очистка кеша',
        message: 'Будет сброшен кеш полей анкеты и кеш списка документов. Продолжить?',
        confirmText: 'Да',
        declineText: 'Отмена',
        confirmHandler: async () => {
          await this.clearCache();
        }
      })
    },

    confirmClearCacheForGroup() {
      return ConfirmModal.show({
        title: 'Очистка кеша',
        message: 'Будет сброшен кеш полей анкеты и кеш списка документов <b>для всех заявок</b> в группе. Продолжить?',
        confirmText: 'Да',
        declineText: 'Отмена',
        confirmHandler: async () => {
          await this.clearCacheForGroup();
        }
      })
    },

    confirmIntegrationData() {
      return ConfirmModal.show({
        title: 'Изменение интеграционных данных',
        message: 'Интеграционные данные будут изменены. Это может нарушить работу заявки. Продолжить?',
        confirmText: 'Да',
        declineText: 'Отмена',
        confirmHandler: async () => {
          await this.updateIntegrationData();
        }
      })
    },

    /**
     * @param {array} packageList
     * @param {array} bidList
     * @returns {null}
     */
    confirmDocumentsSending({packageList, bidList}) {
      const packageNamesString = packageList
        .map(packageName => BidPackageTypeEnum.from(packageName).getTitle())
        .join(', ');

      const bidsString = bidList
        .map(bid => bid.numberRequest)
        .join(', ');

      const bidIds = bidList
        .map(bid => bid.id);

      return ConfirmModal.show({
        title: 'Отправка документов',
        message: `В банк будут отправлены <b>документы</b> и <b>подписанные файлы</b>
                    из пакетов: <b>${packageNamesString}</b>.<br />По заявкам <b>${bidsString}</b. Продолжить?`,
        confirmText: 'Отправить',
        declineText: 'Отмена',
        confirmHandler: async () => {
          await this.sendDocumentsPackagesToBank(packageList, bidIds);
        }
      });

    },

    confirmResetProcessingStatus() {
      let message;
      if (this.bid.is_multi_bank_master_bid) {
        message = 'Будет сброшен суб. статус у всех дочерних заявок. Продолжаем?'
      } else {
        message = 'Будет сброшен суб. статус у текущей заявки. Продолжаем?'
      }

      return ConfirmModal.show({
        title: 'Отправка документов',
        message,
        confirmText: 'Да',
        declineText: 'Отмена',
        confirmHandler: async () => {
          await this.resetProcessingStatus();
        }
      });
    },

    changeBidStatus(comment) {
      this.$loader.show();
      return ApiControlPanelService.changeStatus(this.bid.id, {status: this.bidData.status, comment})
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    changeBidContractType(comment) {
      this.$loader.show();
      return ApiControlPanelService.changeContractType(this.bid.id, {
        contract_type: this.bidData.contract_type,
        comment
      })
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    changeBidType(comment) {
      this.$loader.show();
      return ApiControlPanelService.changeBidType(this.bid.id, {bg_type: this.bidData.bg_type, comment})
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    changeBiddingLaw(comment) {
      this.$loader.show();
      return ApiControlPanelService.changeBiddingLaw(this.bid.id, {bidding_law: this.bidData.bidding_law, comment})
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    changeMultiBidGroup(comment) {
      this.$loader.show();
      const multiBidGroup = this.bidData.multibid_group || null;
      return ApiControlPanelService.changeMultiBidGroup(this.bid.id, {multibid_group: multiBidGroup, comment})
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          handleRequestException(e, this.$toast);
        })
        .finally(() => this.$loader.hide())
    },

    changeParentBidId(comment) {
      this.$loader.show();
      const multiBankParentId = this.bidData.multi_bank_parent_id || null;
      return ApiControlPanelService.changeParentBidId(this.bid.id, {multi_bank_parent_id: multiBankParentId, comment})
        .then(() => {
          this.$toast.success('Успешно');
          PromptModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          handleRequestException(e, this.$toast);
        })
        .finally(() => this.$loader.hide())
    },

    clearCache() {
      this.$loader.show();
      return ApiControlPanelService.clearCache(this.bid.id)
        .then(() => {
          this.$toast.success('Успешно');
          ConfirmModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    clearCacheForGroup() {
      this.$loader.show();
      return ApiControlPanelService.clearCacheForGroup(this.bid.id)
        .then(() => {
          this.$toast.success('Успешно');
          ConfirmModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    fillIntegrationData() {
      return ApiControlPanelService.getIntegrationData(this.bid.id)
        .then((result) => {
          this.integration.credentials_version = result.integration.integrationInfo.credentials_version
          this.integration.credentials_versions = result.credentialsVersions
          this.integration.foreign_state = result.integration.foreignState
          this.integration.external_id = result.integration.externalId
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка загрузки интеграционных данных');
        })
    },

    updateIntegrationData() {
      this.$loader.show();
      return ApiControlPanelService.changeIntegrationData(this.bid.id, {
        external_id: this.integration.external_id,
        credentials_version: this.integration.credentials_version,
      })
        .then(() => {
          this.$toast.success('Успешно');
          ConfirmModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide())
    },

    resetProcessingStatus() {
      this.$loader.show();
      return ApiControlPanelService.resetProcessingStatus(this.bid.id)
        .then(() => {
          this.$toast.success('Успешно');
          ConfirmModal.hide();
          this.reloadBid();
        })
        .catch(e => {
          handleRequestException(e, this.$toast);
        })
        .finally(() => this.$loader.hide())
    },

    fillUserInfo() {
      return ApiBidService.getBidUserInfo(this.bid.id)
        .then(info => this.info = info)
    },

    fillBidPossibleAgents() {
      return ApiBidService.getBidPossibleAgents(this.bid.id)
        .then((list) => this.agents = list)
    },

    confirmApplyAgent() {
      return ConfirmModal.show({
        title: 'Назначение агента',
        message: 'Привязать выбранного агента к заявке?',
        confirmText: 'Да',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.applyAgent();
        }
      });
    },

    applyAgent() {
      this.$loader.show();
      return ApiBidService.setUserForBid(this.bid.id, this.currentAgentUserId)
        .then(() => {
          this.$toast.success('Успешно');
          this.fillUserInfo();
        })
        .catch(() => {
          this.$toast.error('Ошибка');
        })
        .finally(() => this.$loader.hide());
    },

    sendDocumentsPackagesToBank(packageList, bidList) {
      this.$loader.show();
      return ApiControlPanelService.sendDocumentsPackagesToBank(this.bid.id, packageList, bidList)
        .then(() => {
          this.$toast.success('Успешно');
          ConfirmModal.hide();
        })
        .catch(e => {
          if (e?.response?.status === 400 && e.response?.data?.data?.message) {
            this.$toast.error(e.response.data.data.message);
          } else {
            console.error(e);
            this.$toast.error('Произошла ошибка');
          }
        })
        .finally(() => this.$loader.hide())
    },

  },
}
</script>

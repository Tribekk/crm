<template>
  <div>
    <modal ref="bidTaskModal" size="90" :click-outside="false">
      <template v-slot:customBody>
        <div class="task-page">
          <button @click="hide" type="button" class="close">
            <svg-x/>
          </button>

          <div class="task-wrapper grid grid-cols-12">
            <div class="task-card col-span-12 md:col-span-4 lg:col-span-3">
              <div class="p-5 task-card_header bg-primary">
                <h2 class="font-medium text-2xl mr-auto">
                  Заявка {{ bidInfo.numberRequest }}
                </h2>
                <h3 class="font-medium text-base mr-auto text-gray-700">
                  {{ bidInfo.clientShortName }}
                </h3>
                <h3 class="font-medium text-base mr-auto text-gray-700">
                  ИНН {{ bidInfo.clientInn }}
                </h3>
              </div>
              <div class="py-5 border-r">
                <div class="px-7">
                  <div class="flex items-center">
                    <div class="mr-auto text-base font-light">
                      Тип заявки
                    </div>
                    <div class="text-base font-normal">
                      {{ getContractTypeName(bidInfo.contractType) }}
                    </div>
                  </div>

                  <div class="mt-2 flex items-center">
                    <div class="mr-auto text-base font-light text-gray-700">
                      Сумма
                    </div>
                    <div class="text-base font-normal">
                      {{ bidInfo.execSum | priceFilter }}
                    </div>
                  </div>

                  <div class="mt-2 flex items-center">
                    <div class="mr-auto text-base font-light text-gray-700">
                      Статус
                    </div>
                    <div
                      v-if="bidInfo.status !== undefined"
                      class="text-base font-normal"
                    >
                      {{ BidStatusEnum.from(bidInfo.status).getTitle() }}
                    </div>
                  </div>
                </div>

                <div class="box mt-6 mx-4 p-4">
                  <div class="mr-auto text-lg font-light flex items-center">
                    <svg-agent-gold
                      v-if="agentInfo.priorityStatus === AgentPriorityStatusesEnum.GOLD.id"
                      v-tooltip="'GOLD аккаунт'"
                      width="30" height="30"
                      class="mr-3"
                    />
                    {{ agentInfo.fio }}
                  </div>

                  <div class="mt-3 text-base font-light text-gray-700">
                    Компания
                  </div>
                  <div class="text-base font-normal">
                    {{ agentInfo.companyShortName }}
                  </div>

                  <div class="mt-3 border-t pt-4 flex items-center">
                    <div class="mr-auto text-base font-light">
                      Телефон
                    </div>
                    <div class="text-base font-normal">
                      {{ agentInfo.phone }}
                    </div>
                  </div>

                  <div class="mt-2 flex items-center">
                    <div class="mr-auto text-base font-light">
                      Email
                    </div>
                    <div class="text-base font-normal">
                      {{ agentInfo.email }}
                    </div>
                  </div>
                </div>

                <div
                  class="mt-6 lg:mt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-0  pt-5 lg:pt-0">
                  <div class="text-center rounded-md w-20 py-3">
                    <div class="font-medium text-primary text-xl">
                      {{ agentInfo.stats?.total }}
                    </div>
                    <div class="text-slate-500">Заявок</div>
                  </div>
                  <div class="text-center rounded-md w-20 py-3">
                    <div class="font-medium text-primary text-xl">
                      {{ agentInfo.stats?.released }}
                    </div>
                    <div class="text-slate-500">Выдано</div>
                  </div>
                  <div class="text-center rounded-md w-20 py-3">
                    <div class="font-medium text-primary text-xl">
                      {{ agentInfo.stats?.work }}
                    </div>
                    <div class="text-slate-500">В работе</div>
                  </div>
                </div>

                <div class="mx-4 mt-4">
                  <button
                    @click.prevent.stop="$refs.agentTaskModal.show(agentInfo)"
                    class="btn btn-primary w-full"
                  >
                    Задачи по агенту
                  </button>
                </div>
              </div>
            </div>

            <div class="task-body col-span-12 md:col-span-8 lg:col-span-9 relative">
              <div class="flex flex-col justify-space-between h-full">
                <div class="flex-1 pl-5 pr-10 flex flex-col justify-space-between">
                  <div
                    v-if="!loading"
                    class="flex flex-col"
                  >
                    <template v-for="record in currentPageList">
                      <record-factory :record="record" :key="record.id"/>
                    </template>
                  </div>
                  <line-loader
                    v-else
                    class="p-5"
                  />
                  <yo-pagination
                    v-if="totalPagesAmount > 1 && !loading"
                    v-model="pagination.currentPage"
                    :page-count="totalPagesAmount"
                    class="mb-4"
                  />
                </div>
              </div>
              <button
                @click="$refs.sellingCreateTaskModal.show(bid)"
                class="btn btn-primary absolute right-3 bottom-3"
              >
                + Новая
              </button>
            </div>

          </div>
        </div>
      </template>

    </modal>
    <selling-task-agent-modal ref="agentTaskModal"/>
    <selling-create-task-modal
      ref="sellingCreateTaskModal"
      @newTask="loadWholeHistory"
    />
  </div>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import SvgAgentGold from "@app/components/svg/SvgAgentGold.vue";
import SvgX from "@app/components/svg/SvgX.vue";
import SellingTaskAgentModal from "@app/modules/Base/SellingTask/ShowTask/SellingTaskAgentModal.vue";
import ApiSellingTasksService from "@/js/api/SellingTasksService";
import RecordFactory from "@app/modules/Base/SellingTask/ShowTask/_components/RecordFactory.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import { getContractTypeName } from "@/js/api/Enums/ContractTypesEnum";
import { priceFilter } from "@app/util/filters";
import { BidStatusEnum } from "@/js/api/Enums/EnumList";
import AgentPriorityStatusesEnum from "@/js/api/Enums/AgentPriorityStatusesEnum";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SellingCreateTaskModal from "@app/modules/Base/SellingTask/ShowTask/SellingCreateTaskModal.vue";

export default {
  name: "SellingTaskModal",
  components: {
    SellingCreateTaskModal,
    LineLoader,
    YoPagination,
    RecordFactory,
    SellingTaskAgentModal,
    SvgX,
    SvgAgentGold,
    Modal,
  },
  filters: {
    priceFilter,
  },
  computed: {

    // Тут перемешиваем историю статусов заявки и историю задач, и упорядочиваем по dateTime
    // Чтобы отрендерить в одном цикле
    renderList() {
      const sort = (a, b) => {
        return a.dateTime > b.dateTime ? 1 : -1;
      }
      return this.bidTasksList.concat(this.bidHistory)
        .sort(sort);
    },

    recordsByPage() {
      const pages = [];
      let pageRecords = [];

      let recordsCounter = 0;
      let historyCounter = 0;

      for (const record of this.renderList) {
        if (record.type === 'STATUS_RECORD') {
          historyCounter++;
          if (historyCounter % this.pagination.bidStatusesPerRecord === 0) {
            recordsCounter++;
          }
        } else {
          recordsCounter++;
        }
        if (recordsCounter !== 0 && recordsCounter % this.pagination.recordsPerPage === 0) {
          pages.push(pageRecords);
          pageRecords = [];
        }
        pageRecords.push(record);
      }

      if (pageRecords.length > 0) {
        pages.push(pageRecords);
      }

      return pages;
    },

    currentPageList() {
      return this.recordsByPage[this.pagination.currentPage - 1];
    },

    totalPagesAmount() {
      return this.recordsByPage.length;
    },

  },
  data() {
    return {
      loading: false,
      BidStatusEnum,
      AgentPriorityStatusesEnum,
      bid: null,
      bidTasksList: [],
      bidHistory: [],
      pagination: {
        currentPage: 1,
        recordsPerPage: 5,
        // Строки с текстом о смене статуса занимают в высоту меньше чем строка с инфо о задаче
        // Тут указываем сколько строк смены статуса будут считаться за 1 запись, для постраничного вывода
        bidStatusesPerRecord: 3,
      },
      responsibleList: [],
      isOpen: false,
      bidInfo: {},
      agentInfo: {},
    }
  },
  created() {
  },
  methods: {
    getContractTypeName,

    show(bid) {
      this.bid = bid;
      this.$refs.bidTaskModal.show();
      this.loadWholeHistory();
      this.loadResponsibleList();
      this.loadBidInfo();
      this.loadBidAgentInfo();
    },

    hide() {
      this.$refs.bidTaskModal.hide()
    },

    async loadWholeHistory() {
      this.loading = true;
      try {
        await this.getTasksForBid();
        await this.getBidHistory();
      } catch (e) {
        console.error(e);
      }
      this.loading = false;
    },

    getTasksForBid() {
      return ApiSellingTasksService.getListByBid(this.bid.id)
        .then(list => this.bidTasksList = list)
    },

    getBidHistory() {
      return ApiSellingTasksService.getBidHistory(this.bid.id)
        .then(history => this.bidHistory = history)
    },

    /**
     * Получить список пользователей для списка ответственных
     *
     * @returns {*}
     */
    loadResponsibleList() {
      return ApiSellingTasksService.getResponsibleList()
        .then(usersList => this.responsibleList = usersList);
    },

    loadBidInfo() {
      return ApiSellingTasksService.getBidInfo(this.bid.id)
        .then(info => this.bidInfo = info)
    },

    loadBidAgentInfo() {
      return ApiSellingTasksService.getBidAgentInfo(this.bid.id)
        .then(info => this.agentInfo = info)
    },

  }
}
</script>

<style lang="scss" scoped>
.task-page {
  border-radius: 20px;
  background-color: rgb(var(--color-white));
  border: 1px solid var(--color-gray-300);

  .task-wrapper {
    .task-card_header {
      border-top-left-radius: 20px;
    }
  }

  .close {
    position: absolute;
    z-index: 9999;
    top: 10px;
    right: 10px;
    border: 0;
    padding: 1rem;
    margin: -1rem -1rem -1rem auto;
    cursor: pointer;
    color: rgb(var(--color-gray-300));
    background-color: transparent;
    opacity: .5;
  }

  .task-message-textarea {
    &._error {
      &::placeholder {
        color: rgb(var(--color-red-700));
      }
    }
  }

}

@media (max-width: 480px) {
  .task-page {
    border-radius: 0;
    border: 0;
  }
}
</style>

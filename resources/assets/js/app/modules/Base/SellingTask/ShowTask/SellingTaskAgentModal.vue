<template>
  <modal ref="agentTaskModal" size="90" :click-outside="false">
    <template v-slot:customBody>
      <div class="task-page">
        <button @click="hide" type="button" class="close">
          <svg-x/>
        </button>

        <div class="task-wrapper grid grid-cols-12 ">
          <div class="task-card col-span-12 md:col-span-4 lg:col-span-3 h-full border-r ">
            <div class="p-5 task-card_header bg-primary">
              <h2 class="font-medium text-2xl mr-auto">
                <svg-agent-gold
                  v-if="agentInfo.priorityStatus === AgentPriorityStatusesEnum.GOLD.id"
                  v-tooltip="'GOLD аккаунт'"
                  width="30" height="30"
                  class="mr-3"
                />
                {{ agentInfo.fio }}
              </h2>
              <h3 class="font-medium text-base mr-auto text-gray-700">
                {{ agentInfo.companyShortName }}
              </h3>
            </div>
            <div class="py-5 ">
              <h4 class="mx-4 text-base">
                Контакты
              </h4>
              <div class="box mt-3 mx-4 p-4">
                <div class="flex items-center">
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

            </div>
          </div>

          <div class="task-body col-span-12 md:col-span-8 lg:col-span-9">
            <div class="flex flex-col justify-space-between h-full pt-4 pb-6">
              <div class="flex-1 px-5">
                <div
                  v-if="!loading"
                  class="flex flex-col"
                >
                  <template v-for="task in currentPageTasks">
                    <div :key="task.id">
                      <div
                        class="text-gray-800 text-base mt-4"
                      >
                        Заявка {{ task.numberRequest }}
                      </div>
                      <task-record
                        :status="task.status"
                        :message="task.message"
                        :responsible="task.responsible"
                        :date-time="task.dateTime"
                      />
                    </div>
                  </template>
                </div>
                <line-loader v-else />
                <yo-pagination
                  v-if="totalPagesAmount > 1"
                  v-model="pagination.currentPage"
                  :page-count="totalPagesAmount"
                />
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>

  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import SvgAgentGold from "@app/components/svg/SvgAgentGold.vue";
import SvgX from "@app/components/svg/SvgX.vue";
import AgentPriorityStatusesEnum from "@/js/api/Enums/AgentPriorityStatusesEnum";
import ApiSellingTasksService from "@/js/api/SellingTasksService";
import TaskRecord from "@app/modules/Base/SellingTask/ShowTask/_components/TaskRecord.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: "SellingTaskAgentModal",
  components: {LineLoader, YoPagination, TaskRecord, SvgX, SvgAgentGold, Modal},

  computed: {

    currentPageTasks() {
      const start = (this.pagination.currentPage - 1) * this.pagination.recordsPerPage;
      const end = start + this.pagination.recordsPerPage;

      return this.tasksList.slice(start, end);
    },

    totalPagesAmount() {
      return Math.ceil(this.tasksList.length / this.pagination.recordsPerPage);
    },

  },

  data() {
    return {
      loading: false,
      AgentPriorityStatusesEnum,
      agentInfo: null,
      tasksList: [],
      pagination: {
        currentPage: 1,
        recordsPerPage: 4,
      },
    }
  },

  methods: {

    show(agentInfo) {
      this.agentInfo = agentInfo;
      this.loadTasks();
      this.$refs.agentTaskModal.show()
    },

    hide() {
      this.$refs.agentTaskModal.hide()
    },

    loadTasks() {
      this.loading = true;
      this.tasksList = [];
      return ApiSellingTasksService.getListByAgent(this.agentInfo.id)
        .then(list => this.tasksList = list)
        .finally(() => this.loading = false);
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
}

@media (max-width: 480px) {
  .task-page {
    border-radius: 0px;
    border: 0;
  }
}
</style>

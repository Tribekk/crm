<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'selling-tasks'}">Задачи</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>
    <div class="content-wrapper">
      <div class="content-head">
        <div>
          <div class="text-gray-500">
            Наименование
          </div>
          <h2 v-if="task" class="content-head_title">
            {{ task.title }}
          </h2>
        </div>
      </div>

      <div v-if="task" class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12 lg:col-span-8 2xl:col-span-9">
          <div class="box">
            <div class="flex items-center px-5 py-5 sm:py-3 border-b">
              <h2 class="font-light text-base mr-auto">
                Задача № {{ task.id }} - {{ task.title }}
              </h2>
            </div>
            <div class="p-5">
              {{ task.message }}
            </div>
            <div class="flex items-center px-5 py-5 sm:py-3 border-t">
          <span
            v-tooltip="getButtonTooltip(task)"
          >
                <yo-button
                  @click="confirmStatusChange(task)"
                  :label="getButtonLabel(task)"
                  :class-list="getButtonClassList(task)"
                  :disabled="taskButtonDisabled(task)"
                />
              </span>
            </div>
          </div>

          <div class="mt-6">
            <ul class="nav nav-tabs" role="tablist">
              <li
                class="nav-item"
                role="presentation"
              >
                <div
                  @click="activeTab = 1"
                  :class="{active: activeTab === 1}"
                  class="nav-link"
                  role="presentation"
                >
                  Комментарии задачи ({{ commentTaskCount }})
                </div>
              </li>
              <li
                class="nav-item"
                role="presentation"
              >
                <div
                  @click="activeTab = 2"
                  :class="{active: activeTab === 2}"
                  class="nav-link"
                  role="presentation"
                >
                  Напоминания по задаче ({{ remindersCount }})
                </div>
              </li>
              <li
                class="nav-item"
                role="presentation"
              >
                <div
                  @click="activeTab = 3"
                  :class="{active: activeTab === 3}"
                  class="nav-link"
                  role="presentation"
                >
                  Комментарии по заявке ({{ commentBidCount }})
                </div>
              </li>
              <li
                class="nav-item"
                role="presentation"
              >
                <div
                  @click="activeTab = 4"
                  :class="{active: activeTab === 4}"
                  class="nav-link"
                  role="presentation"
                >
                  Задачи по заявке
                </div>
              </li>
              <li
                class="nav-item"
                role="presentation"
              >
                <div
                  @click="activeTab = 5"
                  :class="{active: activeTab === 5}"
                  class="nav-link"
                  role="presentation"
                >
                  Задачи по агенту
                </div>
              </li>
            </ul>
            <div class="tab-content w-full border-l border-r border-b">
              <div
                v-show="activeTab === 1"
                :class="{active: activeTab === 1}"
                class="tab-pane p-5"
                role="tabpanel"
              >
                <comments-block
                  @changeCount="(count)=>commentTaskCount = count"
                  :subjectType="'task'"
                  :subjectId="taskId"
                />
              </div>
              <div
                v-show="activeTab === 2"
                :class="{active: activeTab === 2}"
                class="tab-pane p-5"
                role="tabpanel"
              >
                <reminders-block
                  @changeCount="(count)=>remindersCount = count"
                  subjectableType="task"
                  :subjectable="task"
                />
              </div>
              <div
                v-show="activeTab === 3"
                :class="{active: activeTab === 3}"
                class="tab-pane p-5"
                role="tabpanel"
              >
                <comments-block
                  @changeCount="(count)=>commentBidCount = count"
                  :subjectType="'bid'"
                  :subjectId="task.bid.id"
                />
              </div>
              <div
                v-show="activeTab === 4"
                :class="{active: activeTab === 4}"
                class="tab-pane p-5"
                role="tabpanel"
              >
                <template v-for="task in bidTasksList">
                  <record-factory :record="task" :key="task.id"/>
                </template>
              </div>
              <div
                v-show="activeTab === 5"
                :class="{active: activeTab === 5}"
                class="tab-pane p-5"
                role="tabpanel"
              >
                <template v-for="task in agentTasksList">
                  <record-factory :record="task" :key="task.id"/>
                </template>
              </div>
            </div>
          </div>

        </div>
        <div class="col-span-12 lg:col-span-4 2xl:col-span-3 flex lg:block flex-col">
          <div class="box ">
            <div class="flex items-center border-b mb-2 bg-primary p-4 rounded-t-2xl">
              <h2 class="font-light text-base mr-auto">
                {{ SellingTaskStatusEnum.from(task.status).getTitle() }}
              </h2>
            </div>
            <div class="flex items-center justify-space-between border-b mb-2 p-4">
              <div class="font-light text-base mr-auto">
                Крайний срок
              </div>
              <div class="font-normal text-base mr-auto">
                {{ task.datePlanned }}
              </div>
            </div>
            <div class="flex items-center justify-space-between border-b mb-2 p-4">
              <div class="font-light text-base mr-auto">
                Поставлена
              </div>
              <div class="font-normal text-base mr-auto">
                {{ task.createdAt }}
              </div>
            </div>

            <div class="flex flex-col items-center justify-space-between border-b mb-2 p-4">
              <div class="font-light text-base mr-auto">
                Постановщик
              </div>
              <div class="font-normal text-base mr-auto">
                {{ task.author.fio }}
              </div>
            </div>
            <div class="flex flex-col items-center justify-space-between mb-2 p-4">
              <div class="font-light text-base mr-auto">
                Ответственный
              </div>
              <yo-select
                class="w-full"
                v-if="canAssign"
                v-model="assignResponsible"
                :list="assignListItems"
                @input="onAssignResponsible"
                option-key="fio"
                value-key="id"
              />
              <div v-else class="font-normal text-base mr-auto">
                {{ task.responsible.fio }}
              </div>
            </div>
          </div>

          <div class="box mt-5">
            <div class="p-5 rounded-t-2xl bg-primary">
              <h2 class="font-medium text-xl mr-auto">
                Заявка {{ task.bid.numberRequest }}
              </h2>
              <h3 class="font-medium text-base mr-auto text-gray-700">
                {{ task.client.shortName }}
              </h3>
              <h3 class="font-medium text-base mr-auto text-gray-700">
                ИНН {{ task.client.inn }}
              </h3>
            </div>
            <div class="py-5 border-r">
              <div class="px-7">
                <div class="flex items-center">
                  <div class="mr-auto text-base font-light">
                    Тип заявки
                  </div>
                  <div class="text-base font-normal">
                    {{ getContractTypeName(task.bid.contractType) }}
                  </div>
                </div>

                <div class="mt-2 flex items-center">
                  <div class="mr-auto text-base font-light text-gray-700">
                    Сумма
                  </div>
                  <div class="text-base font-normal">
                    {{ task.bid.execSum | priceFilter }}
                  </div>
                </div>

                <div class="mt-2 flex items-center">
                  <div class="mr-auto text-base font-light text-gray-700">
                    Статус
                  </div>
                  <div class="text-base font-normal">
                    {{ BidStatusEnum.from(task.bid.status).getTitle() }}
                  </div>
                </div>
              </div>

              <div v-if="agentInfo" class="box mt-6 mx-4 p-4">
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
                v-if="agentInfo && agentInfo.stats"
                class="mt-6 lg:mt-0 flex-1 flex items-center justify-center px-5 border-t lg:border-0 pt-5 lg:pt-0"
              >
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
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ApiSellingTasksService from "@/js/api/SellingTasksService";
import YoButton from "@app/components/_ui/YoButton.vue";
import { BidStatusEnum, SellingTaskStatusEnum } from "@/js/api/Enums/EnumList";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import { getContractTypeName } from "@/js/api/Enums/ContractTypesEnum";
import { priceFilter } from "@app/util/filters";
import SvgAgentGold from "@app/components/svg/SvgAgentGold.vue";
import AgentPriorityStatusesEnum from "@/js/api/Enums/AgentPriorityStatusesEnum";
import RecordFactory from "@app/modules/Base/SellingTask/ShowTask/_components/RecordFactory.vue";
import CommentsBlock from "@app/components/Business/Comments/CommentsBlock.vue";
import RemindersBlock from "@app/modules/Base/SellingTask/Reminders/RemindersBlock.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: "Index",
  components: {YoSelect, RemindersBlock, CommentsBlock, RecordFactory, SvgAgentGold, YoButton},
  data() {
    return {
      BidStatusEnum,
      SellingTaskStatusEnum,
      AgentPriorityStatusesEnum,
      taskId: null,
      task: null,
      agentInfo: null,
      activeTab: 1,
      bidTasksList: [],
      agentTasksList: [],
      commentTaskCount: 0,
      commentBidCount: 0,
      remindersCount: 0,
      assignResponsible: null,
      assignListItems: []
    };
  },

  computed: {
    canAssign() {
      return this.$store.getters['user/hasPermission']('tasks.assign');
    }
  },

  created() {
    this.taskId = this.$route.params.id;
    this.loadMain();
  },

  filters: {
    priceFilter,
  },

  methods: {
    getContractTypeName,
    async loadMain() {
      await this.loadTask();
      this.getTasksForBid();
      await this.loadBidAgentInfo();
      this.getTasksForAgent();
      if (this.canAssign) {
        this.getAssignResponsibleList();
      }
    },
    async loadTask() {
      const data = await ApiSellingTasksService.getTask(this.taskId)
      if (data) {
        this.task = {...data};
      }
    },
    loadBidAgentInfo() {
      return ApiSellingTasksService.getBidAgentInfo(this.task.bid.id)
        .then(info => this.agentInfo = info)
    },
    getTasksForBid() {
      return ApiSellingTasksService.getListByBid(this.task.bid.id)
        .then(list => this.bidTasksList = list)
    },

    getTasksForAgent() {
      return ApiSellingTasksService.getListByAgent(this.agentInfo.id)
        .then(list => this.agentTasksList = list);
    },

    getAssignResponsibleList() {
      return ApiSellingTasksService.getAssignResponsibleList()
        .then(list => {
          this.assignListItems = list
          const currentExists = this.assignListItems.find(item => item.id === this.task.responsible.id)
          // Если назначенного пользователя уже нет в списке
          if (!currentExists) {
            this.assignListItems.push({
              id: 0,
              fio: this.task.responsible.fio,
            })
            this.assignResponsible = 0;
          } else {
            this.assignResponsible = this.task.responsible.id
          }
        });
    },

    onAssignResponsible(value) {
      this.assignListItems = this.assignListItems.filter(item => item.id !== 0)
      this.assignResponsible = value
      ApiSellingTasksService.changeAssign(value, this.task.id)
    },

    confirmStatusChange(task) {
      return ConfirmModal.show({
        title: 'Смена статуса задачи',
        message: 'Изменить статус задачи?',
        confirmText: 'Да',
        confirmHandler: () => {
          ConfirmModal.hide();
          this.toggleTaskStatus(task);
        },
      });
    },

    toggleTaskStatus(task) {
      const status = SellingTaskStatusEnum.from(task.status);
      const newStatus = status.equals(SellingTaskStatusEnum.OPENED)
        ? SellingTaskStatusEnum.FINISHED : SellingTaskStatusEnum.OPENED;

      this.$loader.show();
      return ApiSellingTasksService.changeTaskStatus(task.id, newStatus.getId())
        .then(() => {
          this.$toast.success('Успешно');
        })
        .finally(() => this.$loader.hide());
    },

    getButtonLabel(task) {
      const status = SellingTaskStatusEnum.from(task.status);
      return status.equals(SellingTaskStatusEnum.OPENED)
        ? 'ЗАВЕРШИТЬ' : 'ПЕРЕОТКРЫТЬ';
    },

    getButtonClassList(task) {
      return {
        'btn-primary': task.status === SellingTaskStatusEnum.OPENED.getId(),
        'btn-outline-pending': task.status !== SellingTaskStatusEnum.OPENED.getId(),
        'change-status-btn': true,
      };
    },

    getButtonTooltip(task) {
      if (this.$store.getters['user/hasRole'](['super-admin'])) {
        return '';
      }
      if (task.responsible_id !== this.$store.getters['user/id']) {
        return 'Вы не являетесь исполнителем'
      }
      return '';
    },

    taskButtonDisabled(task) {
      if (this.$store.getters['user/hasRole'](['super-admin'])) {
        return false;
      }
      return task.responsible_id !== this.$store.getters['user/id'];
    },
  },

  watch: {
    '$route'() {
      this.task = null;
      this.agentInfo = null;
      this.activeTab = 1;
      this.bidTasksList = [];
      this.loadMain();

    },
  }
}
</script>

<style scoped>
@media (max-width: 1280px) {
  .nav-tabs {
    flex-wrap: wrap;
  }
}
</style>

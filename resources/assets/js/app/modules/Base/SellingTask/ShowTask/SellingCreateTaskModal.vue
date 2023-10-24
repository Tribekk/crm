<template>
  <div>
    <modal ref="createBidTaskModal" size="90" :click-outside="false">
      <template v-slot:customBody>
        <div class="task-page">
          <button @click="hide" type="button" class="close">
            <svg-x/>
          </button>

          <validation-observer
            ref="validationObserver"
            class="task-wrapper grid grid-cols-12"
          >
            <div class="task-card col-span-12 md:col-span-4 lg:col-span-3">
              <div class="p-5 task-card_header bg-primary">
                <h2 class="font-medium text-2xl mr-auto">
                  Новая задача
                </h2>
              </div>
              <div class="py-5 border-r">
                <div class="px-7">
                  <div class="flex flex-col">
                    <div class="mr-auto text-base font-light">
                      Ответственный
                    </div>

                    <div class="form-group mr-2">
                      <yo-validation v-slot="validation" :rules="{required: true}" name="responsible-user">
                        <yo-select
                          v-model="currentTask.responsible"
                          :list="responsibleList"
                          :has-errors="validation.hasErrors"
                          name="responsible-user"
                          value-key="id"
                          option-key="fio"
                          placeholder="Ответственный"
                        />
                      </yo-validation>
                    </div>
                  </div>
                  <div class="flex flex-col mt-4">
                    <div class="mr-auto text-base font-light">
                      Крайний срок
                    </div>
                    <div class="">
                      <yo-validation v-slot="validation" :rules="{required: true}" name="task-date">
                        <yo-input
                          v-model="currentTask.dateTime"
                          :has-errors="validation.hasErrors"
                          type="datetime-local"
                          name="task-date"
                        />
                      </yo-validation>
                    </div>
                  </div>

                  <button
                    @click="createTask"
                    v-tooltip="''"
                    class="btn btn-primary w-full mt-4"
                  >
                    Создать
                  </button>
                </div>
              </div>
            </div>

            <div
              class="task-body col-span-12 md:col-span-8 lg:col-span-9 p-5"
            >
              <div class="flex flex-col justify-space-between h-full mr-8">
                <div class="">
                  <div class="form-group mr-2 mb-4">
                    <validation-provider
                      v-slot="validation"
                      :rules="{required: true}"
                      class="flex items-center sm:pt-4"
                      name="task-title"
                    >
                      <input
                        v-model="currentTask.title"
                        :class="{_error:validation.failed}"
                        name="task-title"
                        class="form-control"
                        type="text"
                        placeholder="Введите название"/>
                    </validation-provider>
                  </div>
                  <validation-provider
                    v-slot="validation"
                    :rules="{required: true}"
                    class="flex items-center sm:pt-4 border-t"
                    name="task-message"
                  >
                    <textarea
                      v-model="currentTask.message"
                      :class="{_error:validation.failed}"
                      name="task-message"
                      class="task-message-textarea form-control resize-none px-5 py-3 outline-none"
                      rows="10"
                      placeholder="Введите сообщение...">
                    </textarea>
                  </validation-provider>
                </div>
              </div>

            </div>
          </validation-observer>
        </div>
      </template>

    </modal>
  </div>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import SvgX from "@app/components/svg/SvgX.vue";
import ApiSellingTasksService from "@/js/api/SellingTasksService";
import { localize, ValidationObserver, ValidationProvider } from "vee-validate";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import { extend } from "vee-validate";
import { required } from "vee-validate/dist/rules";
import ru_not from "@app/util/validate/messages-empty.json";
import YoInput from "@app/components/_ui/YoInput.vue";
import _ from 'lodash';
import { priceFilter } from "@app/util/filters";
import AgentPriorityStatusesEnum from "@/js/api/Enums/AgentPriorityStatusesEnum";

localize("ru_not", ru_not);
extend("required", required);

export default {
  name: "SellingCreateTaskModal",
  components: {
    YoInput,
    YoValidation,
    YoSelect,
    SvgX,
    Modal,
    ValidationObserver,
    ValidationProvider,
  },
  filters: {
    priceFilter,
  },
  data() {
    return {
      AgentPriorityStatusesEnum,
      bid: null,
      responsibleList: [],
      responsibleUserId: null,
      taskBlueprint: {
        responsible: null,
        dateTime: null,
        message: null,
      },
      // Текущая задача
      currentTask: null,
      bidInfo: {},
      agentInfo: {},
    }
  },
  created() {
  },
  methods: {
    show(bid) {
      this.bid = bid;
      this.currentTask = _.clone(this.taskBlueprint);
      this.$refs.createBidTaskModal.show();
      this.loadResponsibleList();
    },

    hide() {
      this.$refs.createBidTaskModal.hide()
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

    async createTask() {
      const passed = await this.$refs.validationObserver.validate();
      if (!passed) {
        return;
      }
      this.$loader.show();
      return ApiSellingTasksService.createTaskForBid(this.bid.id, this.currentTask)
        .then(async () => {
          this.$refs.validationObserver.reset();
          this.currentTask.message = null;
          this.$emit('newTask')
          this.hide();
        })
        .catch(error => {
          console.error(error);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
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

<template>
  <div>
    <section class="messages box">
      <div class="h-full flex flex-col">
        <div class="flex items-center border-b  px-5 py-4">
          <div class="flex items-center ">
            <div class="flex image-fit items-center justify-center relative">
              <bank-logo :bank-slug="bid.bank_slug"/>
            </div>
            <div class="ml-3 mr-auto">
              <div class="font-medium text-base">
                {{ getBankName(bid.bank_slug) }}
              </div>
              <div class="text-slate-500 text-xs sm:text-sm"> Чат с банком по заявке <span class="mx-1">•</span>
              </div>
            </div>
          </div>
          <div
            @click="refresh"
            label="Обновить"
            class="w-5 h-5 text-slate-500 ml-auto"
          >
            <svg-refresh class="lucide w-5 h-5"/>
          </div>
        </div>
      </div>
      <div v-if="!hasMessages" class="empty-messages">
        Пока не было сообщений
      </div>
      <main v-else class="message-list" ref="message_list">
        <div v-for="(message, index) in messages" :key="index">
          <div v-if="message.showMessageDate" class="date_center pt-3">
            {{ messageDate(message.date) }}
          </div>
          <div class="message-item" :class="getMessageItemClass(message)">
            <div class="message-block">
              <div v-if="message.userId !== $store.getters['user/id']" class="message-author">
                <div class="message-author_name">{{ message.fio }}</div>
              </div>
              <div class="message-content">
                <div class="message-text" v-html="message.message"></div>
                <div class="message-time">
                  {{ getMessageTime(message.date) }}
                </div>
                <div v-if="message.files.length !== 0" class="message-docs">
                  <div class="message-docs_header">
                    Прикрепленные файлы:
                  </div>
                  <div class="message-docs_list">
                    <a
                      v-for="(file, index) in message.files"
                      v-tooltip="'Скачать'"
                      :href="makeDownloadUrl(file.storedName, file.originalName, file.messageId)"
                      :title="file.originalName"
                      :key="index"
                      class="message-docs_list_item"
                      target="_blank"
                    >
                      {{ file.originalName }}
                    </a>
                  </div>

                  <template v-if="hasSignedFiles(message.files)">
                    <div class="message-docs_header pt-2">
                      Подписанные файлы:
                    </div>
                    <div class="message-docs_list">
                      <div v-for="(file, index) in message.files" :key="index">
                        <a
                          v-if="file.isSigned"
                          v-tooltip="'Скачать'"
                          :href="makeDownloadUrl(`${file.storedName}.sig`, `${file.originalName}.sig`, file.messageId)"
                          class="message-docs_list_item"
                          target="_blank"
                        >
                          {{ file.originalName }}.sig
                        </a>
                      </div>
                    </div>
                  </template>
                </div>
              </div>
            </div>
          </div>
        </div>
      </main>

      <div v-if="attachedFiles.length > 0" class="attached-files p-4">
            <span v-for="(file, index) in attachedFiles" :key="file.id" class="attached-files__item font-light text-sm">
              <i @click="detachFile(index)">
                <svg-x-circle @click="detachFile(index)" class="lucide w-4 h-4 mr-2"/>
              </i>
              <span v-text="file.name" :title="file.name"/>
            </span>
      </div>
      <div class="pt-4 py-2 sm:py-4 flex items-center border-t  dark:border-darkmode-400">
        <textarea
          v-model="messageText"
          class="form-control border-none dark:bg-darkmode-600 h-16 resize-none border-transparent px-5 py-3 shadow-none focus:border-transparent focus:ring-0 outline-none"
          rows="1" placeholder="Введите сообщение..."></textarea>

        <div
          class="flex relative sm:static left-0 bottom-0 ml-5 sm:ml-0"
          v-if="showFileUploader"
        >
          <div class="w-4 h-4 sm:w-6 sm:h-6 relative text-slate-500 mr-3 sm:mr-5">
            <svg-clip class="lucide w-full h-full"/>

            <input
              @change="fileInput"
              id="messageFileInput"
              :multiple="true"
              type="file" class="w-full h-full top-0 left-0 absolute opacity-0">
          </div>
        </div>
        <button
          v-tooltip="{ content: 'Отправить' }"
          @click="handleSending"
          :disabled="sendButtonDisabled"
          class="w-8 h-8 sm:w-10 sm:h-10 block bg-primary text-white rounded-full flex-none flex items-center justify-center mr-5"
        >
          <svg-send class="lucide w-4 h-4"/>
        </button>
      </div>
    </section>

  </div>
</template>

<script>
import { mapActions, mapGetters } from "vuex";
import format from 'date-fns/format';
import SvgSend from "@app/components/svg/SvgSend.vue";
import SvgClip from "@app/components/svg/SvgClip.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";
import confirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import ApiBidService from "@/js/api/Bid/BidService";
import { BidStatusEnum } from "@/js/api/Enums/EnumList";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import ValidationService from "@app/service/Bid/Validation/ValidationService";

export default {
  name: "ChatBlock",
  components: {BankLogo, SvgRefresh, SvgXCircle, SvgClip, SvgSend},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      discussion: 'bid/discussion',
      integrationSettings: 'bid/integrationSettings',
      isEditable: 'bid/isEditable',
    }),
    hasMessages() {
      return this.messages.length > 0;
    },
    messages() {
      const messageDates = [];
      return this.discussion.map(item => {
        const messageDate = this.messageDate(item.date);
        item.showMessageDate = !messageDates.includes(messageDate);
        messageDates.push(messageDate);
        return item;
      })
    },
    sendButtonDisabled() {
      return !this.messageText;
    },
    hasAttachedFiles() {
      return this.attachedFiles.length > 0;
    },
    questionnaireShouldBeSigned() {
      return this.integrationSettings.questionnaire_signing;
    },
    showFileUploader() {
      return this.integrationSettings.chat_files_enabled
    },
    currentBankSlugs() {
      if (this.isMultiBank) {
        return this.bid.selected_banks;
      }
      return [this.bid.bank_slug];
    },
    isMultiBank() {
      return this.isMultiBankMasterBid;
    },
  },
  data() {
    return {
      attachedFiles: [],
      messageText: '',
      daysList: [],
      oldUniqueDate: null,
    }
  },
  mounted() {
    if (this.hasMessages) {
      this.scrollBottom();
    }
  },
  methods: {
    ...mapActions(
      {
        loadDiscussion: 'bid/loadDiscussion',
        loadDiscussionSigningInfo: 'bid/loadDiscussionSigningInfo',
        loadPackage: 'bid/loadQuestionnairePackage',
      }
    ),
    getBankName,

    getMessageItemClass(message) {
      if (message.userId !== this.$store.getters['user/id']) {
        return 'message__bank';
      }
      return 'message__client';
    },
    hasSignedFiles(files) {
      return files.some(item => item.isSigned);
    },
    fileInput(e) {
      let {files} = e.target;
      if (files.length > 0) {
        files = Array.from(files);
        files.forEach((file, index) => {
          file.id = `${ Date.now() }-${ (index + 1) }`;
        });

        this.attachedFiles = this.attachedFiles.concat(Array.from(files));
      }
      document.getElementById('messageFileInput').value = '';
    },
    detachFile(index) {
      this.attachedFiles.splice(index, 1);
    },
    handleSending() {
      // включена настройка что документы чата можно подписывать и есть загруженные документы
      if (this.hasAttachedFiles && this.integrationSettings.chat_files_signed_enabled) {
        return confirmModal.show({
          title: 'Отправка файла',
          message: 'Вы хотите отправить файлы с подписанием ЭЦП?',
          confirmText: 'Отправить с подписанием',
          declineText: 'Отправить без подписания',
          confirmHandler: () => {
            confirmModal.hide();
            this.sendMessage({withSigning: true}).then(() => {
              if (this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) {
                this.showReturnFromReworkModal()
              }
            });
          },
          declineHandler: () => {
            confirmModal.hide();
            this.sendMessage({withSigning: false}).then(() => {
              if (this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) {
                this.showReturnFromReworkModal()
              }
            });
          }
        });
      }
      // после отправки сообщения выводим модалку о возврате заявки в банк
      this.sendMessage().then(() => {
        if (this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) {
          this.showReturnFromReworkModal()
        }
      });
    },
    showReturnFromReworkModal() {
      confirmModal.show({
        title: 'Вернуть заявку в банк?',
        message: null,
        confirmText: 'Вернуть',
        declineText: 'Отменить',
        confirmHandler: async () => {
          ConfirmModal.hide();
          const validationPassed = await this.handleFrontEndValidation(this.currentBankSlugs);
          if (validationPassed) {
            await this.returnFromRework();
          }
        },
        declineHandler: () => {
          confirmModal.hide();
        }
      });
    },
    async handleFrontEndValidation() {
      await (new ValidationService(this.$store)).validate()
        .then(errors => {
          this.$store.commit('bid/fillValidationErrors', errors)
        });

      if (this.hasErrors) {
        this.redirectModalShow(this.validationErrors);
        return false;
      }

      return true;
    },
    /**
     * Возврат заявки в банк со статуса Доработка (без подписания)
     */
    async returnFromRework() {
      this.$loader.show();
      try {
        const status = await ApiBidService.returnFromRework(this.bid);
        this.$store.commit('bid/setBidStatus', status);
        this.$toast.success('Успешно');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }

      await this.loadPackage(this.bid.id);

      this.$loader.hide();
    },
    async sendMessage(params = {withSigning: false}) {
      const formData = new FormData();
      formData.set('message', this.messageText);
      formData.set('withSign', String(+params.withSigning));
      for (const file of this.attachedFiles) {
        formData.append('attachedFiles[]', file);
      }
      this.$loader.show();
      try {
        await ApiDiscussionService.postMessage(this.bid.id, formData);
        await this.loadDiscussionSigningInfo(this.bid.id);
        await this.loadDiscussion(this.bid.id);

        if (!params.withSigning) {
          await this.handleBidStatus();
        }

        this.scrollBottom();
        this.resetForm();
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    getMessageTime(rawDate) {
      rawDate = rawDate.replace(/ /g, "T");
      return format(new Date(rawDate), 'HH:mm');
    },
    messageDate(rawDate) {
      rawDate = rawDate.replace(/ /g, "T");
      return format(new Date(rawDate), 'dd.MM.yyyy');
    },
    showMessageDate(date) {
      if (this.daysList.includes(this.messageDate(date))) {
        return false;
      }
      return true;
    },
    scrollBottom() {
      if (this.$refs.message_list) {
        this.$refs.message_list.scrollTop = this.$refs.message_list.scrollHeight;
      }
    },
    resetForm() {
      this.attachedFiles = [];
      this.messageText = '';
    },
    makeDownloadUrl(storedName, originalName, messageId) {
      return ApiDiscussionService.makeDownloadUrl(this.bid.id, {storedName, originalName, messageId});
    },
    async refresh() {
      this.$loader.show();
      try {
        await this.loadDiscussion(this.bid.id);
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
    async handleBidStatus() {
      if (this.bid.status !== BidStatusEnum.STATUS_RETURNED_TO_REWORK.id) {
        return;
      }

      if (this.questionnaireShouldBeSigned && this.isEditable) {
        return this.$toast.error('Анкета находится в режиме редактирования. Смена статуса невозможна');
      }

      // todo: base-4323, было приказано убрать отправку на Рассмотрение, но уверенности нет
      // try {
      //   const status = await ApiBidService.passToReviewFromRework(this.bid.id);
      //   this.$store.commit('bid/setBidStatus', status);
      // } catch (e) {
      //   let message = 'Ошибка при передаче заявки на Рассмотрение';
      //   if (e.response?.data?.data?.message) {
      //     message += ': ' + e.response.data.data.message;
      //   }
      //   this.$toast.error(message);
      //   console.error(e);
      // }
    }
  }

}
</script>

<style lang="scss" scoped>

.messages {
  border-radius: 10px;

  .empty-messages {
    flex: 1;
    display: flex;
    justify-content: center;
    align-items: center;
    min-height: 200px;
  }

  .message-list {
    flex: 1;
    overflow-y: auto;
    padding: 10px;
    min-height: 200px;
    max-height: 70vh;

    &::-webkit-scrollbar {
      width: 6px;
    }

    &::-webkit-scrollbar-track {
      background: #ddd;
    }

    &::-webkit-scrollbar-thumb {
      background: #bdbdbd;
    }

    .message-item {
      display: flex;
      align-items: flex-end;
      margin-bottom: 10px;

      .message_logo {
        width: 50px;
        height: 50px;
        margin-right: 10px;
        background: #d7d7d773;
        background-repeat: no-repeat;
        background-position: center;
        background-size: cover;
        border-radius: 50%;
        padding: 10px;
        background-origin: content-box;
      }

      .message-block {
        display: flex;
        flex-direction: column;

        .message-author {
          margin-bottom: 10px;

          .message-author_name {
            margin-right: 10px;
            font-weight: bold;
          }
        }

        .message-content {
          position: relative;
          max-width: 450px;
          padding: 15px;
          border-radius: 15px;
          background: rgb(var(--color-gray-100));
          padding-bottom: 20px;
          min-width: 200px;
          word-wrap: break-word;

          .message-time {
            font-size: 0.85em;
            position: absolute;
            bottom: 5px;
            right: 5px;
          }

          .message-docs {
            border-left: 1px solid rgb(var(--color-gray-600));
            padding-left: 7px;
            margin-top: 7px;

            &_list {
              display: flex;
              margin-top: 5px;
              flex-flow: wrap;

              &_item {
                display: inline-block;
                vertical-align: middle;
                font-size: 16px;
                cursor: pointer;
                border-radius: 4px;
                margin: 0 2px 2px 0;
                padding: 2px 4px;
                position: relative;
                background-color: rgb(var(--color-gray-500));
                color: rgb(var(--color-gray-50));
                text-decoration: none;
              }
            }
          }
        }
      }

      &.message__bank {
        .message-content {
          border-bottom-left-radius: 0;
        }
      }

      &.message__client {
        justify-content: flex-end;

        .message-block {
          .message-author {
            display: flex;
            justify-content: flex-end;
          }

          .message-content {
            background: rgb(var(--color-blue-400));
            color: #fff;
            border-bottom-right-radius: 0;
          }
        }
      }
    }
  }
}

.date_center {
  text-align: center;
}

.attached-files {
  &__item {
    display: inline-flex;
    gap: 5px;
    padding: 5px;
    align-items: center;
    cursor: pointer;
    border-radius: 4px;
    margin: 0 2px 2px 0;
    position: relative;
    background-color: rgb(var(--color-gray-500));
    color: rgb(var(--color-gray-50));
    text-decoration: none;
  }
}

.file-list {
  margin-top: 20px;
}

.file-list .file-list__item {
  margin-left: 20px;
  margin-top: 10px;
}

</style>

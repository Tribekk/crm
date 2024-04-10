<template>
  <div>
    <section class="messages box">
      <div class=" flex flex-col">
        <div class="flex items-center border-b  px-5 py-4">
          <div class="flex items-center ">
            <div class="ml-3 mr-auto">
              <div class="text-slate-500 text-xs sm:text-sm">
                Чат с агентом по заявке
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
                  <label class="self-vertical-align-middle">{{ getMessageTime(message.date) }}</label>
                  <template v-if="message.userId === $store.getters['user/id']">
                    <svg-check
                      v-if="message.viewedUsers.length === 0"
                      class="ml-2 self-vertical-align-middle message-state text-gray-300 cursor-pointer"
                      height="16"
                      width="16"
                      v-tooltip="{content:messageViewed(message)}"
                    />
                    <svg-check-double
                      v-else
                      class="ml-2 self-vertical-align-middle message-state text-gray-300 cursor-pointer"
                      height="16"
                      width="16"
                      v-tooltip="{content:messageViewed(message),html:true}"
                    />
                  </template>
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
          rows="1"
          placeholder="Введите сообщение..."
          @keyup.ctrl.enter.prevent="sendMessage"
        >
        </textarea>

        <div class="flex relative sm:static left-0 bottom-0 ml-5 sm:ml-0">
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
          v-tooltip="{content:sendButtonDisabled?'Необходимо ввести текст сообщения или прикрепить документ(ы)':'Отправить'}"
          @click="sendMessage"
          :disabled="sendButtonDisabled"
          class="w-8 h-8 sm:w-10 sm:h-10 btn btn-primary cursor-pointer block text-white rounded-full flex-none flex items-center justify-center mr-5"
        >
          <svg-send class="lucide w-4 h-4"/>
        </button>
      </div>
    </section>

  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import format from 'date-fns/format';
import SvgSend from "@app/components/svg/SvgSend.vue";
import SvgClip from "@app/components/svg/SvgClip.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import BankLogo from "@app/components/svg/banks/BankLogo.vue";
import SvgCheck from "@app/components/svg/SvgCheck.vue";
import SvgBookmark from "@app/components/svg/SvgBookmark.vue";
import SvgCheckDouble from "@app/components/svg/SvgCheckDouble.vue";

export default {
  name: "ChatBlock",
  components: {SvgCheckDouble, SvgBookmark, SvgCheck, BankLogo, SvgRefresh, SvgXCircle, SvgClip, SvgSend},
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
      return !this.messageText && !this.hasAttachedFiles;
    },
    hasAttachedFiles() {
      return this.attachedFiles.length > 0;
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
    ...mapActions({loadDiscussion: 'bid/loadDiscussion'}),
    getMessageItemClass(message) {
      if (message.userId !== this.$store.getters['user/id']) {
        return 'message__bank';
      }
      return 'message__client';
    },
    fileInput(e) {
      let {files} = e.target;
      if (files.length > 0) {
        files = Array.from(files);
        files.forEach((file, index) => {
          file.id = `${Date.now()}-${(index + 1)}`;
        });

        this.attachedFiles = this.attachedFiles.concat(Array.from(files));
      }
      document.getElementById('messageFileInput').value = '';
    },
    detachFile(index) {
      this.attachedFiles.splice(index, 1);
    },
    async sendMessage() {
      if (this.sendButtonDisabled) {
        return;
      }
      const formData = new FormData();
      formData.set('message', this.messageText);
      for (const file of this.attachedFiles) {
        formData.append('attachedFiles[]', file);
      }
      this.$loader.show();
      try {
        await ApiDiscussionService.postMessage(this.bid.id, formData);
        await this.loadDiscussion(this.bid.id);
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
      return !this.daysList.includes(this.messageDate(date));
    },
    messageViewed(message) {
      if ((message.viewedUsers ?? []).length === 0) {
        return 'Сообщение не прочитано';
      }
      return 'Прочитано:<br/>' + (message.viewedUsers ?? []).map(m => m.fio).join('<br/>');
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

          .message-text {
            white-space: pre-line;
          }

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

          .message-state {
            color: rgb(var(--color-blue-200));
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

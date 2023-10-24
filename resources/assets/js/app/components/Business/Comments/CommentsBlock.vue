<template>
  <div>
    <div v-if="!hasComments" class="empty-messages">
      Пока не было сообщений
    </div>
    <main v-else class="comment-list" ref="message_list">
      <div
        v-for="(message, index) in comments"
        :key="index"
        class="comment-item"
      >

        <div class="comment-author">
          <div class="comment-author_name">{{ message.user.fio }}</div>
          <div class="comment-date">
            {{ getMessageTime(message.createdAt) }}
          </div>
        </div>
        <div class="comment-content">
          <div class="comment-text default-style" v-html="message.note"></div>
        </div>
      </div>
    </main>

    <text-editor
      v-model="commentText"
      id="textAreaEditor"
    />
    <div
      class="flex relative sm:static left-0 bottom-0 ml-5 sm:ml-0"
      v-if="false"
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
      @click="send"
      :disabled="sendButtonDisabled"
      class="btn btn-primary mt-4"
    >
      Отправить
    </button>
  </div>
</template>

<script>
import SvgClip from "@app/components/svg/SvgClip.vue";
import TextEditor from "@app/components/_ui/TextEditor/TextEditor.vue";
import ApiCommentService from "@/js/api/CommentService";
import format from "date-fns/format";

export default {
  name: "CommentsBlock",
  components: {TextEditor, SvgClip},
  props: {
    subjectId: {
      required: false
    },
    subjectType: {
      required: false,
      type: String,
    }
  },
  data() {
    return {
      comments: [],
      commentText: null
    }
  },
  created() {
    this.getComments()
  },
  computed: {
    hasComments() {
      return this.comments.length > 0;
    },
    sendButtonDisabled() {
      return !this.commentText;
    },
  },
  methods: {
    getMessageTime(rawDate) {
      if (!rawDate) {
        return '-';
      }
      rawDate = rawDate.replace(/ /g, "T");
      return format(new Date(rawDate), 'HH:mm');
    },
    async send() {
      if (this.commentText.trim() === '') {
        return;
      }
      const formData = new FormData();
      formData.append('message', this.commentText);
      formData.append('subjectType', this.subjectType);
      formData.append('subjectId', this.subjectId);


      await ApiCommentService.createComment(formData);
      await this.getComments();

      this.commentText = '';
    },
    async getComments() {
      this.comments = await ApiCommentService.getComments(this.subjectId, this.subjectType);
      this.$emit('changeCount', this.comments.length);
    },
  }
}
</script>

<style scoped lang="scss">
@import "./default-style";

.comment-list {
  flex: 1;
  overflow-y: auto;
  padding: 10px;
  min-height: 300px;

  .comment-item {
    position: relative;
    padding: 7px 21px 7px 15px;
    border-radius: 15px;
    background-color: #edf1f3;
    box-sizing: border-box;
    overflow: hidden;
    margin-bottom: 25px;
    width: max-content;

    .comment-author {
      color: rgb(var(--color-blue-700));
      display: flex;
      justify-content: space-between;

      .comment-date {
        margin-left: 15px;
        color: rgb(var(--color-gray-600));
      }
    }
  }
}


</style>

<template>
  <div class="content">
    <div class="">
      <div class="content-head">
        <h2 class="content-head_title">
          {{ $store.getters['user/isEmployee'] ? 'Внутренние комментарии' : 'Внутренние заметки' }}
        </h2>
      </div>
      <div class="error_text mb-4" v-if="!$store.getters['user/isEmployee']">
        * - заметки не отправляются в банк, а предназначены только для внутреннего пользования
      </div>

      <div v-if="comments.length === 0" class="alert alert-secondary">К заявке нет комментариев</div>

      <div class="comment-list">
        <div
          v-for="(comment, key) in comments"
          :key="key"
          class="comment-item"
        >
          <div
            class="comment-author"
            :class="[isEmployee(comment.user.type) ? 'message-admin' : 'message-agent']"
          >
            <div class="comment-author_name">{{ comment.user.fio }}</div>
            <div class="comment-date">
              {{ comment.createdAt |dateFormat }}
            </div>
          </div>
          <div class="comment-content">
            <div class="comment-text default-style" v-html="comment.note"></div>
          </div>
        </div>
      </div>
      <text-editor
        v-model="comment"
        :show-menu="false"
        :show-bubble-menu="true"
        id="textAreaEditor"
        placeholder="Комментарий к заявке"
      />
      <button
        @click="send"
        class="btn btn-primary _sm-12 my-2 ml-2"
      >
        Отправить
      </button>

    </div>
  </div>
</template>

<script>
import ApiBidService from "@/js/api/BidService";
import { format, parseISO } from "date-fns";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import TextEditor from "@app/components/_ui/TextEditor/TextEditor.vue";

export default {
  name: 'Index',
  components: {TextEditor},
  data() {
    return {
      comment: '',
      comments: [],
    }
  },
  filters: {
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy HH:mm');
    },
  },
  methods: {
    async send() {
      if (this.comment.trim() === '') {
        return;
      }
      const formData = new FormData();
      formData.append('message', this.comment);
      formData.append('subjectType', 'bid');
      formData.append('subjectId', this.$route.params.id);

      await ApiBidService.setBidComment(this.$route.params.id, formData);
      await this.getComments();

      this.$store.commit('setCountComment', this.comments.length)

      this.reset()
    },
    async getComments() {
      this.comments = await ApiBidService.getBidComments(this.$route.params.id);
    },
    isEmployee(userType) {
      return userType === UserTypeEnum.TYPE_EMPLOYEE.key
    },
    reset() {
      this.comment = ''
    }
  },
  created() {
    this.getComments().then(() => {
      this.$store.commit('setCountComment', this.comments.length)
    });
  }
}
</script>

<style lang="scss" scoped>
@import "../../../../../components/_ui/TextEditor/default-style";

textarea {
  resize: none;
}

.comment-list {
  flex: 1;
  overflow-y: auto;
  max-height: 300px;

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

<template>
  <div>
    <div class="flex flex-col border p-2 comment-block">
      <div class="flex justify-space-between items-center text-gray-400">
        <div class="flex gap-3">
          <div>{{ record.createdAt | dateTimeSeconds }}</div>
          <div>{{ record.user.fio }}</div>
        </div>
        <div v-if="isEditable" class="flex items-center gap-2">
          <template v-if="editing">
            <button @click="update" class="btn btn-sm btn-link text-success">
              сохранить и закрыть
            </button>
            <button @click="cancel" class="btn btn-sm btn-link">
              отменить
            </button>
          </template>
          <button v-else @click="edit" class="btn btn-sm btn-link">
            изменить
          </button>
        </div>
      </div>
      <div v-if="isEditable && editing">
        <textarea v-model="message" rows="10" />
      </div>
      <div v-else class="word-break-all" v-html="record.prepareHtmlMessage" />
      <div v-if="record.updatedAt !== record.createdAt && !editing" class="text-gray-400 text-right text-sm">
        <div>Изменено: {{ record.updatedAt | dateTimeSeconds }}</div>
      </div>
    </div>
    <div v-if="record.files.length > 0" class="flex flex-wrap items-center mt-2 gap-1">
      <div v-for="(file, i) in record.files" class="badge badge-info flex items-center gap-2 cursor-pointer">
        <span v-tooltip="'Скачать файл'" @click.prevent="download(file)" class="flex items-center gap-1">
           <i class="pi pi-paperclip text-sm"/>
          {{ file.name }}
        </span>
        <i class="pi pi-times text-sm text-danger" v-tooltip="'Удалить файл'" @click.prevent="remove(i, file)"/>
      </div>
      <div
        v-if="isEditable"
        v-tooltip="'Добавить файлы к комментарию'"
        class="badge badge-success flex items-center gap-1 cursor-pointer text-success"
        @click="$refs[`commentFiles-${record.id}`].click()"
      >
        <i class="pi pi-plus text-sm"/>
        Прикрепить файлы
        <input
          :ref="`commentFiles-${record.id}`"
          :multiple="true"
          class="hidden"
          type="file"
          @change="upload"
        >
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import ApiTaskCommentService from "@/js/api/Tasks/TaskCommentService";
import {mapGetters} from "vuex";

export default {
  name: "Comment",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  props: {
    record: {
      type: Object,
      required: true,
    }
  },
  data() {
    return {
      editing: false,
      message: null,
    };
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
      task: "task/task",
    }),
    isEditable() {
      return this.userId === this.record.user.id
    }
  },
  methods: {
    download(file) {
      ApiTaskCommentService.download(this.task.id, this.record.id, file);
    },
    remove(i, file) {
      ApiTaskCommentService.removeAttachment(this.task.id, this.record.id, file);
      this.record.files.splice(i, 1)
    },
    upload(e) {
      const files = e.target.files
      return ApiTaskCommentService.uploadAttachments(this.task.id, this.record.id, files).then((response) => {
        this.record = { ...response }
        this.$refs[`commentFiles-${this.record.id}`].value = ''
      })
    },
    edit() {
      this.message = this.record.message
      this.editing = true
    },
    update() {
      this.record.message = this.message
      ApiTaskCommentService.update(this.task.id, this.record.id, this.message).then((response) => {
        this.record.message = response.message
        this.record.prepareHtmlMessage = response.prepareHtmlMessage
      })
      this.cancel()
    },
    cancel() {
      this.message = null
      this.editing = false
    },
  },
}
</script>

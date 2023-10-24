<template>
  <modal class="add-remind-modal" ref="addCommentModal">
    <template v-slot:title>
      Добавить напоминание к задаче
    </template>
    <template v-slot:body>
      <div class="form">
        <div class="form-group mb-6 date-picker">
          <label for="refillNote">Дата напоминания</label>
          <yo-date-picker
            v-model="date"
            format="DD.MM.YYYY"
            placeholder="Выберете дату"
          />
        </div>
        <div class="form-group mb-6 time-picker">
          <label for="refillNote">Время напоминания</label>
          <yo-time-picker
            v-model="time"
            suffix=" МСК"
            :start-hour="7"
            :end-hour="22"
            :step-minutes="10"
          />
        </div>
        <div class="form-group">
          <label for="refillNote">Сообщение (не обязательно)</label>
          <input
            class="form-control"
            type="text"
            placeholder="Напоминание по задаче"
            v-model="message"
          />
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button
        @click="hide"
        class="btn _sm _primary mr-2"
      >
        Отмена
      </button>
      <button
        @click="add"
        :disabled="!canAdd || saving"
        class="btn _sm btn-primary"
      >
        Добавить
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import YoTimePicker from "@app/components/_ui/YoTimePicker.vue";
import Server from "@app/util/Server";

export default {
  name: "RemindersModal",

  components: {
    YoTimePicker,
    YoDatePicker,
    Modal
  },

  data() {
    return {
      saving: false,
      subjectable: null,
      subjectableType: null,
      message: '',
      date: null,
      time: null,
    }
  },

  computed: {
    canAdd() {
      return this.date && this.time
    }
  },

  methods: {
    show(subjectableType, subjectable) {
      this.subjectableType = subjectableType
      this.subjectable = subjectable
      this.$refs.addCommentModal.show()
    },
    hide() {
      this.$refs.addCommentModal.hide()
    },
    add() {
      this.saving = true
      Server.post('/reminders/store', {
        subjectableId: this.subjectable.id,
        subjectableType: this.subjectableType,
        date: this.date,
        time: this.time,
        message: this.message || null
      }).finally(() => {
        this.date = null
        this.time = null
        this.message = ''
        this.saving = false
        this.$emit('addedRemind')
        this.hide()
      })
    }
  }
}
</script>

<style lang="scss" scoped>
  .add-remind-modal {
    .form {
      padding-bottom: 220px;
    }
    .date-picker, .time-picker {
      max-width: 200px;
    }
  }
</style>

<template>
  <modal ref="proposeProjectModal">
    <template v-slot:title>
      Согласование проекта
    </template>
    <template v-slot:body>
      <div >
        <div>
          <div class="text-base">
            Загрузить файл:
          </div>
          <div class="mt-4">
            <yo-file
              @input="upload"
              label="Загрузить"
              class-list="btn-sm btn-primary"
              accept=".doc,.docx"
            />
          </div>
        </div>
        <div class="flex mt-4 box p-2 text-base">
          <div class="file mr-5">
            <a class="w-7 file__icon file__icon--directory"></a>
          </div>
          {{ fileName }}
        </div>
        <div>
          <div class="form-group mt-4">
            <label>
              Комментарий:
            </label>
            <textarea v-model="comment" class="form-control"/>
          </div>
          <i class="sub-text font-light">
            * Для согласования проекта загрузите свой вариант и направьте его на согласование
          </i>
        </div>

      </div>
    </template>
    <template v-slot:footer>
      <yo-button
        @click="apply"
        label="Направить проект на согласование"
        class-list="_sm btn-primary"
      />
      <yo-button
        class="ms-2"
        @click="hide"
        label="Отмена"
        class-list="_sm _primary"
      />
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import YoFile from "@app/components/_ui/YoFile.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import {mapGetters} from "vuex";
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";

export default {
  name: "ProposeProjectModal",
  components: {YoButton, YoFile, Modal},
  data() {
    return {
      file: null,
      fileName: null,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },
  methods: {
    show() {
      this.file = null;
      this.comment = null;
      this.$refs.proposeProjectModal.show();
    },
    hide() {
      this.$refs.proposeProjectModal.hide();
    },
    upload(file) {
      this.fileName = file.name;
      this.file = file;
    },
    apply() {
      if (this.file === null) {
        return this.$toast.error('Выберите файл для отправки');
      }
      this.$emit('apply', {file: this.file, comment: this.comment});
    }

  }
}
</script>
<style lang="scss" scoped>
.sub-text {
  font-size: 14px;
  color: var(--color-gray-500);
}
.sub-text-red {
  font-size: 14px;
  color: rgb(var(--color-red-700));
}
</style>

<template>
  <div class="create-news-form">
    <div class="news-form">
      <div class="row">
        <div class="col-12 form-col">
          <div class="form-group">
            <label for="title">Заголовок</label>
            <input v-model="news.title" type="text" id="title" autocomplete="off">
          </div>
        </div>
        <div class="col-12 col-md-6 form-col">
          <div class="form-group">
            <label for="endAt">Дата окончания показа</label>
            <date-picker-facade
              v-model="news.endAt"
              id="endAt"
            />
          </div>
        </div>
        <div class="col-12 col-md-6 form-col">
          <div class="form-group">
            <label for="delay">Заголовок</label>
            <input v-model="news.delay" type="text" id="delay" autocomplete="off">
          </div>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
import DatePickerFacade from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "UpdateHeadNotification",
  components: {DatePickerFacade},
  props: ['news'],
  methods: {
    onFileChange256(e) {
      const file = e.target.files[0];
      let image = URL.createObjectURL(file);
      this.news.banners.size_256x256 = {
        blob: image,
        file: file,
      };
    },
    onFileChangeBackground(e) {
      const file = e.target.files[0];
      let image = URL.createObjectURL(file);
      this.news.banners.background = {
        blob: image,
        file: file,
      };
    }
  }
}
</script>

<style lang="scss" scoped>

.create-news-form {
  display: flex;
  margin-top: 40px;
}


</style>

<template>
  <div class="create-news-form">
    <div class="news-form">
      <div class="grid grid-cols-12 gap-6 mt-5">
        <div class="col-span-12">
          <div class="form-group">
            <label for="title">Заголовок</label>
            <input
              v-model="news.title"
              type="text"
              id="title"
              autocomplete="off"
              class="form-control"
            >
          </div>
        </div>
        <div class="col-span-12 md:col-span-6">
          <div class="form-group">
            <label for="startAt">Дата начала показа</label>
            <date-picker-facade
              v-model="news.startAt"
              id="startAt"
            />
          </div>
        </div>
        <div class="col-span-12 md:col-span-6">
          <div class="form-group">
            <label for="endAt">Дата окончания показа</label>
            <date-picker-facade
              v-model="news.endAt"
              id="endAt"
            />
          </div>
        </div>
        <div class="col-span-12 md:col-span-6">

          <div class="form-group">
            <label for="startAt">Длина показа сторис (в секундах)</label>
            <input
              v-model="news.delay"
              class="form-control"
              type="text"
              id="delay"
              autocomplete="off"
            >
          </div>

        </div>
      </div>

      <div class="upload-images">
        <div class="upload-image-block">
          <img
            v-if="news.banners.size_256x256.blob"
            :src="news.banners.size_256x256.blob"
            class="upload-image-preview"
          />
          <div>
            <input
              type="file"
              class="file-input"
              ref="imageUpload256"
              @change="onFileChange256"
              accept="jpg,jpeg,png"
            />
            <div class="upload-image-preview-form">
              <template v-if="!news.banners.size_256x256.blob">
                Загрузите изображение для сторис 256x256
              </template>
              <button
                @click="$refs.imageUpload256.click()"
                class="btn btn-primary"
              >
                <template v-if="!news.banners.size_256x256.blob">
                  Выбрать
                </template>
                <template v-else>
                  Обновить
                </template>
              </button>
            </div>
          </div>
        </div>

        <div class="upload-image-block">
          <img
            v-if="news.banners.background.blob"
            :src="news.banners.background.blob"
            class="upload-image-preview"
          />
          <div>
            <input type="file" class="file-input" ref="imageUploadBack" @change="onFileChangeBackground"  accept="jpg,jpeg,png"/>
            <div class="upload-image-preview-form">
              <template v-if="!news.banners.background.blob">
                Загрузите изображение для сторис 1080x1920
              </template>
              <button
                @click="$refs.imageUploadBack.click()"
                class="btn btn-primary"
              >
                <template v-if="!news.banners.background.blob">
                  Выбрать
                </template>
                <template v-else>
                  Обновить
                </template>
              </button>
            </div>
          </div>
        </div>
      </div>
    </div>

    <div class="preview-block">
      <h4>Превью</h4>
      <div class="preview-news-block">
        <div class="preview-news-show">
          <div
            :style="{backgroundColor:news.background, backgroundImage: 'url('+news.banners.size_256x256.blob+')'}"
            class="preview-news-show_image"
          >

          </div>
        </div>
        <div class="preview-news-list">
          <div class="preview-news-item-wrapper">

            <div
              :style="{backgroundColor:news.background, backgroundImage: 'url('+news.banners.size_256x256.blob+')'}"
              class="preview-news-item __half"
            >
            </div>
          </div>
          <div class="preview-news-item-wrapper">
            <div
              :style="{backgroundColor:news.background, backgroundImage: 'url('+news.banners.size_256x256.blob+')'}"
              class="preview-news-item __half"
            >
            </div>
          </div>
          <div class="preview-news-item-wrapper">
            <div
              :style="{backgroundColor:news.background, backgroundImage: 'url('+news.banners.size_256x256.blob+')'}"
              class="preview-news-item __half"
            >
            </div>
          </div>
        </div>
      </div>

      <div
        :style="{backgroundColor:news.background}"
        class="preview-block-stories"
      >
        <div class="preview-stories-background"
             :style="'background-image: url(' + news.banners.background.blob + ')'"></div>
      </div>
    </div>
  </div>
</template>

<script>
import DatePickerFacade from "@app/components/_ui/YoDatePicker/DatePickerFacade.vue";

export default {
  name: "UpdateStories",
  components: {DatePickerFacade},
  props: ['news'],
  created() {
    this.news.banners.background.blob = this.news.banners.background.path;
    this.news.banners.size_256x256.blob = this.news.banners.size_256x256.path;
  },
  methods: {
    onFileChange256(e) {
      console.log('onFileChange256');
      const file = e.target.files[0];
      console.log(file);
      let image = URL.createObjectURL(file);
      this.news.banners.size_256x256 = {
        blob: image,
        file: file,
        filename: file.name,
      };
    },
    onFileChangeBackground(e) {
      console.log('onFileChangeBackground');
      const file = e.target.files[0];
      let image = URL.createObjectURL(file);
      this.news.banners.background = {
        blob: image,
        file: file,
        filename: file.name,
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

.news-form {
  flex: 1;
}

.preview-block {
  display: flex;
  flex-direction: column;
  width: 340px;
  margin-left: 30px;
  border-radius: 10px;
  background-color: rgb(var(--color-gray-50));
  padding: 15px 20px;

  .preview-news-block {
    margin-bottom: 50px;
    user-select: none;

    .preview-news-show {
      height: 300px;
      width: 300px;

      .preview-news-show_image {
        background-repeat: no-repeat;
        background-size: cover;
        height: 100%;
        width: 100%;
        border-radius: 6px;
        cursor: pointer;
        background-color: rgb(var(--color-gray-50));
        box-shadow: inset 0 2px 9px 3px rgb(0 0 0 / 40%);
      }
    }

    .preview-news-list {
      display: flex;
      flex-direction: row;
      width: 100%;
      overflow-x: auto;
      margin-top: 10px;
    }

    .preview-news-item-wrapper {
      border-radius: 8px;
      box-shadow: 0 0 3px 0 rgb(var(--color-gray-100));
      border: 1px solid rgb(var(--color-yellow-700));
      padding: 1px;
      flex-basis: 107px;
      height: 107px;
      min-width: 107px;
      background-color: rgb(var(--color-gray-50));

      &:not(:last-child) {
        margin-right: 10px;
      }

      .preview-news-item {
        border-radius: 6px;
        background: var(--color-gray-10);
        padding: 10px 15px;
        height: 100%;
        width: 100%;
        display: flex;
        flex-direction: column;
        justify-content: flex-end;
        background-size: cover;
        cursor: pointer;

        .preview-newstitle {
          font-weight: 400;
          font-size: 16px;
          line-height: 16px;
          padding-left: 4px;
          color: rgb(var(--color-white));
          word-break: break-word;
        }
      }
    }

  }

  .preview-block-stories {
    width: 100%;
    height: 600px;
    background-color: rgb(var(--color-gray-50));

    .preview-stories-background {
      height: 100%;
      width: 100%;
      background-position: center;
      background-repeat: no-repeat;
      background-size: contain;
      border-radius: 5px;
      background-origin: content-box;
    }
  }
}

.upload-images {
  display: flex;
  margin-top: 30px;
  justify-content: space-between;
}

.upload-image-block {
  flex: 1;
  height: 300px;
  background-color: rgb(var(--color-gray-50));
  position: relative;
  border-radius: 7px;

  &:not(:first-child) {
    margin-left: 10px;
  }

  .file-input {
    display: none;
  }

  .upload-image-preview-form {
    position: absolute;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    padding: 10px;
    border-radius: 7px;
    background-color: rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(1px);

    &:hover {
      background-color: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(5px);
      color: rgb(var(--color-gray-50));
    }
  }

  .upload-image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 7px;
  }
}

/*@media (max-width: 480px) {
  .news_block {
    .preview-news-item-wrapper {
      border-radius: 8px;
      flex-basis: 100px;
      height: 100px;
      min-width: 100px;

      .preview-news-item {
        border-radius: 6px;
        padding: 10px 5px;

        .preview-newstitle {
          font-size: 14px;
          line-height: 14px;
        }
      }
    }
  }
}*/

</style>

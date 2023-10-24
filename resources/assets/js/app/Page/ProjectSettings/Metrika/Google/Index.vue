<template>
  <div class="content">

    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <router-link
              tabindex="0"
              aria-label="В настройки"
              class="create-bid-dashboard-link"
              :to="{name:'project-settings-index'}"
            >
              <span
                aria-hidden="true"
                class="create-bid-dashboard-link__back"
              >
                <svg focusable="false" width="24" height="24" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path
                  fill-rule="evenodd" clip-rule="evenodd"
                  d="M14.121 8.707a1 1 0 0 0-1.414-1.414L8 12l4.707 4.707a1 1 0 0 0 1.414-1.414L10.828 12l3.293-3.293Z"></path>
                </svg>
              </span>
              <span class="create-bid-dashboard-link__title">В настройки</span>
            </router-link>

            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Подключение Google Analytics
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Бесплатный сервис, предоставляемый Google для создания детальной статистики посетителей веб-сайтов
                </p>
              </div>
            </div>
          </div>

          <img
            src="@/images/partner/Google-Analytics.png"
            alt="Google Analytics"
            class="create-bid-dashboard-image"
            role="presentation"
          >

        </div>

      </div>
    </div>

    <div class="grid grid-cols-12 gap-6">
      <div
        class="col-span-12 md:col-span-4 xl:col-span-3"
      >
        <div class="form-group">
          <label for="entityInn">Индентификатор сайта</label>
          <validation-provider
            v-slot="v"
            :rules="{required: true}"
            ref="validationProvider"
            name="hash"
          >
            <div class="input-group">
              <input
                v-model="hash"
                :class="{ _error: v.failed }"
                id="hash"
                name="hash"
                pattern="\d*"
                type="text"
                class=" form-control"
                placeholder="hash"
                autocomplete="off"
              />
              <!--
              <loader
                v-if="isDataLoading"
                :background="true"
                height="30"
                width="30"
              />
              <svg-success
                v-if="isDataLoaded && !v.errors[0]"
                v-tooltip="{ content: tooltip, html: true }"
                class="text-gray-400 input-group_icon text-success"
              />-->
            </div>
            <span v-if="v.errors[0]" class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>

    </div>
    <button @click="save" class="btn btn-success mt-2">
      Подключить
    </button>

    <h2 class="font-medium text-2xl mt-8">
      Где его взять
    </h2>

    <img
      src="@/images/partner/example/google-metrika.png"
      alt="Пример токена который требуется"
      role="presentation"
      class="max-w-full mt-6"
    >
  </div>
</template>

<script>
import { ValidationProvider, ValidationObserver, extend } from "vee-validate";
import { required } from "vee-validate/dist/rules";
import SvgSuccess from "@app/components/svg/SvgSuccess.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";

extend("required", required);
export default {
  name: 'Index',
  components: {Loader, SvgSuccess, ValidationProvider, ValidationObserver},
  data() {
    return {
      hash: null
    }
  },
  methods: {
    save() {
      window.axios.get('//code.jivo.ru/widget/qFfvJ7CNQn')

    }
  }
};
</script>

<style lang="scss" scoped>
.create-bid-dashboard {
  position: relative;
  padding-bottom: 32px;
}

.create-bid-dashboard-content {
  position: relative;
  z-index: 1;
  width: 550px;
}

@media (min-width: 736px) and (max-width: 1359.98px) {
  .create-bid-dashboard-content {
    width: 415px;
  }
}

.create-bid-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-content {
    width: 100%;
  }
}

.create-bid-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}

.create-bid-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.create-bid-dashboard-description {
  margin-top: 12px;
}

.create-bid-dashboard-image {
  position: absolute;
  bottom: 0px;
  right: 0px;
  top: calc(50% - 33px);
  max-height: 65px;
  height: 100%;
  transform: translateX(calc(60% - 200px));
}

@media (max-width: 735.98px) {
  .create-bid-dashboard-image {
    display: none;
  }
}


@media (min-width: 736px) and (max-width: 1359.98px) {

  .create-bid-dashboard-image {
    height: 95%;
    transform: translateX(50%);
  }
}

.product-card {
  padding: 20px;
  height: 100%;
  min-height: 164px;
  position: relative;
  overflow: hidden;
  border: 1px solid rgba(38, 38, 38, 0.08);
  background: rgb(255, 255, 255);
  border-radius: 12px;
  box-shadow: rgba(38, 38, 38, 0.04) 0px 1px 2px, rgba(38, 38, 38, 0.16) 0px 2px 4px;

  &__title {
    font-size: 19px;
    font-family: SBSansDisplay, SBSans, Arial, Helvetica, sans-serif;
    line-height: 24px;
    letter-spacing: -0.3px;
    text-align: left;
    margin: 0px;
    padding: 0px;
    font-weight: 600;
    color: rgb(38, 38, 38);
  }

  &__description {
    padding: 0px;
    margin: 12px 0px;
    color: rgba(38, 38, 38, 0.7);
    font-family: SBSans, Arial, Helvetica, sans-serif;
    text-align: left;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
  }

  &__content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
  }

  &__image {
    position: absolute;
    top: 30px;
    right: 32px;
    height: 110px;
  }

  &__feature {
    text-align: left;
    font-weight: 400;
    font-size: 13px;
    line-height: 16px;
    letter-spacing: -0.3px;
    color: rgb(255, 255, 255);
    margin: 0px;
    padding: 4px 8px;
    background-color: rgb(var(--color-primary));
    border-radius: 10px;
  }
}

@media (min-width: 1360px) {
  .product-card__title {
    font-size: 22px;
    line-height: 28px;
  }
}
</style>

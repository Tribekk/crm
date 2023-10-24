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
                Подключение Jivosite
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Отслеживание событий и конверсий из формы онлайн-консультанта
                </p>
              </div>
            </div>
          </div>

          <svg
            class="create-bid-dashboard-image"
            xmlns="http://www.w3.org/2000/svg" id="Jivo_black.svg" width="140" height="50" viewBox="0 0 69 50">
            <path fill="#0b1f35" fill-rule="evenodd"
                  d="M222.211,28.477h-2.743a1.179,1.179,0,0,0-1.1,1.1V50.252a1.064,1.064,0,0,0,.33.777,1.03,1.03,0,0,0,.771.333h2.743a1.009,1.009,0,0,0,.738-0.333,0.993,0.993,0,0,0,.353-0.777V29.587a1.051,1.051,0,0,0-.353-0.744A0.937,0.937,0,0,0,222.211,28.477Zm25.027,0.056h-2.214a1.478,1.478,0,0,0-1.531.633l-6.323,13.99h-0.11l-6.026-13.99a1.015,1.015,0,0,0-.991-0.633h-2.985a0.939,0.939,0,0,0-.881.389,0.818,0.818,0,0,0,.055.888l9.8,21.509a1,1,0,0,0,.992.577h0.3a1,1,0,0,0,.936-0.577l9.8-21.508a0.821,0.821,0,0,0,.055-0.888A0.976,0.976,0,0,0,247.238,28.532Zm13.262-.521a10.915,10.915,0,0,0-8.162,3.509,11.6,11.6,0,0,0-3.393,8.361,11.889,11.889,0,0,0,3.371,8.45,11.089,11.089,0,0,0,16.291,0A11.8,11.8,0,0,0,272,39.88a11.6,11.6,0,0,0-3.393-8.361A10.866,10.866,0,0,0,260.5,28.011ZM265.292,45.1a6.594,6.594,0,0,1-9.617.034,7.412,7.412,0,0,1-1.949-5.241,7.144,7.144,0,0,1,1.949-5.108,6.413,6.413,0,0,1,4.825-2.043,6.264,6.264,0,0,1,4.792,2.043,7.14,7.14,0,0,1,1.949,5.108A7.544,7.544,0,0,1,265.292,45.1Zm-53.38-16.623H204.1a1.038,1.038,0,0,0-.738.356,1.049,1.049,0,0,0-.352.755v2.765a1.087,1.087,0,0,0,.352.777,1.05,1.05,0,0,0,.738.333h3.966V53.371a3.653,3.653,0,0,1-3.173,3.642H204.1a1.133,1.133,0,0,0-1.1,1.111v2.765a1.177,1.177,0,0,0,.3.777,1.041,1.041,0,0,0,.793.333h0.386a8.528,8.528,0,0,0,8.47-8.039,2.567,2.567,0,0,0,.044-0.522V29.587a1.063,1.063,0,0,0-.33-0.777A0.967,0.967,0,0,0,211.912,28.477Z"
                  transform="translate(-203 -12)"/>
            <path fill="#1bc339" fill-rule="evenodd"
                  d="M203.067,12c-0.683,12.98,9.891,14.824,9.891,14.824C212.43,12.61,203.067,12,203.067,12Z"
                  transform="translate(-203 -12)"/>
          </svg>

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
      src="@/images/partner/example/jivo-token-example.png"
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
  max-height: 280px;
  height: 100%;
  transform: translateX(calc(60% - 150px));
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

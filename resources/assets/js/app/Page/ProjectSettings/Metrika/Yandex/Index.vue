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
                Подключение Яндекс.Метрика
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Оценка посещаемости веб-сайта и анализа поведения пользователей
                </p>
              </div>
            </div>
          </div>


          <svg
              class="create-bid-dashboard-image"
              xmlns="http://www.w3.org/2000/svg" width="260" viewBox="0 0 130 28" fill="none">
            <mask id="a" style="mask-type:alpha" maskUnits="userSpaceOnUse" x="0" y="1" width="26" height="27">
              <ellipse cx="13" cy="14.001" rx="13" ry="13" fill="#fff"/>
            </mask>
            <g mask="url(#a)">
              <path fill="url(#b)" d="M0 1.002h26v26H0z"/>
              <path d="M0 17h8v10H0V17z" fill="url(#c)"/>
              <path d="M8 13.8c0-1.68 0-2.52.327-3.162a3 3 0 0 1 1.311-1.311C10.28 9 11.12 9 12.8 9H18v18H8V13.8z"
                    fill="url(#d)"/>
              <path d="M18 1h8v26h-8V1z" fill="url(#e)"/>
            </g>
            <path
                d="M39.826 23.444h2.966l3.916-14.492v14.492h3.246V4H45.42l-3.944 14.576L37.504 4H33v19.444h2.91V8.951l3.916 14.492zm23.697-.952V19.78c-1.035.699-2.77 1.314-4.392 1.314-2.434 0-3.357-1.147-3.497-3.497h8.03v-1.762c0-4.896-2.155-6.742-5.484-6.742-4.056 0-5.987 3.105-5.987 7.357 0 4.896 2.406 7.274 6.659 7.274 2.126 0 3.692-.56 4.672-1.23zm-5.399-10.77c1.65 0 2.154 1.37 2.154 3.133v.28h-4.644c.084-2.239.895-3.414 2.49-3.414zm17.383.279v-2.63H64.344v2.63h3.917v11.443h3.33V12h3.916zm5.048-2.63h-3.077V27.5h3.329v-5.707c.84 1.259 2.07 1.93 3.497 1.93 3.245 0 5.483-2.602 5.483-7.33 0-4.7-2.182-7.301-5.315-7.301-1.567 0-2.854.727-3.749 2.098l-.168-1.819zm2.91 11.722c-1.763 0-2.658-1.426-2.658-4.672 0-3.273.951-4.7 2.825-4.7 1.819 0 2.714 1.427 2.714 4.672 0 3.274-.951 4.7-2.881 4.7zm8.547-11.722v14.072h2.966l5.091-8.7v8.7h3.218V9.372h-2.966l-5.091 8.701v-8.7h-3.218zm22.323 14.073h3.777l-5.343-7.47 4.7-6.603h-3.358l-4.7 6.603V9.37h-3.329v14.072h3.329v-6.798l4.924 6.799zm15.134-9.596c0-3.414-1.734-4.7-5.259-4.7-2.21 0-3.945.699-4.952 1.287v2.77c.895-.672 2.854-1.4 4.56-1.4 1.595 0 2.322.56 2.322 2.07v.784h-.531c-5.092 0-7.358 1.678-7.358 4.532s1.734 4.448 4.308 4.448c1.959 0 2.798-.643 3.441-1.315h.14c.028.364.14.84.252 1.12h3.245a35.39 35.39 0 0 1-.168-3.442v-6.154zm-3.329 6.238c-.42.616-1.203 1.12-2.378 1.12-1.399 0-2.098-.784-2.098-1.987 0-1.595 1.147-2.182 4.001-2.182h.475v3.05z"
                fill="#1B202B"/>
            <defs>
              <linearGradient id="b" x1="18.633" y1="19.851" x2="-2.817" y2="-10.049" gradientUnits="userSpaceOnUse">
                <stop stop-color="#4643B9"/>
                <stop offset="1" stop-color="#1E8AFF"/>
              </linearGradient>
              <linearGradient id="c" x1="8.527" y1="23.54" x2="-15.121" y2="19.421" gradientUnits="userSpaceOnUse">
                <stop stop-color="#FF002E"/>
                <stop offset="1" stop-color="#FFADA1"/>
              </linearGradient>
              <linearGradient id="d" x1="69.5" y1="66.5" x2="75.453" y2="17.813" gradientUnits="userSpaceOnUse">
                <stop stop-color="#3C3BA0"/>
                <stop offset=".49" stop-color="#1E8AFF"/>
                <stop offset="1" stop-color="#00B2FF"/>
              </linearGradient>
              <linearGradient id="e" x1="18" y1="2.337" x2="40.642" y2="14.037" gradientUnits="userSpaceOnUse">
                <stop stop-color="#FFEA1A"/>
                <stop offset="1" stop-color="#FFB800"/>
              </linearGradient>
            </defs>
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
              {{ metric.id }}
            </div>
            <span v-if="v.errors[0]" class="error_text">{{ v.errors[0] }}</span>
          </validation-provider>
        </div>
      </div>

    </div>

    <template v-if="metric.id">
      <div class="box p-4 mt-6">
        <users-line
            :items="metricsReport.monthStat"
        />
      </div>
      <div class="box p-4 mt-6">
        <h2>Отчет «Браузеры»</h2>
        <table class="intro-y table">
          <tbody>
          <tr v-for="(row, keyRow) in Object.values(metricsReport.browsers)" :key="keyRow">
            <td v-for="(column, keyCol) in Object.values(row)" :key="keyCol">
              {{ column }}
            </td>
          </tr>
          </tbody>
        </table>
      </div>
      <div class="box p-4 mt-6">
        <h2>Отчет «Источники, сводка»</h2>
        <table class="intro-y table">
          <tbody>
          <tr v-for="(row, keyRow) in Object.values(metricsReport.source)" :key="keyRow">
            <td v-for="(column, keyCol) in Object.values(row)" :key="keyCol">
              {{ column }}
            </td>
          </tr>
          </tbody>
        </table>
      </div>

    </template>
    <template v-if="!metric || !metric.id">
      <h2 class="font-medium text-2xl mt-8">
        Где его взять
      </h2>

      <img
          src="@/images/partner/example/yandex-metrika-example.png"
          alt="Пример токена который требуется"
          role="presentation"
          class="max-w-full mt-6"
      >
    </template>
  </div>
</template>

<script>
import { ValidationProvider, ValidationObserver, extend } from "vee-validate";
import { required } from "vee-validate/dist/rules";
import SvgSuccess from "@app/components/svg/SvgSuccess.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";
import ApiMetricsService from "@/js/api/Admin/MetricsService";
import UsersLine from "@app/Page/ProjectSettings/Metrika/Yandex/UsersLine.vue";

extend("required", required);
export default {
  name: 'Index',
  components: {UsersLine, Loader, SvgSuccess, ValidationProvider, ValidationObserver},
  data() {
    return {
      metric: {},
      metricsReport: {},
    }
  },
  created() {
    this.metric = window.projectConfig.metric.yandex
    ApiMetricsService.getYandexMetrics()
        .then(data => {

          this.metricsReport = data
        })
  },
  methods: {}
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

<template>
  <div class="content">

    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Настройки системы
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Персонализируйте систему под ваш вкус и ваши процессы
                </p>
              </div>
            </div>
          </div>
          <img
            src="@/images/illustrations/user-interface-background.png"
            alt=""
            role="presentation"
            class="create-bid-dashboard-image"
          >

        </div>

      </div>
    </div>

    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link
        :to="{name:'create-bid-bg-classic'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Банковские продукты
            </h4>
            <div class="product-card__description">
              <p>
                Продукты доступные к заведению на системе
              </p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/hand-setting.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'project-feedback-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Сбор обратной связи
            </h4>
            <div class="product-card__description">
              <p>Настройте свою систему поддержки пользователей</p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/support.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'project-source-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Базы данных
            </h4>
            <div class="product-card__description">
              <p>
                База победителей, ГирБО, ЕРГЮЛ
              </p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/cloud_storage_gos_base.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'project-crm-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              CRM
            </h4>
            <div class="product-card__description">
              <p>
                Лиды, Сделки, Контакт-центр, маркетинг
              </p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/bpm-crm.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>
      <router-link
        :to="{name:'project-mailing-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Информирование
            </h4>
            <div class="product-card__description">
              <p>
                Email и СМС рассылки
              </p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/blue-email-with-bell-notification.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'project-metrika-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Метрики Сайта
            </h4>
            <div class="product-card__description">
              <p>
                Оценки посещаемости веб-сайтов и анализа поведения пользователей с помощью Яндекс.Метрика, Google
                Analytics
              </p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/chart-growth-report-financial.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'project-directories'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Справочники
            </h4>
            <div class="product-card__description">
              <p>Полный список системных справочников</p>
            </div>
            <p class="product-card__feature">Подключен</p>
          </div>

          <img
            src="@/images/illustrations/fill-profile.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

    </div>

    <h2 class="font-medium text-2xl mt-6">
      Активные модули
    </h2>

    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link
        :to="{name:'create-bid-bg-corp'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Акты с сотрудниками
            </h4>
            <div class="product-card__description">
              <p>
                Автоматическое формирование акт-отчета
              </p>
            </div>
            <p class="product-card__feature">Включен</p>
          </div>

          <img
            src="@/images/illustrations/folder-file.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>

      <router-link
        :to="{name:'create-bid-bg-corp'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">

            <h4 class="product-card__title">
              Модуль новостей
            </h4>
            <div class="product-card__description">
              <p>
                Информирование ваших пользователей - сторис, статьи, банера
              </p>
            </div>
            <p class="product-card__feature">Включен</p>
          </div>

          <img
            src="@/images/illustrations/news.png"
            alt=""
            role="presentation"
            class="product-card__image"
          >
        </div>
      </router-link>
    </div>

    <h2 class="font-medium text-2xl mt-6">
      Интеграции
    </h2>

    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link
        :to="{name:'create-bid-bg-corp'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">
            <img
              src="@/images/partner/dadata-logo.svg"
              alt=""
              role="presentation"
              style="height: 50px"
            >
            <div class="product-card__description ">
              <p>
                Быстрый ввод адресов, компаний, банков, ФИО, email и ещё много чего
              </p>
            </div>
            <p class="product-card__feature">Включен</p>
          </div>


        </div>
      </router-link>
    </div>

  </div>
</template>

<script>

export default {
  name: 'Index',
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
  padding: 0;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0;
    padding: 0;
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
  margin: 0;
  padding: 0;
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
  bottom: 0;
  right: 0;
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
  box-shadow: rgba(38, 38, 38, 0.04) 0 1px 2px, rgba(38, 38, 38, 0.16) 0 2px 4px;

  &__title {
    font-size: 19px;
    font-family: Roboto, Arial, sans-serif;
    line-height: 24px;
    letter-spacing: -0.3px;
    text-align: left;
    margin: 0;
    padding: 0;
    font-weight: 600;
    color: rgb(38, 38, 38);
  }

  &__description {
    padding: 0;
    margin: 12px 0;
    color: rgba(38, 38, 38, 0.7);
    font-family: Roboto, Arial, sans-serif;
    text-align: left;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
  }

  &__content {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    width: 230px;
  }

  &__image {
    position: absolute;
    top: 30px;
    right: 32px;
    height: auto;
    max-height: 110px;
    max-width: 160px;
  }

  &__feature {
    text-align: left;
    font-weight: 400;
    font-size: 13px;
    line-height: 16px;
    letter-spacing: -0.3px;
    color: rgb(var(--text-primary));
    margin: 0;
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

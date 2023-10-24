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
                Сбор обратной связи
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Получение обратной связи пользователей по удобному вам каналу
                </p>
              </div>
            </div>
          </div>
          <img
            src="@/images/illustrations/support.png"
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
            <svg
              role="presentation"
              width="195" height="35" viewBox="0 0 195 35" xmlns="http://www.w3.org/2000/svg"><g fill="none"><path d="M132.5 25.4h17.6v-3.9h-11.6c1.6-6.4 11.4-7.8 11.4-14.9 0-3.8-2.6-6.6-8.1-6.6-3.4 0-6.4 1-8.4 2l1.2 3.6c1.8-.9 3.9-1.7 6.5-1.7 2 0 3.9.9 3.9 3.2 0 5.2-11.5 5.6-12.5 18.3zm18.1-6.2h11.3v6.2h4.5v-6.2h3.8v-3.8h-3.8V0h-3.3l-12.5 16.2v3zm5.1-3.6 6.4-8.6c0 .7-.2 2.9-.2 4.9v3.6h-3c-.9 0-2.6.1-3.2.1z" fill="#005893"></path><path d="M4.7 21.6v-7.9h1.9c1.7 0 3.1.2 4.1.8 1 .6 1.6 1.6 1.6 3.2 0 2.7-1.6 3.9-5.4 3.9H4.7zM.1 25.4h6.7c7.5 0 10.2-3.3 10.2-7.9 0-3.1-1.3-5.2-3.6-6.4-1.8-1-4.1-1.3-6.9-1.3H4.7v-6h10.1L16 .1H0v25.3h.1zm20 0h4.4l5.7-8.2c1.1-1.5 1.9-3 2.4-3.8h.1c-.1 1.1-.2 2.5-.2 3.9v8H37v-18h-4.4l-5.7 8.2c-1 1.5-1.9 3-2.4 3.8h-.1c.1-1.1.2-2.5.2-3.9v-8h-4.5v18zm24.6 0h4.6V11.1h5.4l1.2-3.8H39.2v3.8h5.5v14.3zm12.8 9.1H62v-9.1c.9.3 1.8.4 2.8.4 5.7 0 9.4-3.9 9.4-9.5 0-5.8-3.4-9.5-9.9-9.5-2.5 0-4.9.5-6.9 1.1v26.6h.1zm4.5-13V10.9c.7-.2 1.3-.3 2.1-.3 3.3 0 5.4 1.8 5.4 5.7 0 3.5-1.7 5.7-5.1 5.7-.9 0-1.6-.2-2.4-.5zm14.9 3.9h4.4l5.7-8.2c1.1-1.5 1.9-3 2.4-3.8h.1c-.1 1.1-.2 2.5-.2 3.9v8h4.5v-18h-4.4l-5.7 8.2c-1 1.5-1.9 3-2.4 3.8h-.1c.1-1.1.2-2.5.2-3.9v-8h-4.5v18zm20.5 0h4.6v-7.5h2.7c.5 0 1 .5 1.6 1.7l2.3 5.8h4.9l-3.3-6.9c-.6-1.2-1.2-1.9-2.1-2.2v-.1c1.5-.9 1.7-3.5 2.6-4.8.3-.4.7-.6 1.3-.6.3 0 .7 0 1 .2V7.1c-.5-.2-1.4-.3-1.9-.3-1.6 0-2.6.6-3.3 1.6-1.5 2.2-1.5 6-3.7 6H102V7.3h-4.6v18.1zm26.3.4c2.5 0 4.8-.8 6.2-1.8l-1.3-3.1c-1.3.7-2.5 1.2-4.2 1.2-3.1 0-5.1-2-5.1-5.7 0-3.3 2-5.9 5.4-5.9 1.8 0 3.1.5 4.4 1.4V8c-1-.6-2.6-1.2-4.9-1.2-5.4 0-9.6 4-9.6 9.7 0 5.2 3.2 9.3 9.1 9.3z" fill="#0BBBEF"></path><path d="M185.1 19.2c4.9 0 8.9-4 8.9-8.9s-4-8.9-8.9-8.9-8.9 4-8.9 8.9c.1 4.9 4 8.9 8.9 8.9z" stroke-width="1.769" stroke="#005893"></path><path d="M190.7 10.3h-4.9V5.4h-1.3v6.2h6.2v-1.3z" fill="#005893"></path></g></svg>

            <div class="product-card__description">
              <p>
                Отслеживание чатов
                Сбор сообщений из разных каналов Битрикс24 и сохранение в CRM
              </p>
            </div>
            <p class="product-card__feature">
              Подключен
            </p>
          </div>
        </div>
      </router-link>

      <router-link
        :to="{name:'project-feedback-jivo-setting-index'}"
        class="col-span-12 sm:col-span-6"
      >
        <div class="product-card">
          <div class="product-card__content">
            <svg xmlns="http://www.w3.org/2000/svg" id="Jivo_black.svg" width="69" height="50" viewBox="0 0 69 50">
              <path fill="#0b1f35" fill-rule="evenodd" d="M222.211,28.477h-2.743a1.179,1.179,0,0,0-1.1,1.1V50.252a1.064,1.064,0,0,0,.33.777,1.03,1.03,0,0,0,.771.333h2.743a1.009,1.009,0,0,0,.738-0.333,0.993,0.993,0,0,0,.353-0.777V29.587a1.051,1.051,0,0,0-.353-0.744A0.937,0.937,0,0,0,222.211,28.477Zm25.027,0.056h-2.214a1.478,1.478,0,0,0-1.531.633l-6.323,13.99h-0.11l-6.026-13.99a1.015,1.015,0,0,0-.991-0.633h-2.985a0.939,0.939,0,0,0-.881.389,0.818,0.818,0,0,0,.055.888l9.8,21.509a1,1,0,0,0,.992.577h0.3a1,1,0,0,0,.936-0.577l9.8-21.508a0.821,0.821,0,0,0,.055-0.888A0.976,0.976,0,0,0,247.238,28.532Zm13.262-.521a10.915,10.915,0,0,0-8.162,3.509,11.6,11.6,0,0,0-3.393,8.361,11.889,11.889,0,0,0,3.371,8.45,11.089,11.089,0,0,0,16.291,0A11.8,11.8,0,0,0,272,39.88a11.6,11.6,0,0,0-3.393-8.361A10.866,10.866,0,0,0,260.5,28.011ZM265.292,45.1a6.594,6.594,0,0,1-9.617.034,7.412,7.412,0,0,1-1.949-5.241,7.144,7.144,0,0,1,1.949-5.108,6.413,6.413,0,0,1,4.825-2.043,6.264,6.264,0,0,1,4.792,2.043,7.14,7.14,0,0,1,1.949,5.108A7.544,7.544,0,0,1,265.292,45.1Zm-53.38-16.623H204.1a1.038,1.038,0,0,0-.738.356,1.049,1.049,0,0,0-.352.755v2.765a1.087,1.087,0,0,0,.352.777,1.05,1.05,0,0,0,.738.333h3.966V53.371a3.653,3.653,0,0,1-3.173,3.642H204.1a1.133,1.133,0,0,0-1.1,1.111v2.765a1.177,1.177,0,0,0,.3.777,1.041,1.041,0,0,0,.793.333h0.386a8.528,8.528,0,0,0,8.47-8.039,2.567,2.567,0,0,0,.044-0.522V29.587a1.063,1.063,0,0,0-.33-0.777A0.967,0.967,0,0,0,211.912,28.477Z" transform="translate(-203 -12)"/>
              <path fill="#1bc339" fill-rule="evenodd" d="M203.067,12c-0.683,12.98,9.891,14.824,9.891,14.824C212.43,12.61,203.067,12,203.067,12Z" transform="translate(-203 -12)"/>
            </svg>

            <div class="product-card__description">
              <p>
                Отслеживание событий и конверсий из формы онлайн-консультанта
              </p>
            </div>
<!--            <p class="product-card__feature">от 2%</p>-->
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

<template>
  <div class="content ">
    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <router-link
              tabindex="0"
              aria-label="В каталог"
              class="create-bid-dashboard-link"
              :to="{name:'create-bid'}"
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
              <span class="create-bid-dashboard-link__title">В каталог</span>
            </router-link>
            <div class="create-bid-dashboard-card">
              <h1 class="create-bid-dashboard-title">
                Кредит
              </h1>
              <div class="create-bid-dashboard-description">
                <p>
                  Деньги по различным продуктам
                </p>
              </div>
            </div>
          </div>
          <img
            src="@/images/illustrations/cartoon-character-with-safe-gold.png"
            alt=""
            role="presentation"
            class="create-bid-dashboard-image"
          >

        </div>

      </div>
    </div>


    <div class="">
      <div
        v-if="$store.getters['user/isBlocked']"
        class="alert alert-danger "
      >
        <b>Аккаунт временно заблокирован.</b> В связи с этим вы не можете
        осуществлять подачу заявок.<br/>
        За подробной информацией обратитесь к вашему куратору
      </div>

      <div v-else>
        <div class="grid grid-cols-12 gap-6 mt-5">
          <a
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Кредит на исполнение контракта
                </h4>
                <div class="product-card__description">
                  <p>Решение за пару минут</p>
                </div>
                <p class="product-card__feature">от 2%</p>
              </div>

              <img
                src="@/images/illustrations/product-secure.png"
                alt=""
                role="presentation"
                class="product-card__image"
              >
            </div>
          </a>

          <a
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Кредит на пополнение оборотных средств
                </h4>
                <div class="product-card__description">
                  <p>Решение в тещение дня</p>
                </div>
                <p class="product-card__feature">от 8%</p>
              </div>

              <img
                src="@/images/illustrations/bundle-money.png"
                alt=""
                role="presentation"
                class="product-card__image"
              >
            </div>
          </a>

          <a
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Корпоративный кредит
                </h4>
                <div class="product-card__description">
                  <p>Решение в тещение дня</p>
                </div>
                <p class="product-card__feature">от 8%</p>
              </div>

              <img
                src="@/images/illustrations/big-product.png"
                alt=""
                role="presentation"
                class="product-card__image"
              >
            </div>
          </a>
          <a
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Лизинг
                </h4>
                <div class="product-card__description">
                  <p>Решение в тещение дня</p>
                </div>
                <p class="product-card__feature">от 8%</p>
              </div>

              <img
                src="@/images/illustrations/background-cost-living-going-up.png"
                alt=""
                role="presentation"
                class="product-card__image"
              >
            </div>
          </a>
          <a
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  КраудКредит
                </h4>
                <div class="product-card__description">
                  <p>Решение в тещение дня</p>
                </div>
                <p class="product-card__feature">от 8%</p>
              </div>

              <img
                src="@/images/illustrations/bundle-money.png"
                alt=""
                role="presentation"
                class="product-card__image"
              >
            </div>
          </a>
        </div>
      </div>

    </div>
  </div>
</template>

<script>
export default {
  name: "CreateCredit",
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
    width: 230px;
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

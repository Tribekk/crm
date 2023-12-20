<template>
  <div class="content">
    <create-product-header title="Банковская гарантия"
                           description="Лучшие условия для участников закупок"
    />

    <div>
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
          <router-link
            :to="{name:'create-bid-bg-classic'}"
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Банковская гарантия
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
          </router-link>

          <router-link
            :to="{name:'create-bid-bg-corp'}"
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Корпоративная банковская гарантия
                </h4>
                <div class="product-card__description">
                  <p>Решение в течении дня</p>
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
          </router-link>

          <router-link
            :to="{name:'create-bid-bg-commercial'}"
            class="col-span-12 sm:col-span-6"
          >
            <div class="product-card">
              <div class="product-card__content">

                <h4 class="product-card__title">
                  Коммерческая гарантия
                </h4>
                <div class="product-card__description">
                  <p>Решение в течении дня</p>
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
          </router-link>
        </div>
      </div>

    </div>
  </div>
</template>

<script>

import CreateProductHeader from "@app/Page/Bid/Create/_components/CreateProductHeader.vue";

export default {
  name: "CreateBg",
  components: {CreateProductHeader},
};
</script>

<style lang="scss" scoped>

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
    font-family: SBSansDisplay, SBSans, Arial, Helvetica, sans-serif;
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
    width: 194px;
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

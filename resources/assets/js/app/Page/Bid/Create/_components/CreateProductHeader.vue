<template>
  <div class="page-head-card full-width__outer">
    <div class="full-width__inner">
      <div class="create-bid-dashboard">
        <div class="create-bid-dashboard-content">
          <return-route route="create-bid" title="В каталог"/>
          <div class="create-bid-dashboard-card">
            <h1 class="create-bid-dashboard-title">
              {{ title }}
            </h1>
            <div v-if="description" class="create-bid-dashboard-description">
              <p>
                {{ description }}
              </p>
            </div>
          </div>
        </div>
        <img v-if="image === 'product-secure'"
          src="@/images/illustrations/product-secure.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
        <img v-else-if="image === 'logic-concept'"
          src="@/images/illustrations/logic-concept.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
        <img v-else-if="image === 'bundle-money'"
          src="@/images/illustrations/bundle-money.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
        <img v-else-if="image === 'big-product'"
          src="@/images/illustrations/big-product.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
        <img v-else-if="image === 'cartoon-character-with-safe-gold'"
          src="@/images/illustrations/cartoon-character-with-safe-gold.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
        <img v-else-if="image === 'background-cost-living-going-up'"
          src="@/images/illustrations/background-cost-living-going-up.png"
          alt=""
          role="presentation"
          class="create-bid-dashboard-image"
        >
      </div>
    </div>
  </div>
</template>

<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";

export default {
  name: "CreateProductHeader",
  components: {
    ReturnRoute
  },
  props: {
    title: {
      type: String,
      required: true,
    },
    description: {
      type: String,
      required: false,
    },
    image: {
      type: String,
      required: false,
      default: 'product-secure',
    },
  },
}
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

</style>

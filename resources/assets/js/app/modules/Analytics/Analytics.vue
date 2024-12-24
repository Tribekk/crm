<template>
  <div class="content">
    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link :to="{name:'analytics-created-bids'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Созданные заявки
            </h4>
            <div class="product-card__description">
              <p>Созданные заявки за период в разрезе менеджеров и отделов</p>
              <p>Количество, сумма БГ, сумма кредитов, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-issued-bg'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Выданные гарантии
            </h4>
            <div class="product-card__description">
              <p>Выданные заявки за период в разрезе менеджеров и отделов</p>
              <p>Количество, сумма БГ, сумма кредитов, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-advertising-traffic'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Рекламный трафик
            </h4>
            <div class="product-card__description">
              <p>Анализ рекламного трафика в разрезе менеджеров и отделов</p>
              <p>Новый заявки, выданные заявки: количество, сумма, бюджет</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-pl'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              P&L
            </h4>
            <div class="product-card__description">
              <p>Выдачи за период</p>
              <p>Компании, дата выдачи, банк/портал, ЛК выдачи, тариф банка, КВ, агенты, доходы, ЗП</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'analytics-pl'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Еженедельный отчет по выручке
            </h4>
            <div class="product-card__description">
              <p>В разрезе менеджеров</p>
              <p>Кол-во сделок, выручка, средняя выручка за 3 мес, выручка за полугодие</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'consolidated-banks'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Сводный отчет по банкам
            </h4>
            <div class="product-card__description">
              <p>Сумма КВ в разрезе каждого банка за период</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'internship-effectiveness'}" class="col-span-12 sm:col-span-3">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Эффективность стажировки
            </h4>
            <div class="product-card__description">
              <p>Эффективность работы менеджеров в первый год</p>
            </div>
          </div>
        </div>
      </router-link>
    </div>
  </div>
</template>
<script>

export default {
  name: "Analytics",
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

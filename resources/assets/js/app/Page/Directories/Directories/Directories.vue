<template>
  <div class="content">
    <div class="grid grid-cols-12 gap-6 mt-5">
      <router-link :to="{name:'directory-organizations'}" class="col-span-12 sm:col-span-6">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Организации
            </h4>
            <div class="product-card__description">
              <p>Настройте список ЮЛ и ИП</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'directory-departments'}" class="col-span-12 sm:col-span-6">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Отделы
            </h4>
            <div class="product-card__description">
              <p>Настройте свой список отделов</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'directory-task-types'}" class="col-span-12 sm:col-span-6">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Типы задач
            </h4>
            <div class="product-card__description">
              <p>Список возможных типов задач</p>
            </div>
          </div>
        </div>
      </router-link>
      <router-link :to="{name:'directory-documents'}" class="col-span-12 sm:col-span-6">
        <div class="product-card">
          <div class="product-card__content">
            <h4 class="product-card__title">
              Документы
            </h4>
            <div class="product-card__description">
              <p>Справочник документов, шаблоны документов</p>
            </div>
          </div>
        </div>
      </router-link>
    </div>
  </div>
</template>
<script>

import ReturnRoute from "@app/components/Basic/ReturnRoute.vue";

export default {
  name: "Directories",
  components: {ReturnRoute},
}
</script>

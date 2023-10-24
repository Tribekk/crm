<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'contacts'}">Контакты</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">

      <div class="content-wrapper">
        <div class="box support-menu" id="supportMenu">
          <div class="px-5 py-5 sm:py-3 border-b">
            <h2 class="font-medium text-lg mr-auto">
              Связаться с нами
            </h2>
          </div>
          <div v-if="hasContactInfo" class="p-5">
            <a
              :href="'tel:' + contactInfo.phone"
              target="_blank"
              class="support-menu_item"
            >
              <div class="flex items-center">
                <svg-phone class="mr-4"/>
                Позвонить
              </div>
              <b class="ml-2">{{contactInfo.phone | phoneFormat}}</b>
            </a>
            <a
              :href="'mailto:' + contactInfo.email"
              target="_blank"
              class="support-menu_item"
            >
              <div class="flex items-center">
                <svg-mail class="mr-4"/>
                Написать на почту
              </div>
              <b class="ml-2">{{ contactInfo.email }}</b>
            </a>
            <a
              :href="'https://t.me/'+contactInfo.telegram"
              target="_blank"
              class="support-menu_item"
            >
              <div class="flex items-center">
                <svg-telegram-full class="mr-4"/>
                Telegram
              </div>
              <b class="ml-2">@{{ contactInfo.telegram }}</b>
            </a>
            <div v-if="isInitBitrix" @click="openChat" class="support-menu_item">
              <div class="flex items-center">
                <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-4">
                  <path fill-rule="evenodd" clip-rule="evenodd"
                        d="M12 17.86c4.97 0 9-3.297 9-7.364s-4.03-7.364-9-7.364-9 3.297-9 7.364c0 2.452 1.465 4.624 3.717 5.962-.677 2.418-1.837 4.41-1.837 4.41s3.568-.864 6.327-3.037c.26.019.526.029.793.029Z"
                        fill="#F2AF29"/>
                </svg>
                Написать в чат
              </div>
            </div>
          </div>
        </div>

        <div v-if="$store.getters['user/isAgent'] && $store.getters['user/agent/isPriority']" class="box support-menu mt-5">

          <div class="p-5 border-b">
            Ваш персональный менеджер
          </div>
          <div class="py-5">
            <div class="support-menu_item p-5">
              <div class="flex items-center">
                ФИО
              </div>
              <b class="ml-2">
                {{ $store.getters['user/agent/curator'].fio }}
              </b>
            </div>
            <a
              :href="'tel:' + $store.getters['user/agent/curator'].phone"
              target="_blank"
              class="support-menu_item p-5"
            >
              <div class="flex items-center">
                <svg-phone class="mr-4"/>
                Позвонить
              </div>
              <b class="ml-2">
                {{ $store.getters['user/agent/curator'].phone | phoneFormat }}
              </b>
            </a>
            <a
              :href="'mailto:' + $store.getters['user/agent/curator'].email"
              target="_blank"
              class="support-menu_item p-5"
            >
              <div class="flex items-center">
                <svg-mail class="mr-4"/>
                Написать на почту
              </div>
              <b class="ml-2">
                {{ $store.getters['user/agent/curator'].email }}
              </b>
            </a>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import { phoneFilter } from "@app/util/filters";
import SvgTelegramFull from "@app/components/svg/SvgTelegramFull.vue";
import SvgMail from "@app/components/svg/SvgMail.vue";
import SvgPhone from "@app/components/svg/SvgPhone.vue";
import { mapGetters } from "vuex";
import _ from "lodash";

export default {
  name: 'Index',
  components: {SvgPhone, SvgMail, SvgTelegramFull},
  computed: {
    ...mapGetters(['contactInfo']),
    hasContactInfo() {
      return !_.isEmpty(this.contactInfo);
    },
    isAgent() {
      return this.$store.getters['user/type'] === 'agent';
    },
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
  },
  methods: {
    openChat() {
      window.BX.LiveChat.openLiveChat()
    },
    isInitBitrix() {
      return window.BX;
    },
  }
};
</script>

<style lang="scss" scoped>
.support-menu {

  .support-menu_item {
    display: flex;
    align-items: center;
    cursor: pointer;
    min-height: 48px;
    padding: 4px 14px;
    color: var(--color-black);

    &:not(:last-child) {
      border-bottom: 1px solid rgba(0, 0, 0, .12);
    }

    &:hover {
      background-color: rgb(var(--color-darkmode-900,var(--color-gray-100)));
    }
  }
}

@media (max-width: 480px) {
  .support-menu .support-menu_item {
    justify-content: space-between;
  }
}
</style>

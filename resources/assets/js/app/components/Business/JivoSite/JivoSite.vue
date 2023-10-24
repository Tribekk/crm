<template>
  <div class="support-block">
    <div href="#" class="support-menu" id="supportMenu">
      <a
        v-if="telegramBot"
        :href="'https://t.me/' + telegramBot"
        target="_blank"
        class="support-menu_item"
      >
        <svg-telegram-full class="mr-2"/>
        Telegram
      </a>
      <div @click="openChat" class="support-menu_item">
        <svg width="24" height="24" fill="none" xmlns="http://www.w3.org/2000/svg" class="mr-2">
          <path fill-rule="evenodd" clip-rule="evenodd"
                d="M12 17.86c4.97 0 9-3.297 9-7.364s-4.03-7.364-9-7.364-9 3.297-9 7.364c0 2.452 1.465 4.624 3.717 5.962-.677 2.418-1.837 4.41-1.837 4.41s3.568-.864 6.327-3.037c.26.019.526.029.793.029Z"
                fill="#F2AF29"/>
        </svg>
        Написать в чат
      </div>
    </div>
    <div @click="openChat" href="#" class="support__button" id="supportButton">
      <svg-chat/>
    </div>
    <!--    <div class="support__shadow"></div>-->
  </div>
</template>

<script>
import SvgChat from "@app/components/svg/SvgChat.vue";
import SvgTelegramFull from "@app/components/svg/SvgTelegramFull.vue";

export default {
  name: "JivoSite",
  components: {SvgTelegramFull, SvgChat},
  data() {
    return {
      telegramBot: null,
    }
  },
  created() {
    this.telegramBot = window.jivo_config?.joint?.tg?.botname ?? null
    /*window.jivo_onMessageReceived = (res = null) => {
      console.log('jivo_onMessageReceived');
    }
    window.jivo_onAccept = (res = null) => {
      console.log('jivo_onAccept');
    }*/
  },
  methods: {
    openChat() {
      window.jivo_api.open()
    }
  }
}
</script>

<style lang="scss" scoped>

//region help
.support-block {
  position: fixed;
  display: flex;
  flex-direction: column;
  align-items: flex-end;

  margin-bottom: 35px;
  margin-right: 35px;
  bottom: 0;
  right: 0;
  z-index: 99;

  &:hover {
    .support-menu {
      display: block;
    }
  }
}

.support-menu {
  display: none;
  overflow: hidden;
  /*position: absolute;
  right: 0;
  bottom: 60px;*/
  position: relative;
  border-radius: 16px;
  box-shadow: rgb(0 0 0 / 10%) 0px 1px 17px 1px, rgb(0 0 0 / 16%) 0px 0px 4px;
  width: 280px;
  margin-bottom: 10px;
  background-color: rgb(var(--color-white));

  .support-menu_item {
    align-items: center;
    cursor: pointer;
    display: flex;
    min-height: 48px;
    padding: 4px 14px;
    color: var(--color-black);

    &:not(:last-child) {
      border-bottom: 1px solid rgba(0, 0, 0, .12);
    }

    &:hover {
      background-color: #ededed;
    }
  }
}

.support__button {
  align-items: center;
  background-color: rgb(var(--color-primary));
  border-radius: 9px;
  display: flex;
  filter: drop-shadow(rgba(51, 51, 51, .3) 0 4px 4px);
  height: 48px;
  justify-content: center;
  position: relative;
  width: 48px;
  z-index: 1;
  color: white;
  cursor: pointer;
}

.support__shadow {
  background: #333;
  height: 60px;
  left: 8px;
  opacity: .05;
  position: absolute;
  top: 28px;
  transform: rotate(45deg);
  width: 100px;
}

.support__icon {
  height: 18px;
  width: 18px;
  background-position: 50%;
  background-repeat: no-repeat;

}
@media (max-width: 480px) {
  .support-block{
    display: none;
  }
}

.dark{

  .support-menu{
    background-color: rgb(var(--color-darkmode-700));
    box-shadow: rgb(255 255 255 / 10%) 0px 1px 17px 1px, rgb(255 255 255 / 16%) 0px 0px 4px;

    .support-menu_item{
      &:hover {
        background-color: rgb(var(--color-darkmode-600));
      }
    }
  }
  .support__button{
    filter: drop-shadow(rgba(255, 255, 255, .3) 0 4px 4px);
    color: rgb(var(--color-darkmode-100));
  }
}

//endregion
</style>

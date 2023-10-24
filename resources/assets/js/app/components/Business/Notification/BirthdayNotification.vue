<template>
  <div v-if="show">
    <modal ref="modalWarning" size="content">
      <template #popup>
        <div class="birthday-modal">
          <button @click="$refs.modalWarning.hide()" type="button" class="close">
            <svg-x/>
          </button>
          <div class="birthday-icon">
            <svg-birthtday width="70" height="70"/>
          </div>
          <div class="birthday-text">
            <p>Поздравляем</p>
            <p class="birthday-text__yellow">С днём рождения!</p>
          </div>
          <div class="birthday-bonus">
            <svg-yo-coin  width="60" height="60"/>
            + 500
          </div>
        </div>
      </template>
    </modal>
  </div>
</template>

<script>
import Cookies from 'js-cookie';
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import SvgBirthtday from "@app/components/svg/SvgBirthtday.vue";
import SvgYoCoin from "@app/components/svg/YoCoin/SvgYoCoin.vue";
import SvgX from "@app/components/svg/SvgX.vue";

export default {
  name: "BirthdayNotification",
  components: {SvgX, SvgYoCoin, SvgBirthtday, Modal},
  data() {
    return {
      show: true
    }
  },
  methods: {
    hideNotification() {
      Cookies.set('hide-birthday-notification', true)
      this.show = false
    }
  },
  mounted() {
    if (!Cookies.get('hide-birthday-modal')) {
      this.$refs.modalWarning.show();
      Cookies.set('hide-birthday-modal', true)
    }
  }
};
</script>

<style lang="scss" scoped>
.birthday-modal {
  padding: 20px 40px;
  box-shadow: 0px 5px 20px rgba(51, 51, 51, 0.05);
  border-radius: 16px;
  display: flex;
  align-items: center;
  background:  radial-gradient(at bottom, rgba(255, 207, 17, 0.25) 30%, transparent);
  background-color: rgb(var(--color-white));
  position: relative;


  .birthday-icon {
    margin-right: 32px;
  }

  .birthday-text {
    font-size: 32px;
    line-height: 35px;
    font-weight: 700;
    &__yellow{
      font-size: 38px;
      line-height: 43px;
      color: rgb(var(--color-yellow-800));
    }
  }

  .birthday-bonus{
    display: flex;
    align-items: center;
    font-size: 38px;
    white-space: nowrap;
    border: 2px solid rgb(var(--color-yellow-800));
    border-radius: 100px;
    padding: 10px;
    color:  rgb(var(--color-yellow-800));
    margin-left: 30px;
    height: fit-content;
  }
  .close{
    position: absolute;
    right: 0;
    top: 0;
    border: 0;
    padding: 1rem;
    cursor: pointer;
    color: rgb(var(--color-gray-300));
  }
}

@media (max-width: 480px) {
  .birthday-modal {
    width: 100%;
    height: 100%;
    margin: 0;
    max-width: 100%;
    flex-direction: column;
    justify-content: center;
    align-items: center;
    border-radius: 0;

    .birthday-text {
      margin-top: 40px;
      text-align: center;


      &__yellow{
        margin-top: 15px;
      }
    }

    .birthday-bonus{
      margin-top: 40px;
    }
  }
}

.dark .birthday-modal {
  background:  radial-gradient(at bottom, rgba(255, 207, 17, 0.2), transparent);
  background-color: rgb(var(--color-darkmode-800));

  .birthday-text {
    &__yellow{

    }
  }

  .birthday-bonus{

  }
  .close{
    color: rgb(var(--color-darkmode-600));
  }
}
</style>

<template>
  <div class="new-agent">
    <div>
      Получите <b>100%</b> вознаграждения за сделки! Узнать подробности
      <a href="https://t.me/yofinru" class="text-inherit">
        <b>в телеграмме</b>
      </a>
      <button @click="goStock" class="btn btn-sm btn-white ml-4">
        Участвовать 🚀
      </button>
    </div>
  </div>
</template>

<script>
import AlertModal from "@app/components/_ui/Modals/AlertModal";
import AuthUserService from "@/js/api/Base/AuthUserService";

export default {
  name: "StockNotification",
  methods: {
    goStock() {

      AuthUserService.agreeStock()
        .then(() => {
          this.$store.commit('user/setAgreeStock', true);
          AlertModal.show({
            title: 'WOW',
            message: `Выдай тендерную гарантию и забери КВ!`,
          });
        });
    }
  }
};
</script>

<style lang="scss" scoped>
.new-agent {
  padding: 10px 20px;
  background-color: rgb(var(--color-primary));
  color: rgb(var(--text-primary));
}

@media (max-width: 480px) {
  .new-agent {
    padding: 5px 10px;
    font-size: 0.8rem;
  }
}
</style>

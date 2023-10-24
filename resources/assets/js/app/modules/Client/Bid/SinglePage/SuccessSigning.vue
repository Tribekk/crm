<template>
  <div class="page-container">
    <div class="info">
      <div
        class="bank-logo"
      >
        <svg-full-bank-slug
          v-for="bankSlug in bankSlugs"
          :key="bankSlug"
          :bank-slug="bankSlug"
          height="45"
        />
      </div>
      <div class="principal-info mt-10">
        <div class="principal-name">
          Клиент {{ principalName }}
        </div>
      </div>
      <div class="result-info mt-10">
        <svg-check-circle color="green"/>
        <span class="result-text">
          Спасибо, все документы подписаны и направлены
        </span>
      </div>
      <div class="actions mt-10 text-center">
        <button
          @click="redirectToLogin"
          class="btn btn-primary"
        >
          ВЫЙТИ
        </button>
      </div>
    </div>
  </div>
</template>

<script>
import SvgFullBankSlug from "@app/components/svg/banks/BankFullLogo.vue";
import SvgCheckCircle from "@app/components/svg/SvgCheckCircle.vue";

export default {
  name: "SuccessSigning",
  components: {SvgCheckCircle, SvgFullBankSlug},
  computed: {
    bankSlugs() {
      return this.$route.params.bankSlugs || [];
    },
    principalName() {
      return this.$route.params.principalName || '';
    },
    hasData() {
      return this.bankSlugs.length !== 0 && this.principalName !== '';
    },
  },
  created() {
    if (!this.hasData) {
      this.redirectToLogin();
    }
  },
  methods: {
    redirectToLogin() {
      this.$router.push({name: 'login-page'});
    }
  }
}
</script>
<style scoped lang="scss">
.page-container {
  display: flex;
  justify-content: center;
  height: 100%;

  .info {
    margin-top: 25vh;

    .bank-logo {
      text-align: center;

      img + img {
        margin-left: 1em;
      }
    }

    .principal-info {
      .principal-name {
        font-size: x-large;
        text-align: center;
        font-weight: bold;
      }
    }

    .result-info {
      text-align: center;

      .result-text {
        font-size: x-large;
      }
    }
  }

}
</style>

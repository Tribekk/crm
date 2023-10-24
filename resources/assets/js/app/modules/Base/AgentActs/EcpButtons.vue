<template>
  <div class="nowrap">
    <button
      v-if="showSignButton"
      @click="sign(act)"
      class="btn btn-primary btn-sm"
    >
      Подписать
    </button>
    <button
      v-if="agentSigned"
      @click="showCertificate(act, 'agent')"
      class="btn  btn-primary _sm">
      {{ clientEcpButtonTitle }}
    </button>
    <button
      v-if="bankSigned"
      @click="showCertificate(act, 'bank')"
      class="btn  btn-primary _sm">
      ЭЦП Банка
    </button>
  </div>
</template>

<script>
import { mapGetters } from 'vuex';

export default {
  name: "EcpButtons",
  props: {
    act: {
      required: true,
      type: Object,
    }
  },
  computed: {
    ...mapGetters('user', ['isAdmin', 'isAgent', 'hasPermission']),

    canSignAct() {
      return this.hasPermission('agent-acts.sign');
    },

    clientEcpButtonTitle() {
      if (this.isAdmin) {
        return 'ЭЦП Агента';
      }
      return 'ЭЦП';
    },

    agentSigned() {
      // TODO: сделать константы
      return (this.act.sig_flag & 1) !== 0;
    },
    bankSigned() {
      // TODO: сделать константы
      return (this.act.sig_flag & 2) !== 0;
    },
    showSignButton() {
      if (this.isAdmin && !this.bankSigned) {
        return this.canSignAct;
      }
      if (this.isAgent && !this.agentSigned) {
        return true;
      }
      return false;
    },
  },
  methods: {
    sign() {
      this.$emit('sign', this.act);
    },
    showCertificate(act, type) {
      console.log(act, type);
      this.$emit('showCertificate', {act, type})
    },
  }
}
</script>
<style scoped lang="scss">
.btn:nth-child(n + 2) {
  margin-left: 5px;
}
</style>

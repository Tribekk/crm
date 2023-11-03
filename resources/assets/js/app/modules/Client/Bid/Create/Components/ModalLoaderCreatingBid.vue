<template>
  <modal
    ref="modalLoaderCreatingBid"
    :clickOutside="false"
    :header="false"
  >
    <template v-slot:body>
      <div class="loader-creating-block">
        <div class="loader-creating">
          <loader :background="false" :backgroundTheme="'_background_white'"/>
        </div>
        <div class="creating-title">Обрабатываем вашу заявку...</div>
      </div>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Loader from "@app/components/_ui/Loaders/Loader/Loader.vue";

export default {
  name: "ModalLoaderCreatingBid",
  props: {},
  components: { Modal,Loader },
  methods: {
    show() {
      this.$refs.modalLoaderCreatingBid.show();
    },
    hide() {
      this.$refs.modalLoaderCreatingBid.hide();
    },
  },
}
</script>

<style lang="scss" scoped>

.loader-creating-block{
  display: flex;
  flex-direction: column;
  justify-content: center;
  margin-bottom: 20px;

  .loader-creating{
    position: relative;
    height: 100px;
  }
  .creating-title{
    font-size: 20px;
    text-align: center;
  }
}
</style>

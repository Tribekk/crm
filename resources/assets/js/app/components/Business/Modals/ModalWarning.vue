<template>
  <modal ref="modalWarning">
    <template v-slot:title>
      Важная информация
    </template>
    <template v-slot:body>
      <div class="modal-warning">
        <p>
          <b>Уважаемые Партнёры</b>, информируем Вас о временном изменении в процессе выдачи гарантий <b>ОТП-Банка</b>:
        </p>
        <ul>
          <li>по всем заявкам на гарантии, которые уже заведены или будут поданы Вами в ближайшее время, принятие
            положительного решения Банком для дальнейшего выпуска будет возможно не ранее <b>04.04.2022</b>.
          </li>
          <li>Все гарантии, одобренные до <b>25.02.2022</b> включительно, выпускаются в штатном режиме.</li>
        </ul>

        <p>Учтите, пожалуйста, указанное время ожидания в Вашей работе!</p>
      </div>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";

export default {
  name: "ModalWarning",
  components: {Modal},
  methods: {
    show() {
      this.$refs.modalWarning.show()
    },
  },
}
</script>

<style lang="scss" scoped>
.modal-warning {
  font-size: 18px
}
</style>

<template>
  <modal ref="modalChangeBank" position="right" size="sm">
    <template v-slot:title>
      Фильтр
    </template>
    <template v-slot:body>

      <h3 class="text-lg font-medium">Заявка</h3>

      <div class="form-group">
        <label>
          ИНН
        </label>

        <input
            v-model="filter.bidId"
            class="form-control mt-2"
            type="text"
            autocomplete="off"
            placeholder="Номер"
        >
      </div>
      <div class="form-group">
        <label>
          Номер группы
        </label>

        <input
            v-model="filter.multibidGroup"
            class="form-control mt-2"
            pattern="\d*"
            type="number"
            autocomplete="off"
            placeholder="Номер группы"
        >
      </div>

    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";


export default {
  name: "ModalManagerBidFilter",
  components: {Modal},
  props: {
    filter: {
      required: true,
      type: Object
    },
  },
  data() {
    return {}
  },
  mounted() {
    //this.show()
  },
  methods: {
    show() {
      this.$refs.modalChangeBank.show()
    },


  },
  watch: {}
}
</script>

<style lang="scss" scoped>

</style>

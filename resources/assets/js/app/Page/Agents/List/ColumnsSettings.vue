<template>
  <modal ref="settingColumns" :historyMode="false">
    <template v-slot:title>
      Настройка списка агентов
    </template>
    <template v-slot:body>
      <div class="row">
        <div class="col-12 ">
          <b>
            Отображать в списке поля:
          </b>
        </div>
      </div>
      <div
        v-for="(column, i) in value"
        :key="i"
        class="row items-center"
      >
        <div class="col-1 dcenter">
          <input
            v-model="column.show"
            @change="$emit('change')"
            :id="`column-${i}`"
            type="checkbox"
          />
        </div>
        <div class="col-11">
          <label :for="`column-${i}`">
            {{ column.title }}
          </label>
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button
        @click="hide"
        type="button"
        class="btn btn-default btn-sm"
        data-dismiss="modal"
      >
        Закрыть
      </button>
    </template>
  </modal>
</template>

<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";

export default {
  name: 'ColumnsSettings',
  components: { Modal },
  props: {
    value: {
      type: Object,
      required: true,
    }
  },
  data() {
    return {
    };
  },
  methods: {
    show() {
      this.$refs.settingColumns.show()
    },
    hide() {
      this.$refs.settingColumns.hide()
    },
    keyPress(event) {
      if (event.keyCode === 27) {
        this.close();
      }
    },
  },
  mounted() {
    console.log(this.value)
  }
};
</script>

<style lang="scss" scoped>
.dcenter{
  align-items: center;
  display: flex;
}
</style>

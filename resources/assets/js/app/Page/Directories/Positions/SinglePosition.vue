<template>
  <modal ref="singlePosition">
    <template v-slot:title>
      {{ position.id ? `Редактирование должности "${position.title}"` : 'Создание новой должности' }}
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div class="col-12 mt-4">
          <yo-input v-model="position.title" label="Наименование должности"/>
        </div>
        <div class="col-12 mt-4">
          <yo-checkbox v-model="position.is_manager" label="Руководитель"/>
          <yo-checkbox v-model="position.is_analyst" label="Аналитик"/>
          <yo-checkbox v-model="position.is_curator" label="Куратор"/>
          <yo-checkbox v-model="position.is_analyst_bo" label="Аналитик BO"/>
          <yo-checkbox v-model="position.is_curator_bo" label="Куратор BO"/>
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button class="btn _sm _primary" @click="hide">Отменить</button>
      <button :disabled="!position.title" class="btn _sm btn-primary ml-2" @click="save">
        {{ position.id ? 'Сохранить' : 'Создать' }}
      </button>
    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiPositionService from "@/js/api/Directories/PositionService";
import YoCheckbox from "@/js/api/components/YoCheckbox.vue";

export default {
  name: "SinglePosition",
  props: {
    position: {
      type: Object,
      required: true
    }
  },
  components: { Modal, YoCheckbox },
  methods: {
    show() {
      this.$refs.singlePosition.show();
    },
    hide() {
      this.$refs.singlePosition.hide();
    },
    save() {
      const data = {
        title: this.position.title,
        is_manager: this.position.is_manager,
        is_analyst: this.position.is_analyst,
        is_curator: this.position.is_curator,
        is_analyst_bo: this.position.is_analyst_bo,
        is_curator_bo: this.position.is_curator_bo,
      };

      const action = this.position.id
        ? ApiPositionService.updatePosition(this.position.id, data)
        : ApiPositionService.createPosition(data);

      action.then(() => this.$emit('update')).finally(() => this.hide());
    }
  }
}
</script>

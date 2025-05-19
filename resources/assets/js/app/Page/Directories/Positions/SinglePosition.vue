<template>
  <modal ref="singlePosition">
    <template v-slot:title>
      {{ position.id ? `Редактирование должности "${position.title}"` : 'Создание новой должности' }}
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div class="col-12 mt-4">
          <yo-input v-model="position.title" label="Наименование должности" />
        </div>
        <div class="col-12 mt-4">
          <yo-input v-model="localPosition.title" label="Наименование должности" />
          <yo-checkbox v-model="localPosition.is_manager" label="Руководитель" />
          <yo-checkbox v-model="localPosition.is_analyst" label="Аналитик" />
          <yo-checkbox v-model="localPosition.is_curator" label="Куратор" />
          <yo-checkbox v-model="localPosition.is_analyst_bo" label="Аналитик BO" />
          <yo-checkbox v-model="localPosition.is_curator_bo" label="Куратор BO" />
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
  data() {
    return {
      localPosition: {
        title: '',
        is_manager: false,
        is_analyst: false,
        is_curator: false,
        is_analyst_bo: false,
        is_curator_bo: false,
      }
    }
  },
  watch: {
    position: {
      immediate: true,
      handler(position) {
        if (!position) return;

        this.localPosition = {
          title: position.title,
          is_manager: position.isManager ?? false,
          is_analyst: position.isAnalyst ?? false,
          is_curator: position.isCurator ?? false,
          is_analyst_bo: position.isAnalystBo ?? false,
          is_curator_bo: position.isCuratorBo ?? false,
        };
      }
    }
  },
  methods: {
    show() {
      this.$refs.singlePosition.show();
    },
    hide() {
      this.$refs.singlePosition.hide();
    },
    save() {
      const data = { ...this.localPosition };

      const action = this.position.id
        ? ApiPositionService.updatePosition(this.position.id, data)
        : ApiPositionService.createPosition(data);

      action.then(() => this.$emit('update')).finally(() => this.hide());
    }
  }
}
</script>

<template>
  <div>
    <div class="nowrap">
      <template v-if="bid.subAgentFio">
        {{ bid.subAgentFio }}
      </template>
      <template v-else>
        Не задан
      </template>
      <svg-pencil
        v-if="!isEditField"
        @click.native.prevent="editField()"
        class="svg-pencil"
      />
    </div>

    <v-dropdown
      ref="editField"
      :shown="shown"
      @auto-hide="openDefault"
    >
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content">
            <yo-select
              v-model="bid.subAgentId"
              @change="setValue"
              :list="employees"
              option-key="fio"
              selectClass="w-min"
              value-key="id"
            />
            <div class="mt-2">
              <button
                @click.prevent="applyUpdateField()"
                class="btn btn-primary btn-sm"
              >
                Применить
              </button>
              <button
                v-if="isEditField"
                @click.prevent="closeEditField()"
                class="btn btn-outline-danger btn-sm ml-2"
              >
                Отменить
              </button>
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>

<script>
import SvgPencil from "@app/components/svg/SvgPencil.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";

export default {
  name: 'EmployeeList',
  components: {
    YoSelect,
    SvgPencil
  },
  props: {
    bid: {
      type: Object,
      required: true
    },
    employees: {
      type: Array,
      required: true
    }
  },
  data() {
    return {
      isEditField: false,
      value: null,
      shown: false
    };
  },

  created() {
    this.value = this.bid.subAgentId
  },
  methods: {
    /**
     * редактирование поля
     */
    editField() {
      this.shown = true
      this.isEditField = true;
      this.$refs.editField.hide();
    },

    /**
     * закрыть редактирование поля
     */
    closeEditField() {
      this.openDefault()
      this.$refs.editField.hide();
    },

    /**
     * обновить поле
     */
    applyUpdateField() {
      this.openDefault()
      this.$emit('applyUpdateField', {
        value: this.value
      });
    },

    /**
     * открыть для показа дефолтное состояние
     */
    openDefault() {
      this.shown = false
      this.isEditField = false;
    },
    /**
     * Устанавливает время
     *
     * @param value
     */
    setValue(value) {
      this.value = value
    }
  },
};
</script>

<style lang="scss" scoped>
.flex {
  display: flex;
}

.svg-pencil {
  flex: none;
  width: 16px;
}
</style>

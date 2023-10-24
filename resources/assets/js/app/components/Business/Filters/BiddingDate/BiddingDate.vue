<template>
  <div>
    <slot v-if="!isEditField" name="fieldTitle"></slot>
    <svg-pencil
      v-if="!isEditField"
      @click.native.prevent="editField()"
      class="svg-pencil"
    />

    <v-dropdown
      ref="editField"
      :shown="shown"
      @auto-hide="openDefault"
    >
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content">
            <yo-date-picker
              @change="setValue"
              v-if="isEditField"
              :minDate="minDate"
              :value="bid.biddingDate"
              :customClass="'_md_small'"
              format="DD.MM.YYYY"
              name="biddingDateEnd"
            />
            <div class="mt-2">
              <button
                v-if="isEditField"
                @click.prevent="applyUpdateField()"
                class="btn btn-primary btn-sm"
              >
                Применить
              </button>
              <button
                v-if="isEditField"
                @click.prevent="closeEditField()"
                class="btn btn-outline-danger btn-sm"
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
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: 'BiddingDate',
  components: {
    YoDatePicker,
    SvgPencil
  },
  props: {
    bid: {
      type: Object,
      required: true
    },
    minDate: {
      type: [String, Object],
      default: null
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
    this.value = this.bid.biddingDate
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

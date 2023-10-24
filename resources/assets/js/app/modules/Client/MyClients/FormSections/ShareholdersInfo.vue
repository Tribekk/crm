<template>
  <accordion
    :state="state"
    title="Учредители организации"
    description="Данные об учредителях согласно учредительным документам"
  >
    <div
      v-for="(item, index) in fields"
      :key="index"
      class="mb-3"
    >
      <div class="row mb-3">
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="item.full_name"
              :has-errors="validation.hasErrors"
              label="ФИО / Наименование"
              placeholder="Введите ФИО или Наименование"
            />
          </yo-validation>
        </div>

        <div class="col-3">
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="item.innfl"
              :has-errors="validation.hasErrors"
              label="ИНН"
              placeholder="Введите ИНН"
            />
          </yo-validation>
        </div>

        <div class="col-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-share
              v-model="item.percentagePlain"
              :has-errors="validation.hasErrors"
              label="Доля участия, %"
              placeholder="Введите долю"
            />
          </yo-validation>
        </div>

        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-yes-no-select
              v-model="item.is_resident"
              :has-errors="validation.hasErrors"
              label="Резидент РФ"
            />
          </yo-validation>
        </div>
      </div>

      <div class="row mb-3">
        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{}">
            <yo-input
              v-model="item.kpp"
              :has-errors="validation.hasErrors"
              label="КПП"
              placeholder="Введите КПП"
            />
          </yo-validation>
        </div>

        <div class="col-sm-3">
          <yo-validation v-slot="validation" :rules="{}">
            <yo-input
              v-model="item.ogrn"
              :has-errors="validation.hasErrors"
              label="ОГРН учредителя"
              placeholder="Введите ОГРН учредителя"
            />
          </yo-validation>
        </div>
      </div>

      <div
        v-if="fields.length > 1"
        class="row mb-3"
      >
        <div class="col-12">
          <yo-button
            @click="() => confirmRemove(index)"
            class="justify-content-end mt-1"
            class-list="_sm _danger"
            label="Удалить"
          />
        </div>
      </div>
    </div>

    <yo-button
      @click="add"
      class-list="_sm btn-primary"
      label="Добавить участника (акционера)"
    />
  </accordion>
</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import YoButton from "@app/components/_ui/YoButton.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoInput from "@app/components/_ui/YoInput.vue";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import {extend} from "vee-validate";
import {notEmptyShare, validInn} from "@app/util/validate/custom-rules";
import YoShare from "@app/components/_ui/Specific/YoShare.vue";
import YoYesNoSelect from "@app/components/_ui/Specific/YoYesNoSelect.vue";

extend("validInn", validInn);
extend("notEmptyShare", notEmptyShare);

export default {
  name: "ShareholdersInfo",

  components: {
    YoYesNoSelect,
    YoShare,
    YoInn,
    YoInput,
    YoValidation,
    YoButton,
    Accordion
  },

  props: {
    fields: {
      type: Array,
      required: true
    },
    state: {
      type: SectionsStateEnum
    }
  },

  created() {
    if (!this.fields.length) {
      this.add()
    }
  },

  methods: {
    add() {
      this.fields.push({});
    },
    remove(index) {
      this.fields.splice(index, 1);
    },
    confirmRemove(index) {
      return ConfirmModal.show({
        title: 'Удаление участника (акционера)',
        message: 'Вы уверены, что хотите удалить участника (акционера)?',
        confirmText: 'Да',
        confirmHandler: () => {
          this.remove(index);
          ConfirmModal.hide();
        }
      });
    },
  }
}
</script>

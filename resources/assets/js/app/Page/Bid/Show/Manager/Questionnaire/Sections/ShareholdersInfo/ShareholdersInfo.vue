<template>
  <accordion
    :state="sectionState"
    title="Учредители организации"
    description="Данные об учредителях согласно учредительным документам"
  >

    <div
      v-for="(shareholder, index) in this.bid.principal.shareholders"
      :key="shareholder.id"
      class="row fields-row">

      <field
        :index="index"
        :field="fields.shareholders.full_name"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.inn"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders['share.percentagePlain']"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.is_resident"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.kpp"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.ogrn"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.contact_phone"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <field
        :index="index"
        :field="fields.shareholders.contact_email"
        :uid="shareholder.id"
        class="col-md-3"
      />

      <div class="row fields-row">
        <field
          :index="index"
          :field="fields.shareholders.birth_date"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.birth_place"
          :uid="shareholder.id"
          class="col-md-6"
        />

        <field
          :index="index"
          :field="fields.shareholders.citizenship"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.document_series"
          :document-type="bid.principal.director?.document_type"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.document_number"
          :document-type="bid.principal.director?.document_type"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.document_issued"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.document_code"
          :uid="shareholder.id"
          class="col-md-3"
        />

        <field
          :index="index"
          :field="fields.shareholders.document_date"
          :uid="shareholder.id"
          class="col-md-3"
        />
      </div>

      <div class="row fields-row">
        <field
          :index="index"
          :field="fields.shareholders.address"
          :uid="shareholder.id"
          class="col-md-12"
        />

        <field
          :index="index"
          :field="fields.shareholders.is_real_address_equals_address"
          :uid="shareholder.id"
        />

        <field
          :index="index"
          :field="fields.shareholders.real_address"
          :uid="shareholder.id"
          class="col-md-12"
        />
      </div>

      <div class="col-12">
        <yo-button
          v-if="showRemoveButton(index)"
          @click="() => confirmRemove(index)"
          :disabled="!isEditable"
          class="justify-content-end mt-1"
          class-list="_sm _danger"
          label="Удалить"
        />
      </div>

    </div>

    <div v-if="hasSectionScopeErrors">
      <div v-for="error in sectionScopeErrors" :key="error">
        <span v-html="error" class="error_text __size-1-2"></span>
      </div>
    </div>

    <div
      v-if="showAddShareholderButton"
      class="row fields-row mt-3"
    >
      <div class="col-12">
        <yo-field :fluid="false">
          <yo-button
            v-tooltip="shareholdersAddTooltip"
            @click="add"
            :disabled="addShareholderButtonDisabled"
            class-list="_sm btn-primary"
            label="Добавить участника(акционера)"
          />
        </yo-field>
      </div>
    </div>

  </accordion>
</template>

<script>
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import YoField from "@app/components/_ui/YoField.vue";
import {mapActions, mapGetters} from "vuex";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import FillingCheckService from '@app/service/Bid/FillingCheckService';

export default {
  name: "ShareholdersInfo",
  components: {YoField, Accordion, YoButton, Field},
  mixins: [CommonMixin],
  computed: {

    ...mapGetters({
      bid: 'bid/bid',
      shareholdersShareSumTimesHundred: 'bid/shareholdersShareSumTimesHundred',
      // Включен тоггл: Скрыть заполненные данные
      filledFieldsHidden: 'bid/filledFieldsHidden',
      renderedQuestionnaireFields: 'bid/renderedQuestionnaireFields',
    }),

    showAddShareholderButton() {
      if (this.allShareholdersHidden) {
        return this.shareholdersShareSumTimesHundred < 100 * 100;
      }
      return true;
    },

    addShareholderButtonDisabled() {
      return this.shareholdersAddRestrictions.length > 0;
    },

    shareholdersAddRestrictions() {
      const errors = [];

      if (this.shareholdersShareSumTimesHundred >= 100 * 100) {
        errors.push('Сумма долей акционеров не должна превышать 100%');
      }

      return errors;
    },

    shareholdersAddTooltip() {
      return this.shareholdersAddRestrictions.join('<br>');
    },

    /**
     * @returns {boolean[]}
     */
    shareholdersDisplayState() {
      return this.bid.principal.shareholders
        .map((shareholder, index) => this.fillingCheckService.isPrincipalShareholderDisplayed(index))
    },

    allShareholdersHidden() {
      return this.shareholdersDisplayState.every(displayed => displayed === false);
    },

  },
  data() {
    return {
      'sectionName': 'shareholders',
      fillingCheckService: new FillingCheckService(this.$store._modules.root._children.bid.context),
    }
  },
  methods: {
    ...mapActions({
      revalidateQuestionnaire: 'bid/revalidateQuestionnaire',
    }),
    add() {
      const id = -Date.now();
      this.bid.principal.shareholders.push({id});
    },
    confirmRemove(index) {
      return ConfirmModal.show({
        title: 'Удаление акционера',
        message: 'Вы уверены, что хотите удалить акционера?',
        confirmText: 'Да',
        confirmHandler: () => {
          this.remove(index);
          ConfirmModal.hide();
        }
      });
    },
    remove(index) {
      this.bid.principal.shareholders.splice(index, 1);
      this.revalidateQuestionnaire(this.bid.selected_banks);
    },

    showRemoveButton(index) {
      if (this.filledFieldsHidden) {
        return this.shareholdersDisplayState[index] ?? false;
      }
      return true;
    },

  },

}
</script>

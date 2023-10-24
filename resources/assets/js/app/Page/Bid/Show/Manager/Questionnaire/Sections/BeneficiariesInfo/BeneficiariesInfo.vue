<template>
  <accordion
    :state="sectionState"
    title="Бенефициарные владельцы"
    description="Данные об учредителях участвующих в принятии решений в деятельности организации заявителя"
  >

    <div
      v-if="showNalogLink"
      class="row"
    >
      <div class="col-12 my-2">
        <a href="https://service.nalog.ru/inn.do" target="__blank">Узнать ИНН физ.лица</a>
      </div>
    </div>

    <div
      v-if="showAdditionalEntityInfo"
      class="row fields-row"
    >
      <h5>
        Отметьте, если Ваша организация является:
      </h5>
      <field
        :field="fields.beneficiaries.is_public_authority"
        class="col-12"
      >
        Органом государственной власти, иным государственным органом, органом местного самоуправления,
        учреждением, находящимся в их ведении, государственным внебюджетным фондом, государственной корпорацией
        или организацией, в которых Российская Федерация, субъекты Российской Федерации либо муниципальные
        образования имеют более 50 процентов акций (долей) в капитале
      </field>
      <field
        :field="fields.beneficiaries.is_international"
        class="col-12"
      >
        Международной организацией, иностранным государством или административно-территориальной единицей
        иностранных государств, обладающей самостоятельной правоспособностью
      </field>
      <field
        :field="fields.beneficiaries.is_emitter"
        class="col-12"
      >
        Эмитентом ценных бумаг, допущенным к организованным торгам, которые раскрывают информацию в соответствии с
        законодательством Российской Федерации о ценных бумагах
      </field>
      <field
        :field="fields.beneficiaries.is_foreign"
        class="col-12"
      >
        Иностранной организацией, ценные бумаги которой прошли процедуру листинга на иностранной бирже, входящей в
        перечень, утвержденный Банком России
      </field>
      <field
        :field="fields.beneficiaries.is_non_resident"
        class="col-12"
      >
        Юридическим лицом-нерезидентом, структура собственности и (или) организационная структура которого не
        предполагает наличия бенефициарного владельца, а также единоличного исполнительного органа
      </field>
      <field
        :field="fields.beneficiaries.is_foreign_structure"
        class="col-12"
      >
        Иностранной структурой без образования юридического лица, организационная форма которой не предполагает
        наличия бенефициарного владельца, а также единоличного исполнительного органа
      </field>
    </div>

    <div
      v-for="(beneficiary, index) in this.bid.principal.beneficiaries"
      :key="beneficiary.id">

      <div
        class="row fields-row">

        <field
          :field="fields.beneficiaries.last_name"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.first_name"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.middle_name"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.gender"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.marital_status"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.inn"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.share"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.snils"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.position"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.contact_phone"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />

        <field
          :field="fields.beneficiaries.contact_email"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.contact_phone_secondary"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />

        <field
          :field="fields.beneficiaries.is_public_person"
          :uid="beneficiary.id"
          :index="index"
          class="col-12 mt-4"
        >
          Является ли Бенефициарный владелец публичным должностным лицом или его близким родственником (супруг(а),
          мать, отец, полнородные или не полнородные брат, или сестра, сын, дочь, (усыновитель или усыновленный)
          или
          действует(е) от имени указанных лиц?
        </field>

        <field
          :field="fields.beneficiaries.is_guarantor"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />

        <field
          :field="fields.beneficiaries['executive.fio']"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-4"
        />
        <field
          :field="fields.beneficiaries['executive.position']"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-4"
        />
        <field
          :field="fields.beneficiaries['executive.relationship']"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-4"
        />
        <field
          :field="fields.beneficiaries.other_boards_of_directors"
          :uid="beneficiary.id"
          :index="index"
          class="col-12 col-md-4"
        />
      </div>

      <div class="row fields-row">
        <field
          :field="fields.beneficiaries['power_document.issue_date']"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-6"
        />
        <field
          :field="fields.beneficiaries['power_document.end_date']"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-6"
        />
      </div>

      <div class="row fields-row" >
        <h5
          v-if="showBeneficiaryDocumentInfoTitle(index)"
        >
          Реквизиты документа, удостоверяющего личность
        </h5>

        <field
          :field="fields.beneficiaries.birth_date"
          :uid="beneficiary.id"
          :index="index"
          :max-date="maxDateForBirthDateField"
          format="DD.MM.YYYY"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.birth_place"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-6"
        />
        <field
          :field="fields.beneficiaries.citizenship"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"/>
        <field
          :field="fields.beneficiaries.document_type"
          :uid="beneficiary.id"
          :index="index"
          :exclude="[passportType]"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.document_series"
          :uid="beneficiary.id"
          :index="index"
          :document-type="beneficiary.document_type"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.document_number"
          :uid="beneficiary.id"
          :index="index"
          :document-type="beneficiary.document_type"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.document_date"
          :uid="beneficiary.id"
          :index="index"
          format="DD.MM.YYYY"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.document_code"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-3"
        />
        <field
          :field="fields.beneficiaries.document_issued"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-6"
        />
        <field
          :field="fields.beneficiaries.basis_of_authority"
          :uid="beneficiary.id"
          :index="index"
          class="col-md-6"
        />
      </div>

      <div class="row fields-row">
        <field
          :field="fields.beneficiaries.address"
          :uid="beneficiary.id"
          :index="index"
          class="col-12"
        />
        <field
          :field="fields.beneficiaries.real_address"
          :uid="beneficiary.id"
          :index="index"
          class="col-12"
        />
        <field
          :field="fields.beneficiaries.is_real_address_equals_address"
          :uid="beneficiary.id"
          :index="index"
          class="col-12"
        />
      </div>

      <div class="col-12">
        <yo-button
          v-if="showBeneficiaryRemoveButton(index)"
          @click="() => confirmRemove(index)"
          :disabled="!isEditable"
          class="justify-content-end mt-1"
          class-list="_sm _danger"
          label="Удалить"
        />
      </div>

    </div>

    <div
      v-if="showAddBeneficiaryButton"
      class="row fields-row mt-2"
    >
      <div class="col-12">
        <yo-field :fluid="false">
          <div
            v-tooltip="addButtonDisabled ? addButtonTooltip : null"
          >
            <yo-button
              @click="add"
              :disabled="addButtonDisabled"
              class-list="_sm btn-primary"
              label="Добавить бенефициара"
            />
          </div>
        </yo-field>
      </div>
    </div>
  </accordion>
</template>

<script>
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import YoButton from "@app/components/_ui/YoButton.vue";
import {DocumentTypeEnum} from "@/js/api/Enums/EnumList";
import _ from "lodash";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {mapActions, mapGetters} from "vuex";
import YoField from "@app/components/_ui/YoField.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import AnketaService from "@app/service/Bid/AnketaService";
import FillingCheckService from '@app/service/Bid/FillingCheckService';
import BirthDateMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/birth-date';
import {isIp} from "@app/util/helper";

export default {
  name: "BeneficiariesInfo",
  mixins: [CommonMixin, BirthDateMixin],
  components: {YoField, Accordion, YoButton, Field},
  computed: {

    ...mapGetters({
      bid: 'bid/bid',
      beneficiariesShareSum: 'bid/beneficiariesShareSum',
      // Включен тоггл: Скрыть заполненные данные
      filledFieldsHidden: 'bid/filledFieldsHidden',
    }),

    passportType() {
      return DocumentTypeEnum.PASSPORT.getId();
    },
    showAdditionalEntityInfo() {
      const filter = field => field.getMisc()?.subSection === 'additionalEntityInfo';

      return _.filter(this.fields.entity, filter)
        .some(field => field.isIncluded());
    },

    showAddBeneficiaryButton() {
      if (this.allBeneficiariesAreHidden) {
        return this.beneficiariesShareSum < 100;
      }
      return true;
    },

    addButtonDisabled() {
      if (!this.isEditable) {
        return true;
      }
      return this.addBeneficiaryRestrictions.length > 0;
    },
    addBeneficiaryRestrictions() {
      const errors = [];
      if (isIp(this.bid.principal.inn) && this.bid.principal.beneficiaries.length >= 1) {
        errors.push('Для ИП возможно добавить только 1 бенефициара');
        return errors;
      }
      if (this.beneficiariesShareSum >= 100) {
        errors.push('Сумма долей бенефициаров не должна превышать 100%');
      }
      return errors;
    },
    addButtonTooltip() {
      return this.addBeneficiaryRestrictions.join('<br>');
    },

    showNalogLink() {
      if (this.filledFieldsHidden) {
        return !this.allBeneficiariesAreHidden;
      }
      return true;
    },

    allBeneficiariesAreHidden() {
      return this.beneficiariesDisplayState .every(displayed => displayed === false);
    },

    /**
     * @returns {boolean[]}
     */
    beneficiariesDisplayState() {
      return this.bid.principal.beneficiaries
        .map((beneficiary, index) => this.fillingCheckService.isPrincipalBeneficiaryDisplayed(index));
    },

    /**
     * @returns {boolean[]}
     */
    beneficiariesDocumentInfoDisplayState() {
      return this.bid.principal.beneficiaries
        .map((beneficiary, index) => this.fillingCheckService.isPrincipalBeneficiaryDocumenInfoDisplayed(index));
    },

  },
  data() {
    return {
      sectionName: 'beneficiaries',
      fillingCheckService: new FillingCheckService(this.$store._modules.root._children.bid.context),
    }
  },
  created() {
    this.initiateBeneficiary();
  },
  methods: {
    ...mapActions({
      revalidateQuestionnaire: 'bid/revalidateQuestionnaire',
    }),
    add() {
      const id = -Date.now();
      this.bid.principal.beneficiaries.push({id});
    },
    confirmRemove(index) {
      return ConfirmModal.show({
        title: 'Удаление бенефициарного владельца',
        message: 'Вы уверены, что хотите удалить бенефициарного владельца?',
        confirmText: 'Да',
        confirmHandler: () => {
          this.remove(index);
          ConfirmModal.hide();
        }
      });
    },
    remove(index) {
      this.bid.principal.beneficiaries.splice(index, 1);
      this.revalidateQuestionnaire(this.bid.selected_banks);
    },
    initiateBeneficiary() {
      AnketaService.addBeneficiaryIfNone(this.bid);
      if (isIp(this.bid.principal.inn)) {
        this.bid.principal.beneficiaries[0].share = 100;
        this.fields.beneficiaries.share.disabled = true;
      }
    },

    showBeneficiaryRemoveButton(index) {
      if (this.filledFieldsHidden) {
        return this.beneficiariesDisplayState[index];
      }
      return true;
    },

    showBeneficiaryDocumentInfoTitle(index) {
      if (this.filledFieldsHidden) {
        return this.beneficiariesDocumentInfoDisplayState[index];
      }
      return true;
    }

  }
}
</script>

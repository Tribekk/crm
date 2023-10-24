<template>
  <accordion
    :state="sectionState"
    title="Исполнительный орган"
    description="Информация об исполнительном органе организации заявителя"
  >

    <div
      v-if="showNalogLink"
      class="row"
    >
      <div class="col-12 my-2">
        <a href="https://service.nalog.ru/inn.do" target="__blank">Узнать ИНН физ.лица</a>
      </div>
    </div>

    <div class="row fields-row">

      <field :field="fields.director.last_name" key="director.last_name" class="col-md-3"/>
      <field :field="fields.director.first_name" key="director.first_name" class="col-md-3"/>
      <field :field="fields.director.middle_name" key="director.middle_name" class="col-md-3"/>
      <field :field="fields.director.gender" key="director.gender" class="col-md-3"/>
      <field :field="fields.director.marital_status" key="director.marital_status" class="col-md-3"/>
      <field :field="fields.director.position" key="director.position" class="col-md-3"/>
      <field :field="fields.director.share" key="director.share" class="col-md-3"/>
      <field :field="fields.director.inn" key="director.inn" class="col-md-3"/>
      <field :field="fields.director.snils" key="director.snils" class="col-md-3"/>
      <field :field="fields.director.contact_phone_secondary" key="director.contact_phone_secondary" class="col-md-3"/>
      <field :field="fields.director.contact_phone" key="director.contact_phone" class="col-md-3"/>
      <field :field="fields.director.contact_email" key="director.contact_email" class="col-md-3"/>

      <div class="row fields-row">
        <field :field="fields.director['power_document.name']" key="director.power_document.name" class="col-md-4"/>
        <field :field="fields.director['power_document.issue_date']" key="director.power_document.issue_date" class="col-md-4"/>
        <field :field="fields.director['power_document.end_date']" key="director.power_document.end_date" class="col-md-4"/>
      </div>

      <field :field="fields.director.other_boards_of_directors" key="director.other_boards_of_directors" class="col-12 mt-4">
        Участие в Совете директоров в других организациях
      </field>

      <field :field="fields.director.is_public_person" key="director.is_public_person" class="col-12 mt-4">
        Является ли иностранным публичным должностным лицом, должностным лицом публичных международных
        организаций, а также лицом, замещающим (занимающим) государственные должности РФ, должности членов
        Совета
        директоров ЦБ РФ, должности федеральной государственной службы, назначение на которые и освобождение от
        которых осуществляются Президентом РФ или Правительством РФ, должности в ЦБ РФ, государственных
        корпорациях и иных организациях, созданных РФ на основании федеральных законов, включенные в перечни
        должностей, определяемые Президентом РФ.
      </field>

      <field :field="fields.director.is_relative_to_public_person" key="director.is_relative_to_public_person" class="col-12">
        Является ли родственником по отношению к иностранным публичным должностным лицам, должностным лицам
        публичных международных организаций, а также лицам, замещающим (занимающим) государственные должности РФ,
        должности членов Совета директоров ЦБ РФ, должности федеральной государственной службы, назначение на
        которые и освобождение от которых осуществляются Президентом РФ или Правительством РФ, должности в ЦБ РФ,
        государственных корпорациях и иных организациях, созданных РФ на основании федеральных законов, включенные
        в перечни должностей, определяемые Президентом РФ.
      </field>

    </div>

    <div class="row fields-row" >
      <h5
        v-if="showDirectorDocumentInfoTitle"
      >
        Реквизиты документа, удостоверяющего личность
      </h5>

      <field :field="fields.director.birth_date" key="director.director.birth_date" format="DD.MM.YYYY" :max-date="maxDateForBirthDateField" class="col-md-3"/>
      <field :field="fields.director.birth_place" key="director.director.birth_place" class="col-md-6"/>
      <field :field="fields.director.citizenship" key="director.director.citizenship" class="col-md-3"/>
      <field :field="fields.director.document_type" key="director.director.document_type" :exclude="[passportType]" class="col-md-3"/>
      <field :field="fields.director.document_series" key="director.director.document_series" :document-type="bid.principal.director?.document_type" class="col-md-3"/>
      <field :field="fields.director.document_number" key="director.director.document_number" :document-type="bid.principal.director?.document_type" class="col-md-3"/>
      <field :field="fields.director.document_date" key="director.director.document_date" format="DD.MM.YYYY" class="col-md-3"/>
      <field :field="fields.director.document_code" key="director.director.document_code" class="col-md-3"/>
      <field :field="fields.director.document_issued" key="director.director.document_issued" class="col-md-6"/>
      <field :field="fields.director.basis_of_authority" key="director.director.basis_of_authority" class="col-md-6"/>
      <field :field="fields.director.eio_protocol_number" key="director.director.eio_protocol_number" class="col-md-6"/>
      <field :field="fields.director.eio_protocol_date" key="director.director.eio_protocol_date" class="col-md-6"/>
    </div>

    <div class="row fields-row">
      <field :field="fields.director.address" key="director.address" class="col-12"/>
      <field :field="fields.director.real_address" key="director.director.real_address" class="col-12"/>
      <field :field="fields.director.is_real_address_equals_address" key="director.is_real_address_equals_address" class="col-12"/>
    </div>

    <div class="row fields-row">
      <field :field="fields.director.is_signer" key="director.is_signer" class="col-md-6"/>
    </div>

    <template v-if="showSignerSection">

      <div
        v-if="showProxySignerEqualsDirectorAlert"
        class="alert alert-danger my-5"
      >
        ИНН подписанта по доверенности не может совпадать с ИНН директора
      </div>
      <div
        v-if="showProxySignerNotAllowedAlert"
        class="alert alert-danger my-5"
      >
        Внимание: Банк не работает с подписантами по доверенности!
      </div>
      <h5
        v-if="showSignerTitle"
      >
        Подписант
      </h5>

      <div class="row fields-row">
        <field :field="fields.director.signer_last_name" key="signer.director.signer_last_name" class="col-md-3"/>
        <field :field="fields.director.signer_first_name" key="signer.director.signer_first_name" class="col-md-3"/>
        <field :field="fields.director.signer_middle_name" key="signer.director.signer_middle_name" class="col-md-3"/>
        <field :field="fields.director.signer_marital_status" key="director.signer_marital_status" class="col-md-3"/>
        <field :field="fields.director.signer_position" key="signer.director.signer_position" class="col-md-3"/>
        <field :field="fields.director.signer_share" key="signer.director.signer_share" class="col-md-3"/>
        <field :field="fields.director.signer_inn" key="signer.director.signer_inn" class="col-md-3"/>
        <field :field="fields.director.signer_snils" key="signer.director.signer_snils" class="col-md-3"/>
        <field :field="fields.director.signer_contact_phone_secondary" key="signer.director.signer_contact_phone_secondary" class="col-md-3"/>
        <field :field="fields.director.signer_contact_phone" key="signer.director.signer_contact_phone" class="col-md-3"/>
        <field :field="fields.director.signer_contact_email" key="signer.director.signer_contact_email" class="col-md-3"/>
        <field :field="fields.director.signer_basis_of_authority" key="signer.director.signer_basis_of_authority" class="col-md-6"/>
      </div>

      <div class="row fields-row">
        <field :field="fields.director['signer_power_document.number']" key="signer.power_document.number" class="col-md-3"/>
        <field :field="fields.director['signer_power_document.issue_date']" key="signer.power_document.issue_date" class="col-md-3"/>
        <field :field="fields.director['signer_power_document.end_date']" key="signer.power_document.end_date" class="col-md-3"/>
      </div>

      <div
        v-if="showSignerDocumentInfo"
        class="row fields-row"
      >
        <h5>
          Реквизиты документа, удостоверяющего личность подписанта
        </h5>

        <field :field="fields.director.signer_birth_date" key="signer.director.signer_birth_date" format="DD.MM.YYYY" :max-date="maxDateForBirthDateField" class="col-md-3"/>
        <field :field="fields.director.signer_birth_place" key="signer.director.signer_birth_place" class="col-md-6"/>
        <field :field="fields.director.signer_citizenship" key="signer.director.signer_citizenship" class="col-md-3"/>
        <field :field="fields.director.signer_document_type" key="signer.director.signer_document_type" :exclude="[passportType]" class="col-md-3"/>
        <field :field="fields.director.signer_document_series" key="signer.director.signer_document_series" :document-type="bid.principal.signer?.document_type"
               class="col-md-3"/>
        <field :field="fields.director.signer_document_number" key="signer.director.signer_document_number" :document-type="bid.principal.signer?.document_type"
               class="col-md-3"/>
        <field :field="fields.director.signer_document_date" key="signer.director.signer_document_date" format="DD.MM.YYYY" class="col-md-3"/>
        <field :field="fields.director.signer_document_code" key="signer.director.signer_document_code" class="col-md-3"/>
        <field :field="fields.director.signer_document_issued" key="signer.director.signer_document_issued" class="col-md-6"/>
      </div>

      <div class="row fields-row">
        <field :field="fields.director.signer_address" key="signer.director.signer_address" class="col-12"/>
        <field :field="fields.director.signer_real_address" key="signer.director.signer_real_address" class="col-12"/>
        <field :field="fields.director.signer_is_real_address_equals_address" key="signer.director.signer_is_real_address_equals_address" class="col-12"/>
      </div>

    </template>

  </accordion>
</template>

<script>
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import { DocumentTypeEnum } from "@/js/api/Enums/EnumList";
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import { mapGetters } from 'vuex';
import FillingCheckService from '@app/service/Bid/FillingCheckService';
import BirthDateMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/birth-date';

export default {
  name: "DirectorInfo",
  components: {Accordion, Field},
  mixins: [CommonMixin, BirthDateMixin],
  computed: {

    ...mapGetters({
      // Включен тоггл: Скрыть заполненные данные
      filledFieldsHidden: 'bid/filledFieldsHidden',
      integrationSettings: 'bid/integrationSettings',
    }),

    passportType() {
      return DocumentTypeEnum.PASSPORT.getId();
    },

    showSignerSection() {
      if (this.filledFieldsHidden && this.signerFieldsFilled) {
        return false;
      }

      return Object.values(this.fields.director)
        .filter(field => field.misc?.subSection === 'signer')
        .some(field => !field.isHidden());
    },

    showNalogLink() {
      if (this.filledFieldsHidden) {
        return this.directorFieldsDisplayed;
      }
      return true;
    },

    directorFieldsDisplayed() {
      return this.fillingCheckService.isPrincipalDirectorDisplayed();
    },

    showDirectorDocumentInfoTitle() {
      if (this.filledFieldsHidden) {
        return this.fillingCheckService.isPrincipalDirectorDocumentInfoDisplayed();
      }
      return true;
    },

    showSignerTitle() {
      return this.signerFieldsDisplayed;
    },

    signerFieldsDisplayed() {
      return this.fillingCheckService.isPrincipalSignerDisplayed();
    },

    showSignerDocumentInfo() {
      if (this.filledFieldsHidden) {
        return this.fillingCheckService.isPrincipalSignerDocumentInfoDisplayed();
      }
      return true;
    },

    /**
     * Отображать alert, с информацией о том что банк не работает с подписантами по доверенности
     */
     showProxySignerNotAllowedAlert() {
      return this.integrationSettings.proxy_signer_not_allowed === true;
    },

    /**
     * ИНН подписанта по доверенности не может совпадать с ИНН директора
     * @returns {boolean}
     */
    showProxySignerEqualsDirectorAlert() {
      if (!this.bid.principal.signer) {
        return false
      }
      if (!this.bid.principal.director?.is_signer) {
        return this.bid.principal.director.inn === this.bid.principal.signer.inn
      }
      return false
    }

  },
  data() {
    return {
      sectionName: 'director',
      fillingCheckService: new FillingCheckService(this.$store._modules.root._children.bid.context),
    }
  }
}
</script>

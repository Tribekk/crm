<template>
  <div>

    <validation-observer
      v-if="hasFields"
      tag="div"
    >

      <div class="mb-4">
        <input
          v-model="hideAllFilledField"
          @change="updateHideAllFilledField"
          type="checkbox"
          id="showFilledField"
        >
        <label for="showFilledField">
          Скрыть заполненные данные
        </label>
      </div>

      <bid-info/>

      <applicant-info v-if="principalService.isUl()"/>

      <shareholders-info v-if="showShareholdersSection"/>

      <director-info v-if="showDirectorSection"/>

      <basic-info v-if="principalService.isIp()"/>

      <beneficiaries-info v-if="showBeneficiariesSection"/>

      <licenses/>

    </validation-observer>

    <div v-else>
      <line-loader v-if="isFieldListLoading"/>
      <span v-else>Не удалось получить список полей анкеты от банка</span>
    </div>

    <save-button class="mt-3"/>

  </div>
</template>

<script>

import ApplicantInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/ApplicantInfo/ApplicantInfo.vue";
import BidInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/BidInfo/BidInfo.vue";
import ShareholdersInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/ShareholdersInfo/ShareholdersInfo.vue";
import DirectorInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/DirectorInfo/DirectorInfo.vue";
import BeneficiariesInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/BeneficiariesInfo/BeneficiariesInfo.vue";
import PrincipalService from "@app/service/Bid/PrincipalService";
import BasicInfo from "@app/modules/Client/Bid/New/Questionnaire/Sections/BasicInfo";
import {mapGetters} from "vuex";
import {ValidationObserver} from "vee-validate";
import _ from 'lodash';
import Licenses from "@app/modules/Client/Bid/New/Questionnaire/Sections/Licenses/Licenses.vue";
import ValidationService from "@app/service/Bid/Validation/ValidationService";
import { isMobile } from "mobile-device-detect";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SaveButton from "@app/modules/Client/Bid/New/_components/Controls.vue";

export default {
  name: "ClientQuestionnaire",
  components: {
    SaveButton,
    LineLoader,
    Licenses,
    BasicInfo,
    BeneficiariesInfo,
    DirectorInfo,
    ShareholdersInfo,
    BidInfo,
    ApplicantInfo,
    ValidationObserver,
  },
  data() {
    return {
      hideAllFilledField: false,
      principalService: new PrincipalService(this.$store.getters['bid/bid'].principal),
      validationService: new ValidationService(this.$store),
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isEditable: 'bid/isEditable',
      fieldList: 'bid/fieldList',
      isFieldListLoading: 'bid/isFieldListLoading',
      validationErrors: 'bid/validationErrors',
    }),
    fields() {
      return this.fieldList.fields;
    },
    hasFields() {
      return !_.isEmpty(this.fields);
    },
    hasErrors() {
      return !_.isEmpty(this.validationErrors);
    },
    isMobile() {
      return isMobile;
    },
    showShareholdersSection() {
      return this.principalService.isUl() && !_.isEmpty(this.fieldList.fieldListTrimmer.fields.bid.principal.shareholders);
    },
    showDirectorSection() {
      return this.principalService.isUl() && !_.isEmpty(this.fieldList.fieldListTrimmer.fields.bid.principal.director);
    },
    showBeneficiariesSection() {
      return !_.isEmpty(this.fieldList.fieldListTrimmer.fields.bid.principal.beneficiaries);
    }
  },
  mounted() {
    if (isMobile){
      this.hideAllFilledField = true;
      this.updateHideAllFilledField()
    }
  },
  methods: {
    updateHideAllFilledField() {
      setTimeout(() => {
        this.$store.commit('bid/hideFilledFields', this.hideAllFilledField);
      }, 200);
    },
  }

}
</script>
<style lang="scss" scoped>
.fields-row {
  //align-items: end;
  align-items: baseline;

  & + .fields-row {
    margin-top: 20px;
  }
}
</style>

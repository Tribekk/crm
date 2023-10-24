import { mapGetters } from "vuex";
import { BidStatusEnum, SectionsStateEnum } from "@/js/api/Enums/EnumList";
// import _ from "lodash";

/**
 * props: {
 *   sectionName: {
 *     required: true,
 *     type: String,
 *   }
 * }
 */
export default {
  computed: {

    ...mapGetters({
      bid: 'bid/bid',
      fieldList: 'bid/fieldList',
      validationErrors: 'bid/validationErrors',
      sectionsStates: 'bid/sectionsStates',
    }),

    isEditable() {
      // На доработке запрещаем редактировать поля в разделах, которые банк перевел в статус 'Принято'
      if (
        this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id
        &&
        this.sectionsStates[this.sectionName]?.state === SectionsStateEnum.ACCEPTED.id
      ) {
        return false;
      }
      return this.$store.getters['bid/isEditable'];
    },

    fields() {
      return this.fieldList.fields;
    },

    hasValidationErrors() {
      if (!this.sectionName) {
        return false;
      }
      if (!this.validationErrors[this.sectionName]) {
        return false;
      }
      return Object.values(this.validationErrors[this.sectionName]).length > 0;
    },

    // Ошибки относящиеся к разделу, а не к какому либо полю в частности
    sectionScopeErrors() {
      return this.validationErrors?.[this.sectionName]?.sectionScopeErrors ?? [];
    },

    hasSectionScopeErrors() {
      return this.sectionScopeErrors.length > 0;
    },

    sectionState() {
      if (!this.sectionName) {
        return SectionsStateEnum.DEFAULT.getId();
      }
      if (this.hasValidationErrors) {
        return SectionsStateEnum.FAIL.getId();
      }
      if (this.bid.status === BidStatusEnum.STATUS_DRAFT.getId()) {
        return SectionsStateEnum.ACCEPTED.getId();
      }
      const stateData = this.sectionsStates[this.sectionName];
      if (!stateData) {
        return SectionsStateEnum.DEFAULT.getId();
      }
      return SectionsStateEnum.from(stateData.state).getId();
    },

  },
  data() {
    return {
      /** Должно соответствовать наименованию секции в src/service/Bid/FieldList.js для того чтобы работала валидация полей */
      sectionName: null,
    }
  },

  methods: {

  }
}

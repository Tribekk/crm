<template>
  <yo-validation
      v-if="shouldRenderField"
      v-show="show"
      v-slot="validation" :rules="rules" :name="name"
      ref="validator"
  >
    <div class="form-group mt-3">
      <component
          v-model="model"
          v-on="$listeners"
          v-bind="attributes"
          @focus="onFocus"
          @blur="onBlur"
          :is="currentComponent"
          :disabled="disabled"
          :has-errors="validation.hasErrors"
          ref="fieldComponent"
      >
        <slot></slot>
      </component>
    </div>
    <!--    <div
          v-if="showMultiBankSubSection"
          class="text-sm text-yellow-600 mt-2"
        >
          <template v-if="showBankSlugs">
            Требуется только в {{ makeBankList() }}
          </template>
        </div>-->
  </yo-validation>
</template>

<script>
import _ from 'lodash';
import {mapGetters} from "vuex";
import Field from '@app/service/Bid/Field';
import YoValidation from "@app/components/_ui/YoValidation.vue";
import {BidStatusEnum, SectionsStateEnum} from "@/js/api/Enums/EnumList";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import { isQuestionnaireFieldEmpty } from '@app/util/helper';

export default {
  name: "Field",
  components: {YoValidation},
  props: {
    field: {
      required: true,
      type: Field,
    },

    /**
     * !!! Важен именно уникальный id элемента из списка. Индекс не подойдет
     * !!! Иначе возможны ошибки в определении нужного компонента из списка при получении ошибок валидации с бэка
     */
    uid: {
      required: false,
    },

    /**
     * Передается индекс элемента массива для списков
     * Для определения нужной модели для редактирования
     * !!! Обазятелен для списков
     */
    index: {
      required: false,
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      misc: 'bid/misc',
      validationErrors: 'bid/validationErrors',
      sectionsStates: 'bid/sectionsStates',
      // Включен тоггл: Скрыть заполненные данные
      filledFieldsHidden: 'bid/filledFieldsHidden',
    }),

    bankSlugs() {
      return this.field.getBankSlugs(this.index);
    },

    isEditable() {
      // На доработке запрещаем редактировать поля в разделах, которые банк перевел в статус 'Принято'
      if (
          this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id
          &&
          this.sectionsStates[this.field.section]?.state === SectionsStateEnum.ACCEPTED.id
      ) {
        return false;
      }
      return this.$store.getters['bid/isEditable'];
    },

    externalErrors() {
      return this.validationErrors[this.field.section]?.[this.name] || [];
    },

    hasExternalErrors() {
      return this.externalErrors.length > 0;
    },

    model: {
      get() {
        if (this.conditionalValue !== null) {
          return this.conditionalValue;
        }
        return this.$store.getters['bid/fieldByPath'](this.fieldPath);
      },
      set(value) {
        this.$store.commit('bid/fillValueByPath', {path: this.fieldPath, value});

        if (this.isMounted) {
          this.$store.commit('bid/resetBackendValidationErrorFor', {sectionName: this.field.section, fieldName: this.name})
        }

        this.revalidateQuestionnaire(this.currentBankSlugs);
      }
    },

    hasBoundModel() {
      return !!this.field.boundModel;
    },

    boundModel() {
      return this.$store.getters['bid/fieldByPath'](this.boundModelFieldPath);
    },

    /**
     * @see ValueConditions
     */
    conditionalValue() {
      return this.field.getConditionalValue(this.index);
    },

    /**
     * @returns {*|null}
     */
    defaultValue() {
      return this.field.getDefaultValue();
    },

    attributes() {
      const attributes = {
        ...{classes: this.field.classes},
        ...{label: this.field.getTitle() || null},
        ...{disabled: this.disabled},
        ...{placeholder: this.field.getPlaceholder()},
        ...{tooltip: this.field.getTooltip()},
        ...this.field.getAttributes(),
        ...this.$attrs
      };
      // Если компонент с датой, сразу задаем формат
      if (/YoDate/.test(this.field.component)) {
        attributes.format = 'DD.MM.YYYY';
      }
      return attributes;
    },

    rules() {
      if (this.field.section === 'balances') {
        return this.field.getRules(this.uid);
      }
      return this.field.getRules(this.index);
    },

    name() {
      if (this.hasUid) {
        return this.field.model.replace('*', this.uid);
      }
      return this.field.model;
    },

    fieldPath() {
      if (this.hasIndex) {
        return this.field.model.replace('*', this.index);
      }
      return this.field.model;
    },

    // Путь до модели привязанного поля
    boundModelFieldPath() {
      if (!this.hasBoundModel) {
        return null;
      }
      if (this.hasIndex) {
        return this.field.boundModel.replace('*', this.index);
      }
      return this.field.boundModel;
    },

    shouldRenderField() {
      return this.field.isIncluded() && !this.field.isHidden(this.index);
    },

    show() {
      if (!this.shouldRenderField) {
        return false;
      }

      if (this.field.section === 'balances') {
        return true;
      }

      if (this.isHiddenByBankToggle) {
        return false;
      }

      // Если включен тоггл Скрыть заполненные данные
      if (this.filledFieldsHidden) {
        if (this.hasBoundModel && !this.isBoundModelEmpty) {
          return false;
        }
        if (this.disabled) {
          return false;
        }
        if (!this.hasBoundModel && !this.hasErrors() && !this.isFieldFocused) {
          return this.isEmptyValue;
        }
      }

      return true;
    },

    disabled() {
      if (!this.isEditable) {
        return true;
      }
      return this.field.isDisabled(this.index);
    },
    hasUid() {
      return !_.isNil(this.uid);
    },
    hasIndex() {
      return !_.isNil(this.index);
    },

    /**
     * Для мультибанк заявок
     * Поле скрыто, тк список банков для текущего поля не соотвествует выбранным банкам в текущей заявке
     *
     * @returns {boolean}
     */
    isHiddenByBankToggle() {
      if (this.isMultiBank){
        return _.intersection(this.bankSlugs, this.bid.selected_banks).length === 0;
      }
      return false;
    },

    isMultiBank() {
      return this.isMultiBankMasterBid;
    },

    showBankSlugs() {
      return this.bid.attachedBankSlugs.length !== this.bankSlugs.length
    },

    showMultiBankSubSection() {
      return this.isMultiBank && this.bankSlugs.length > 0 &&
          this.field.section !== 'balances';
    },

    isEmptyValue() {
      return isQuestionnaireFieldEmpty(this.model);
    },

    isBoundModelEmpty() {
      if (!this.hasBoundModel) {
        return false;
      }
      return isQuestionnaireFieldEmpty(this.boundModel);
    },

    currentBankSlugs() {
      if (this.isMultiBank) {
        return this.bid.selected_banks;
      }
      return [this.bid.bank_slug];
    },

  },
  data() {
    return {
      currentComponent: null,
      isFieldFocused: false,
      revalidateTimeout: null,
      // На поле было событие focus
      isTouched: false,
      isMounted: false,
    }
  },
  created() {
    if (this.model === undefined) {
      this.model = this.field.getInitialValue();
    }
    if (this.field.getWatcher()) {
      this.$watch(
          this.fieldPath, this.field.getWatcher()(this.index)(this),
          {immediate: this.field.isImmediateWatcher}
      );
    }
    if (this.model === null && this.defaultValue !== null) {
      this.model = this.defaultValue;
    }
  },
  mounted() {
    //this.currentComponent = () => import('@app/components/_ui/' + this.field.component + '.vue');
    //this.currentComponent = () => import('./../../../../../components/_ui/' + this.field.component + '.vue');
    this.currentComponent = this.field.component;

    const interval = setInterval(() => {
      if (!this.$refs.fieldComponent) {
        return;
      }

      if (this.field.getListener()) {
        this.field.getListener()(this.index)(this.$refs.fieldComponent);
      }

      this.isMounted = true;
      clearInterval(interval);
    }, 100)

    if (this.field.shouldBeScrolledIntoView) {
      this.scrollIntoView();
      this.field.setScrollIntoView(false);
    }

    this.$nextTick(() => {
      if (this.shouldRenderField) {
        this.$store.commit('bid/addRenderedField', {section: this.field.section, value: this, index: this.index});
      }
    });

  },
  methods: {

    getBankName,

    scrollIntoView() {
      setTimeout(() => {
        this.$el.scrollIntoView({behavior: 'smooth'})
      }, 300);
    },

    getErrors() {
      if (!this.$refs.validator) {
        return [];
      }
      return this.$refs.validator.errors;
    },

    hasErrors() {
      return this.getErrors().length > 0;
    },

    onFocus() {
      this.isTouched = true;
      this.isFieldFocused = true;
    },

    onBlur() {
      this.isFieldFocused = false;
    },

    revalidateQuestionnaire(bankList) {
      this.$store.dispatch('bid/revalidateQuestionnaire', bankList);
    },

    makeBankList() {
      if (this.bankSlugs.length === 0) {
        return '';
      }
      return this.bankSlugs.map(bankSlug => getBankName(bankSlug)).join(', ')
    },

  },
  watch: {

    'conditionalValue': {
      immediate: true,
      handler(value) {
        if (value === null) {
          return;
        }
        this.model = value;
      }
    },

    model: {
      immediate: true,
      handler() {
        this.field.toggleHiddenIfFilled(this.filledFieldsHidden && !this.isEmptyValue);
      }
    },

    filledFieldsHidden: {
      immediate: true,
      handler() {
        this.field.toggleHiddenIfFilled(this.filledFieldsHidden && !this.isEmptyValue);
      }
    },

    hasExternalErrors: {
      immediate: true,
      handler() {
        this.$nextTick(() => {
          if (this.$refs?.validator) {
            this.$refs.validator.setErrors(this.externalErrors);
          }
        });
      }
    },

  }
}
</script>

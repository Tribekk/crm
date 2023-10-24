<template>
  <div>
    <template v-if="hasFieldList">
      <div class="text-right">
        <button
            v-if="$store.getters['user/isAdmin'] && !isMultiBank"
            @click="addPeriod()"
            class="btn btn-primary"
        >
          <svg-plus class="lucide w-5 h-5 mr-2"/>
          Добавить
        </button>
      </div>
      <table class="table max-md:table-adaptive table-financials">
        <thead>
        <tr>
          <th class="balance-title">
            значения измеряются в тысячах
          </th>
          <th class="balance-code">
            код
          </th>
          <template v-for="quarter in sortedQuarters()">
            <th
                v-if="showQuarter(quarter)"
                :key="`${quarter.year}.${quarter.quarter}`"
                class="quarter-title"
            >
              {{ quarter.quarter }}КВ {{ quarter.year }} Г
              <svg-info
                  v-if="hasQuarterErrors(quarter)"
                  v-tooltip="quarterErrorsTooltip(quarter)"
                  class="quarter-errors-info w-4 h-4" color="red"
              />
              <div v-if="showBankSlugs(quarter)" class="text-sm text-yellow-600">
                <span>
                  {{ makeBankSlugsList(quarter) }}
                </span>
              </div>
            </th>
          </template>
        </tr>
        </thead>
        <validation-observer tag="tbody">
          <template v-for="subSection in SubSectionsEnum.list()">
            <tr :key="subSection.id">
              <th
                  :colspan="sectionHeaderColspan()"
                  class="sub-section-title"
              >
                {{ subSection.getTitle() }}
              </th>
            </tr>
            <tr
                v-for="field in fieldsBySubSection()[subSection.getId()]"
                :key="field.model"
            >
              <td data-col-name="financial-title">{{ field.getDescription() }}</td>
              <td data-col-name="financial-code">{{ parseCodeTitle(field.getName()) }}</td>
              <template v-for="quarter in sortedQuarters()">
                <td
                    v-if="showQuarter(quarter)"
                    :key="`${quarter.year}.${quarter.quarter}`"
                    :class="getQuartersClass"
                >
                  <div class="financial-quart_title">
                    {{ quarter.quarter }}кв {{ quarter.year }}г
                  </div>
                  <field
                      :ref="quarter.year + '-' + balanceFields[field.name].name"
                      @input="balanceFieldChange(quarter)"
                      :field="balanceFields[field.name]"
                      :uid="quarter.slug"
                      :index="quarter.slug"
                      :placeholder="0"
                      @keyEnter="toNextInput(quarter.year, balanceFields[field.name].name)"
                  />
                </td>
              </template>
            </tr>
          </template>
        </validation-observer>
      </table>
    </template>
    <div v-else>
      <line-loader v-if="isBalancesFieldListLoading"/>
      <span v-else>Не удалось получить список балансов от банка</span>
    </div>

    <modal ref="addPeriodModal">
      <template v-slot:title>
        Добавление периода
      </template>
      <template v-slot:body>
        <div class="modal-warning">
          <p>
            Укажите требуемый период который хотите добавить в анкету.
          </p>
          <div class="row fields-row mt-4">
            <div class="form-group col-6">
              <label>Выберите период:</label>
              <select
                  v-model="newPeriod.period"
                  class="form-select"
              >
                <option
                    v-for="period in Object.keys(periods)" :key="period"
                    :value="period"
                    :name="`period_${period}`"
                >
                  {{ periods[period] }}
                </option>

              </select>
            </div>

            <div class="form-group col-6">
              <label>Выберите год:</label>
              <select
                  v-model="newPeriod.year"
                  class="form-select"
              >
                <option
                    v-for="year in years" :key="year"
                    :value="year"
                    :name="`year_${year}`"
                >
                  {{ year }}
                </option>

              </select>
            </div>
          </div>
          <button
              @click="savePeriod()"
              class="btn btn-primary mt-4"
          >
            Добавить
          </button>
        </div>
      </template>
    </modal>

    <save-button class="mt-3"/>

  </div>
</template>

<script>
import {mapGetters} from "vuex";
import Field from "@app/modules/Client/Bid/New/Helpers/Field.vue";
import SubSectionsEnum from "@app/service/Bid/Balances/SubSectionsEnum";
import BalancesCalculator from "@app/service/Bid/Balances/BalancesCalculator";
import { getBankName } from "@/js/api/Enums/BankSlugEnum";
import _ from 'lodash';
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgPlus from "@app/components/svg/SvgPlus.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiBidServiceV2 from "@/js/api/Bid/BidService";
import {ValidationObserver} from "vee-validate";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SaveButton from "@app/modules/Client/Bid/New/_components/Controls.vue";

export default {
  name: "ClientBalances",
  components: {SaveButton, SvgInfo, Modal, SvgPlus, LineLoader, Field, ValidationObserver},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      isMultiBankMasterBid: 'bid/isMultiBankMasterBid',
      validationErrors: 'bid/validationErrors',
      fieldList: 'bid/balancesFieldList',
      isBalancesFieldListLoading: 'bid/isBalancesFieldListLoading',
      quarters: 'bid/quarters',
    }),

    currentBankSlugs() {
      if (this.isMultiBank) {
        return this.bid.selected_banks;
      }
      return [this.bid.bank_slug];
    },

    balancesErrors() {
      return this.validationErrors.balances || {};
    },

    errorsByQuarter() {
      const result = {};
      for (const fieldPath in this.balancesErrors) {
        // Пример значения fieldPath: bid.principal.balances.2022_3.code_1300
        let [quarter, fieldName] = fieldPath.split('bid.principal.balances.')[1].split('.')
        fieldName = fieldName.replace('code_', '');

        if (!result[quarter]) {
          result[quarter] = [];
        }
        const errors = this.balancesErrors[fieldPath]
            .map(error => `Поле ${fieldName}: ${error}`);

        result[quarter] = result[quarter].concat(errors);
      }

      return result;
    },

    years() {
      let currentYear = new Date().getFullYear();
      const result = [];
      for (let year = 2015; year <= currentYear; year++) {
        result.push(year);
      }
      return result;
    },

    bidId() {
      return this.$route.params.id;
    },

    isMultiBank() {
      return this.isMultiBankMasterBid;
    },

    balanceFields() {
      return this.fieldList?.fields?.balances || {};
    },

    hasFieldList() {
      return Object.values(this.balanceFields).some(item => item.included);
    },

    sortedBalances() {
      // Сортировка desc
      const sort = (a, b) => `${ a.year }.${ a.quarter }` > `${ b.year }.${ b.quarter }` ? -1 : 1;
      return Object.values(this.bid.principal.balances).sort(sort);
    },

    getQuartersClass() {
      if (Object.keys(this.quarters).length > 4) {
        return 'quarter_row';
      }
      return 'quarter_' + Object.keys(this.quarters).length;
    },
  },

  data() {
    return {
      SubSectionsEnum,
      periods: {
        4: '4ый квартал',
        3: '3ий квартал',
        2: '2ой квартал',
        1: '1ый квартал',
      },
      newPeriod: {
        period: 4,
        year: 2023,
      },
      show: true
    };
  },

  methods: {

    sectionHeaderColspan() {
      return 2 + this.sortedQuarters().length;
    },

    sortedQuarters() {
      // Сортировка desc
      const sort = (a, b) => {
        return `${ a.year }.${ a.quarter }` < `${ b.year }.${ b.quarter }` ? 1 : -1;
      };
      const map = quarter => {
        quarter.slug = `${ quarter.year }_${ quarter.quarter }`;
        return quarter;
      };

      return Object.values(this.quarters)
          .sort(sort)
          .map(map);
    },

    fieldsBySubSection() {
      const result = {};
      for (const fieldCode in this.balanceFields) {
        /** @var @app/src/service/Bid/Field field */
        const field = this.balanceFields[fieldCode];

        if (result[field.misc.subSection] === undefined) {
          result[field.misc.subSection] = [];
        }
        if (field.isIncluded()) {
          result[field.misc.subSection].push(field);
        }
      }
      return result;
    },

    /**
     * Переключить на следующий input
     */
    toNextInput(year, ref) {
      // достаём годы
      const MAPPING_KEYS = Object.values(this.quarters).map(function (item) {
        return item.year
      })

      // оставляем в списке только активные инпуты
      let keys = Object.keys(this.$refs).filter((key) => {
        if (!this.$refs[key]?.[0]) {
          return false;
        }
        return !this.$refs[key][0].$el.getElementsByTagName('input')[0].disabled
      })

      const _sortedByYear = (keys, array) => {
        if (!keys?.length || !array?.length) {
          return []
        }

        const _result = keys.reduce((acc, key, index) => {
          const filtred = array.filter((item) => item?.includes(key))
          if (filtred?.length) {
            acc[index] = filtred
          }
          return acc
        }, {})
        return Object.values(_result || {}).flat();
      }

      // сортируем ключи от большего года к меньшему
      keys = _sortedByYear(MAPPING_KEYS, keys)

      // определяем предыдущий год, если дошли до конца списка по текущему
      const nextKey = keys[keys.indexOf(year + '-' + ref) + 1];
      if (!nextKey) {
        this.toNextInput(year - 1, ref)
      }

      if (this.$refs[nextKey]?.[0]) {
        this.$refs[nextKey][0].$el.getElementsByTagName('input')[0].focus();
      }

    },
    getBankName,
    /**
     * @param {Object} quarter
     */
    balanceFieldChange(quarter) {
      BalancesCalculator.calculateBalances(this.bid.principal.balances[quarter.slug]);
    },
    parseCodeTitle(codeName) {
      return String(codeName).split('code_')[1];
    },
    showBankSlugs(quarter) {
      if (!this.isMultiBank) {
        return false;
      }
      return this.bid.attachedBankSlugs.length !== quarter.bankSlugs.length;
    },
    makeBankSlugsList(quarter) {
      return quarter.bankSlugs.map(bankSlug => getBankName(bankSlug)).join(', ');
    },
    showQuarter(quarter) {
      if (this.isMultiBank) {
        return _.intersection(quarter.bankSlugs, this.bid.selected_banks).length > 0;
      }
      return true;
    },

    addPeriod() {
      this.$refs.addPeriodModal.show();
    },

    savePeriod() {
      let period = this.newPeriod.year + '_' + this.newPeriod.period;

      ApiBidServiceV2.addPeriod(this.bid.id, this.newPeriod.period, this.newPeriod.year)
          .then(() => {
            let balance = {...this.balanceFields};

            Object.keys(balance).forEach((key) => {
              if (this.bid.principal.balances[period]) {
                balance[key] = this.bid.principal.balances[period][key]
                return
              }
              balance[key] = 0
            });

            this.$set(this.bid.principal.balances, period, balance)

            this.$set(this.quarters, period, {
              year: this.newPeriod.year,
              quarter: this.newPeriod.period,
              slug: period,
              bankSlugs: []
            })
            this.$store.commit('bid/setQuarters', this.quarters)
          })
          .finally(() => {
            this.$refs.addPeriodModal.hide();
          })
    },

    /**
     * @param {object} quarter
     */
    hasQuarterErrors(quarter) {
      return !!this.errorsByQuarter[quarter.slug];
    },

    /**
     * @param {object} quarter
     */
    quarterErrorsTooltip(quarter) {
      return {content: this.errorsByQuarter[quarter.slug].join('<br />'), html: true};
    },

  }

}
</script>
<style lang="scss" scoped>
//.table tbody tr:hover
.table {
  tbody {
    tr {
      box-shadow: none;

      &:hover {
        box-shadow: none;
        transform: initial;
        z-index: initial;
      }
    }
  }
}


.table-financials {
  th.quarter-title {
    vertical-align: top;
  }

  th {
    .quarter-errors-info {
      cursor: pointer;
    }
  }

  tbody {
    tr {
      .financial-quart_title {
        display: none;
        font-size: 8px;
        line-height: 12px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.57px;
        color: var(--color-black-700);
        margin-bottom: 4px;
      }

      td[data-col-name='financial-title'] {
        font-size: 16px;
      }

      td[data-col-name='financial-code']:before {
        content: 'Код';
      }

      .sub-section-title {
        font-weight: bold;
        font-size: 1.5em;
        padding: 15px;
        background-color: rgb(var(--color-gray-200));
      }

    }
  }
}

@media (max-width: 768px) {
  .table-financials {
    tbody {
      tr {
        .financial-quart_title {
          display: block;
        }

        td[data-col-name='financial-title'] {
          flex-basis: 75%;
        }

        td[data-col-name='financial-code'] {
          flex-basis: 25%;
          text-align: right;
        }
      }

      .quarter_1 {
        flex-basis: 100%;
      }

      .quarter_2 {
        flex-basis: 50%;
      }

      .quarter_3 {
        flex-basis: 25%;
      }

      .quarter_4,
      .quarter_row {
        flex-basis: 25%;
      }
    }
  }
}
</style>

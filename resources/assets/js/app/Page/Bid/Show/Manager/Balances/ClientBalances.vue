<template>
  <div>
    <template v-if="hasFieldList">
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
            <th :key="`${quarter.year}.${quarter.quarter}`" class="quarter-title">
              {{ quarter.quarter }}КВ {{ quarter.year }} Г
              <svg-info
                v-if="hasQuarterErrors(quarter)"
                v-tooltip="quarterErrorsTooltip(quarter)"
                class="quarter-errors-info w-4 h-4" color="red"
              />
            </th>
          </template>
        </tr>
        </thead>
        <validation-observer tag="tbody">
          <template v-for="subSection in SubSectionsEnum.list()">
            <tr :key="subSection.id">
              <th :colspan="sectionHeaderColspan()" class="sub-section-title">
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
    <div class="flex justify-end">
      <save-button class="mt-3"/>
      <yo-button
        v-if="isEditable"
        @click="reload"
        label="Обновить данные"
        class="mt-3 ml-2 btn btn-outline-primary"
      />
    </div>
  </div>
</template>

<script>
import {mapActions, mapGetters} from "vuex";
import Field from "@app/Page/Bid/Show/Manager/Helpers/Field.vue";
import SubSectionsEnum from "@app/service/Bid/Balances/SubSectionsEnum";
import BalancesCalculator from "@app/service/Bid/Balances/BalancesCalculator";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgPlus from "@app/components/svg/SvgPlus.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiBidService from "@/js/api/Bid/BidService";
import {ValidationObserver} from "vee-validate";
import SvgInfo from "@app/components/svg/SvgInfo.vue";
import SaveButton from "@app/Page/Bid/Show/Manager/_components/Controls.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "ClientBalances",
  components: {SaveButton, SvgInfo, Modal, SvgPlus, LineLoader, Field, ValidationObserver},
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
      validationErrors: 'bid/validationErrors',
      fieldList: 'bid/balancesFieldList',
      isBalancesFieldListLoading: 'bid/isBalancesFieldListLoading',
      quarters: 'bid/quarters',
      isEditable: 'bid/isEditable',
    }),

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
        const errors = this.balancesErrors[fieldPath].map(error => `Поле ${fieldName}: ${error}`);

        result[quarter] = result[quarter].concat(errors);
      }

      return result;
    },

    balanceFields() {
      return this.fieldList?.fields?.balances || {};
    },

    hasFieldList() {
      return Object.values(this.balanceFields).some(item => item.included);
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
      show: true
    };
  },

  methods: {
    ...mapActions({
      loadBid: 'bid/loadBid',
    }),
    /**
     * @returns {number}
     */
    sectionHeaderColspan() {
      return 2 + this.sortedQuarters().length;
    },
    /**
     * @returns {any[]}
     */
    sortedQuarters() {
      // Сортировка desc
      const sort = (a, b) => {
        return `${a.year}.${a.quarter}` < `${b.year}.${b.quarter}` ? 1 : -1;
      };
      const map = quarter => {
        quarter.slug = `${quarter.year}_${quarter.quarter}`;
        return quarter;
      };

      return Object.values(this.quarters).sort(sort).map(map);
    },
    /**
     * @returns {{}}
     */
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
    /**
     * @param {Object} quarter
     */
    balanceFieldChange(quarter) {
      BalancesCalculator.calculateBalances(this.bid.principal.balances[quarter.slug]);
    },
    /**
     * @param codeName
     * @returns {string}
     */
    parseCodeTitle(codeName) {
      return String(codeName).split('code_')[1];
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
    /**
     *
     */
    async reload() {
      return ConfirmModal.show({
        title: "Повторный запрос балансов",
        message: "Вы уверены, что хотите повторно загрузить балансы из открытых источников? Все внесенные вручную изменения будут утеряны",
        confirmText: "Да, запросить балансы",
        confirmHandler: async () => {
          ConfirmModal.hide();
          this.$loader.show();
          await ApiBidService.balanceReload(this.bid.id);
          await this.loadBid(this.bid.id);
          this.$loader.hide();
        },
      });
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

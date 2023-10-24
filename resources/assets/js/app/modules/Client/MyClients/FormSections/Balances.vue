<template>
  <accordion
    :state="state"
    title="Балансы"
    description="Информация об активах организации и финансово-хозяйственной деятельности"
  >
    <table class="table max-md:table-adaptive">
      <thead>
      <tr>
        <th class="balance-title">
          значения измеряются в тысячах
        </th>
        <th class="balance-code">
          код
        </th>
        <template v-for="(quarter, quarterKey) in quarters">
          <th
            :key="quarterKey"
            class="text-center"
          >
            {{ getQuarterName(quarter) }}
          </th>
        </template>
      </tr>
      </thead>
      <tbody>
        <template v-for="subSection in SubSectionsEnum.list()">
          <tr :key="subSection.id">
            <th colspan="5" class="font-bold">
              {{ subSection.getTitle() }}
            </th>
          </tr>
          <tr
            v-for="field in fieldsBySubSection[subSection.getId()]"
            :key="field.code"
          >
            <td>
              {{ field.description }}
            </td>
            <td>
              {{ field.code }}
            </td>
            <template v-for="(quarter, quarterKey) in quarters">
              <td :key="quarterKey">
                <yo-validation v-slot="validation" :rules="{}">
                  <yo-balance-input
                    v-model="fields[quarterKey][field.code]"
                    :has-errors="validation.hasErrors"
                    :disabled="isVerified(quarterKey) || calculatedField(field.code)"
                  />
                </yo-validation>
              </td>
            </template>
          </tr>
        </template>
      </tbody>
    </table>
  </accordion>
</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import {SectionsStateEnum} from "@/js/api/Enums/EnumList";
import BalanceEnum from "@app/modules/Client/MyClients/Enums/BalanceEnum";
import SubSectionsEnum from "@app/service/Bid/Balances/SubSectionsEnum";
import _ from "lodash";
import YoValidation from "@app/components/_ui/YoValidation.vue";
import YoBalanceInput from "@app/components/_ui/Specific/YoBalanceInput.vue";
import BalancesCalculator from "@app/service/Bid/Balances/BalancesCalculator";

export default {
  name: "Balances",

  components: {YoBalanceInput, YoValidation, Accordion},

  props: {
    fields: {
      type: Object,
      required: true
    },
    prefillBalances: {
      type: Object,
      default: null,
    },
    state: {
      type: SectionsStateEnum
    }
  },

  data() {
    return {
      BalanceEnum,
      SubSectionsEnum,
      BalancesCalculator,
      quarters: {
        lastQuarter : {
          title: 'Последний квартал',
          quarter: 4,
          year: null,
        },
        lastYear: {
          title: 'Последний год',
          quarter: 4,
          year: null,
        },
        previousYear: {
          title: 'Предыдущий год',
          quarter: 4,
          year: null,
        }
      },
    }
  },

  watch: {
    fields: {
      deep: true,
      handler() {
        this.calculateBalance()
      }
    }
  },

  computed: {
    fieldsBySubSection() {
      const result = {};
      _.each(this.BalanceEnum, field => {
        if (result[field.subSection] === undefined) {
          result[field.subSection] = [];
        }
        result[field.subSection].push(field);
      })
      return result;
    }
  },

  created() {
    this.settingQuarters()
    this.createNewFieldsScheme()
  },

  methods: {
    settingQuarters() {
      const month = new Date().getMonth() + 1
      const openQuarterIfMonth = [1, 5, 8, 11]
      const quarter = _.findLastIndex(openQuarterIfMonth,openMonth => month >= openMonth) + 1

      const currentYear = new Date().getFullYear()

      if (quarter === 0) {
        this.quarters.lastQuarter.year = currentYear - 1
        this.quarters.lastYear.year = currentYear - 2
        this.quarters.previousYear.year = currentYear - 3
      } else {
        this.quarters.lastQuarter.year = currentYear
        this.quarters.lastQuarter.quarter = quarter
        this.quarters.lastYear.year = currentYear - 1
        this.quarters.previousYear.year = currentYear - 2
      }
    },
    createNewFieldsScheme() {
      _.each(this.quarters, (quarter, quarterKey) => {
        if (!(quarterKey in this.fields)) {
          this.$set(this.fields, quarterKey, {
            quarter: quarter.quarter,
            year: quarter.year,
            verified: false,
          })
        }
        BalanceEnum.forEach(field => {
          if (!(field.code in this.fields[quarterKey])) {
            let value = field?.defaultValue

            // Предзаполнение баланса если есть данные
            if (
              quarter.quarter === 4 &&
              this.prefillBalances?.[quarter.year] &&
              `code_${field.code}` in this.prefillBalances?.[quarter.year]
            ) {
              this.fields[quarterKey].verified = true
              value = this.prefillBalances[quarter.year][`code_${field.code}`]
              console.log(value)
            }

            this.$set(this.fields[quarterKey], field.code, value)
          }
        })
      })
    },
    getQuarterName(quarter) {
      return `${quarter.quarter}КВ ${quarter.year}Г`
    },
    hasQuarterErrors(quarter) {
      return !!this.errorsByQuarter[quarter.slug]
    },
    quarterErrorsTooltip(quarter) {
      return {content: this.errorsByQuarter[quarter.slug].join('<br />'), html: true};
    },
    isVerified(quarterKey) {
      return this.fields[quarterKey].verified
    },
    calculatedField(fieldCode) {
      const balanceCode = `code_${ fieldCode }`
      return balanceCode in this.BalancesCalculator.finance_rules
    },
    calculateBalance() {
      _.each(this.fields, quarter => {
        _.each(quarter, (_value, code) => {
          if (! this.calculatedField(code)) {
            return
          }
          let result = 0
          _.each(this.BalancesCalculator.finance_rules[`code_${ code }`], field => {
            const rowCode = +field.split('_')[1]
            result += quarter[rowCode] || 0
          })
          quarter[code] = result
        })
      })
    }
  }

}
</script>

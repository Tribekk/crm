<template>
  <div>
    <template v-if="loading.tax">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="taxes.length === 0" class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Налоги
          </h2>
        </div>
        <div class="p-5">
          <div class="alert alert-info">
            Для данной организации информация отсутствует
          </div>
        </div>
      </div>
      <template v-else>
        <div v-for="(tax, i) in taxes" :key="i">
          <div class="flex items-center px-5 py-5 sm:py-3">
            <h2 class="font-light text-base ml-auto text-gray-700">
              Данные от {{ tax.date_state | dateFormat }}
            </h2>
          </div>

          <div class="grid grid-cols-12 gap-6 mt-5">
            <div
              v-if="!!tax.added_tax && tax.added_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.added_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на добавленную стоимость</div>
              </div>
            </div>

            <div
              v-if="!!tax.income_tax && tax.income_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.income_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на прибыль</div>
              </div>
            </div>

            <div
              v-if="!!tax.simplified_system_tax && tax.simplified_system_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
              <span class="absolute top-4 right-4">
                <svg-question-in-circle
                  v-tooltip="'Налог, взимаемый в связи с применением упрощенной системы налогообложения'"
                  class="w-6 h-6 text-gray-400"
                />
              </span>
                <div class="font-medium text-3xl">
                  {{ tax.simplified_system_tax | priceFilter }}
                </div>
                <div class="font-light text-base text-gray-700 mt-2">
                  Налог УСН
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.health_premiums_tax && tax.health_premiums_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
              <span class="absolute top-4 right-4">
                <svg-question-in-circle
                  v-tooltip="'Страховые взносы на обязательное медицинское страхование работающего населения, зачисляемые в  бюджет Федерального фонда обязательного медицинского страхования'"
                  class="w-6 h-6 text-gray-400"
                />
              </span>

                <div
                  class="font-medium text-3xl"
                  v-tooltip="priceFilter(tax.health_premiums_tax) + ' рублей'"
                >
                  {{ tax.health_premiums_tax | priceFilter }}
                </div>
                <div class="font-light text-base text-gray-700 mt-2">
                  Страховые взносы ОМС
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.social_insurance_tax && tax.social_insurance_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
              <span class="absolute top-4 right-4">
                <svg-question-in-circle
                  v-tooltip="'Страховые взносы на обязательное медицинское страхование работающего населения, зачисляемые в  бюджет Федерального фонда обязательного медицинского страхования'"
                  class="w-6 h-6 text-gray-400"
                />
              </span>
                <div class="font-medium text-3xl">{{ tax.social_insurance_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Социальное страхование</div>
              </div>
            </div>

            <div
              v-if="!!tax.pension_insurance_tax && tax.pension_insurance_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
              <span class="absolute top-4 right-4">
                <svg-question-in-circle
                  v-tooltip="'Страховые и другие взносы на обязательное пенсионное страхование, зачисляемые в Пенсионный фонд Российской Федерации'"
                  class="w-6 h-6 text-gray-400"
                />
              </span>
                <div class="font-medium text-3xl">{{ tax.pension_insurance_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">
                  Взносы в ПФР
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.non_tax_income && tax.non_tax_income !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.non_tax_income | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">НЕНАЛОГОВЫЕ ДОХОДЫ, администрируемые налоговыми
                  органами
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.property_tax && tax.property_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.property_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на имущество организаций</div>
              </div>
            </div>

            <div
              v-if="!!tax.land_tax && tax.land_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.land_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Земельный налог</div>
              </div>
            </div>

            <div
              v-if="!!tax.transport_tax && tax.transport_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.transport_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Транспортный налог</div>
              </div>
            </div>

            <div
              v-if="!!tax.trade_fee_tax && tax.trade_fee_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.trade_fee_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Торговый сбор</div>
              </div>
            </div>

            <div
              v-if="!!tax.state_duty_tax && tax.state_duty_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.state_duty_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Государственная пошлина</div>
              </div>
            </div>

            <div
              v-if="!!tax.unified_imputed_income_tax && tax.unified_imputed_income_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.unified_imputed_income_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Единый налог на вмененный доход для отдельных видов
                  деятельности
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.water_tax && tax.water_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.water_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Водный налог</div>
              </div>
            </div>

            <div
              v-if="!!tax.personal_income_tax && tax.personal_income_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.personal_income_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на доходы физических лиц</div>
              </div>
            </div>

            <div
              v-if="!!tax.unified_agricultural_tax && tax.unified_agricultural_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.unified_agricultural_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Единый сельскохозяйственный налог</div>
              </div>
            </div>

            <div
              v-if="!!tax.recalculations_cancelled_taxes && tax.recalculations_cancelled_taxes !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.recalculations_cancelled_taxes | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Задолженность и перерасчеты по ОТМЕНЕННЫМ НАЛОГАМ и
                  сборам и иным обязательным платежам (кроме ЕСН, страх. Взносов)
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.use_animal_world_tax && tax.use_animal_world_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.use_animal_world_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Сборы за пользование объектами животного мира и за
                  пользование объектами ВБР
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.excise_tax && tax.excise_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.excise_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Акцизы, всего</div>
              </div>
            </div>

            <div
              v-if="!!tax.mining_tax && tax.mining_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.mining_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на добычу полезных ископаемых</div>
              </div>
            </div>

            <div
              v-if="!!tax.recycling_fee && tax.recycling_fee !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.recycling_fee | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Утилизационный сбор</div>
              </div>
            </div>

            <div
              v-if="!!tax.personal_property_tax && tax.personal_property_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.personal_property_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на имущество физических лиц</div>
              </div>
            </div>

            <div
              v-if="!!tax.gambling_tax && tax.gambling_tax !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.gambling_tax | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на игорный бизнес</div>
              </div>
            </div>

            <div
              v-if="!!tax.additional_income_extraction_hydrocarbons && tax.additional_income_extraction_hydrocarbons !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.additional_income_extraction_hydrocarbons | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог на дополнительный доход от добычи
                  углеводородного сырья
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.regular_payments_mining && tax.regular_payments_mining !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.regular_payments_mining | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Регулярные платежи за добычу полезных ископаемых
                  (роялти) при выполнении соглашений о разделе продукции
                </div>
              </div>
            </div>

            <div
              v-if="!!tax.application_patent_taxation_system && tax.application_patent_taxation_system !== 0"
              class="col-span-12 sm:col-span-6 md:col-span-4"
            >
              <div class="box p-5">
                <div class="font-medium text-3xl">{{ tax.application_patent_taxation_system | priceFilter }}</div>
                <div class="font-light text-base text-gray-700 mt-2">Налог, взимаемый в связи с применением патентной
                  системы налогообложения
                </div>
              </div>
            </div>

          </div>
        </div>
      </template>
      <!-- Сведения о суммах недоимки и задолженности по пеням и штрафам -->
      <div v-if="company.taxArrears.length !== 0" class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Сведения о суммах недоимки и задолженности по пеням и штрафам
          </h2>
        </div>
        <div class="p-5">
          <ul class="nav nav-tabs" role="tablist">
            <li v-for="(arrearYear, i) in arrearYears" :key="i" class="nav-item" role="presentation">
              <div
                @click="year = arrearYear"
                class="nav-link"
                :class="{active: year === arrearYear}"
                role="presentation"
              >
                {{ arrearYear }}г.
              </div>
            </li>
          </ul>
          <div class="mt-6" v-for="(title, month) in months" :key="month">
            <template v-if="getArrearsByMonth(month + 1).length !== 0">
              <div class="text-center mt-2 border-b-1 pb-2">
                <b>Данные на 10 {{ title }}</b>
              </div>
              <template v-if="isEmpty(month + 1)">
                <div class="text-center mt-4 font-light text-base text-gray-700">
                  Сведения отсутствуют
                </div>
              </template>
              <template v-else>
                <table class="intro-y table max-md:table-adaptive w-full mt-4 sm:mt-0 ">
                  <thead>
                  <tr>
                    <th>Наименование налога, сбора, страхового взноса</th>
                    <th>Сумма недоимки, руб.</th>
                    <th>Сумма пени, руб.</th>
                    <th>Сумма штрафа, руб.</th>
                    <th>Общая сумма недоимки и задолженности по пеням и штрафам, руб.</th>
                  </tr>
                  </thead>
                  <tbody>
                  <tr v-for="(arrear, i) in getArrearsByMonth(month + 1)" :key="i">
                    <td>
                      {{ arrear.kbk_name }}
                    </td>
                    <td>
                      {{ arrear.arrear_sum | priceFilter }}
                    </td>
                    <td>
                      {{ arrear.penalty_sum | priceFilter }}
                    </td>
                    <td>
                      {{ arrear.fine_sum | priceFilter }}
                    </td>
                    <td>
                      {{ arrear.total_sum | priceFilter }}
                    </td>
                  </tr>
                  <tr>
                    <td>
                      <b>Итого</b>
                    </td>
                    <td>
                      <b>{{ getArrearSumByMonth(month + 1) | priceFilter }}</b>
                    </td>
                    <td>
                      <b>{{ getPenaltySumByMonth(month + 1) | priceFilter }}</b>
                    </td>
                    <td>
                      <b>{{ getFineSumByMonth(month + 1) | priceFilter }}</b>
                    </td>
                    <td>
                      <b>{{ getTotalSumByMonth(month + 1) | priceFilter }}</b>
                    </td>
                  </tr>
                  </tbody>
                </table>
              </template>
            </template>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter, priceStringFilter} from "@app/util/filters";
import SvgQuestionInCircle from "@/components/svg/SvgQuestionInCircle.vue";
import LineLoader from "@/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyTax',
  components: {LineLoader, SvgQuestionInCircle},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  data() {
    return {
      year: null,
      months: [
        'января',
        'февраля',
        'марта',
        'апреля',
        'мая',
        'июня',
        'июля',
        'августа',
        'сентября',
        'октября',
        'ноября',
        'декабря',
      ],
    };
  },
  mounted() {
    if (!this.year && this.arrearYears.length !== 0) {
      this.year = this.arrearYears[0];
    }
  },
  computed: {
    taxes() {
      return this.company.taxes;
    },
    arrears() {
      return this.company.taxArrears.filter(a => a.year === this.year);
    },
    arrearYears() {
      return Array.from(new Set(this.company.taxArrears.map(a => a.year).map(JSON.stringify))).map(JSON.parse);
    },
  },
  methods: {
    priceFilter,
    getArrearsByMonth(month) {
      return this.arrears.filter(a => a.month === month);
    },
    isEmpty(month) {
      const arrears = this.getArrearsByMonth(month);
      return arrears.every(a => a.empty);
    },
    getArrearSumByMonth(month) {
      return this.getArrearsByMonth(month).reduce((sum, {arrear_sum}) => sum + parseFloat(arrear_sum ? arrear_sum : 0), 0);
    },
    getPenaltySumByMonth(month) {
      return this.getArrearsByMonth(month).reduce((sum, {penalty_sum}) => sum + parseFloat(penalty_sum ? penalty_sum : 0), 0);
    },
    getFineSumByMonth(month) {
      return this.getArrearsByMonth(month).reduce((sum, {fine_sum}) => sum + parseFloat(fine_sum ? fine_sum : 0), 0);
    },
    getTotalSumByMonth(month) {
      return this.getArrearsByMonth(month).reduce((sum, {total_sum}) => sum + parseFloat(total_sum ? total_sum : 0), 0);
    },
  },
  filters: {
    priceFilter,
    priceStringFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  watch: {
    arrearYears() {
      if (!this.year && this.arrearYears.length !== 0) {
        this.year = this.arrearYears[0];
      }
    },
  },
};
</script>

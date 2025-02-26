<template>
  <div>
    <template v-if="loading.balance">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="isEmpty" class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Балансы
          </h2>
        </div>
        <div class="p-5">
          <div class="alert alert-secondary">
            Для данной организации информация отсутствует
          </div>
        </div>
      </div>
      <template v-else>
        <div class="grid grid-cols-12 gap-4 p-5">
          <div class="col-span-12 lg:col-span-4">
            <box-card-back-line
              :items="company.balances"
              :itemsKey="'code_2110'"
              :subtitle="'Выручка'"
              :title="priceStringFilter(lastBalance.code_2110 * 1000)"
            />
          </div>
          <div class="col-span-12 lg:col-span-4">
            <box-card-back-line
              :items="company.balances"
              :itemsKey="'code_2400'"
              :subtitle="'Прибыль'"
              :title="priceStringFilter(lastBalance.code_2400 * 1000)"
            />
          </div>
          <div class="col-span-12 lg:col-span-4">
            <box-card-back-line
              :items="company.balances"
              :itemsKey="'code_1300'"
              :subtitle="'Капитал и резервы'"
              :title="priceStringFilter(lastBalance.code_1300 * 1000)"
            />
          </div>
        </div>

        <div v-if="prevBalance.length" class="box mt-2">
          <div class="grid grid-cols-12 gap-4 p-5">
            <div class="col-span-12 lg:col-span-6">
              <h2 class="font-medium text-2xl">
                Актив
              </h2>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <p>Внеоборотные активы, {{ lastBalance.code_1100 | priceTitleFormat }}</p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ generateBuhBalanceTag('1100') }}%</b>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ getDiff('1100') }}</b>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <p>Оборотные активы, {{ lastBalance.code_1200 | priceTitleFormat }}</p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ generateBuhBalanceTag('1200') }}%</b>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ getDiff('1200') }}</b>
                </div>
              </div>
            </div>
            <div class="col-span-12 lg:col-span-6">
              <h2 class="font-medium text-2xl">
                Пассив
              </h2>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <p>Капитал и резервы, {{ lastBalance.code_1300 | priceTitleFormat }}</p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ generateBuhBalanceTag('1300') }}%</b>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ getDiff('1300') }}</b>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <p>Долгосрочные обязательства, {{ lastBalance.code_1400 | priceTitleFormat }}</p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ generateBuhBalanceTag('1400') }}%</b>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ getDiff('1400') }}</b>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <p>Краткосрочные обязательства, {{ lastBalance.code_1500 | priceTitleFormat }}</p>
                </div>
              </div>
              <div class="flex gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ generateBuhBalanceTag('1500') }}%</b>
                </div>
                <div class="flex flex-column gap-1 mt-2">
                  <b>{{ getDiff('1500') }}</b>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="mt-8 flex gap-2">
          <div>
            <yo-multi-select
              v-model="filter.periods"
              :multiple="true"
              :options="periods"
              option-key="label"
              placeholder="Выберите одно или несколько значений"
              value-key="value"
            />
          </div>
        </div>

        <div class="box mt-5">
          <div class="p-5 overflow-y-auto">
            <table class="intro-y table max-md:table-adaptive w-full mt-6 sm:mt-0 ">
              <thead>
              <tr>
                <th></th>
                <th></th>
                <th v-for="(balance, i) in balances" :key="i">
                  {{ balance.quarter }}кв. {{ balance.year }}г.
                </th>
              </tr>
              </thead>
              <tbody>
              <tr>
                <td></td>
                <td></td>
                <td v-for="(balance, i) in balances" :key="i">
                  <a v-if="balance.quarter === 4"
                     :href="downloadBalanceDocument(balance.year)"
                     class="btn btn-sm btn-outline-secondary btn- mr-2 px-3 flex items-center"
                     target="_blank"
                  >
                    <i class="pi pi-download mr-2"/>
                    <span class="mt-1">PDF</span>
                  </a>
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  РАЗДЕЛ I. ВНЕОБОРОТНЫЕ АКТИВЫ
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Нематериальные активы</td>
                <td>1110</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1110 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Результаты исследований и разработок</td>
                <td>1120</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1120 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Нематериальные поисковые активы</td>
                <td>1130</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1130 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Материальные поисковые активы</td>
                <td>1140</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1140 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Основные средства</td>
                <td>1150</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1150 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Доходные вложения в материальные ценности</td>
                <td>1160</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1160 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Финансовые вложения</td>
                <td>1170</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1170 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Отложенные налоговые активы</td>
                <td>1180</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1180 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие внеоборотные активы</td>
                <td>1190</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1190 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>ИТОГО по разделу I</td>
                <td>1100</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1100 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  РАЗДЕЛ II. ОБОРОТНЫЕ АКТИВЫ
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Запасы</td>
                <td>1210</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1210 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Налог на добавленную стоимость по приобретённым ценностям</td>
                <td>1220</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1220 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Дебиторская задолженность</td>
                <td>1230</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1230 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Просроченая дебиторская задолженость</td>
                <td>1231</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1231 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Задолженность акционеров по вкладам в УК</td>
                <td>1233</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1233 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Финансовые вложения (за исключением денежных эквивалентов)</td>
                <td>1240</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1240 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Обесцененные финансовые вложения</td>
                <td>1241</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1241 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Денежные средства и денежные эквиваленты</td>
                <td>1250</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1250 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие оборотные активы</td>
                <td>1260</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1260 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>ИТОГО по разделу II</td>
                <td>1200</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1200 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>БАЛАНС</td>
                <td>1600</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1600 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  РАЗДЕЛ III. КАПИТАЛ И РЕЗЕРВЫ
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Уставный капитал (складочный капитал, уставный фонд, вклады
                  товарищей)
                </td>
                <td>1310</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1310 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Собственные акции, выкупленные у акционеров)</td>
                <td>1320</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1320 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Переоценка внеоборотных активов</td>
                <td>1340</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1340 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Добавочный капитал (без переоценки)</td>
                <td>1350</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1350 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Резервный капитал</td>
                <td>1360</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1360 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Нераспределенная прибыль (непокрытый убыток)</td>
                <td>1370</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1370 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>ИТОГО по разделу III</td>
                <td>1300</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1300 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  РАЗДЕЛ IV. ДОЛГОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Заемные средства</td>
                <td>1410</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1410 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Отложенные налоговые обязательства</td>
                <td>1420</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1420 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Оценочные обязательства</td>
                <td>1430</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1430 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие обязательства</td>
                <td>1450</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1450 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>ИТОГО по разделу IV</td>
                <td>1400</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1400 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  РАЗДЕЛ V. КРАТКОСРОЧНЫЕ ОБЯЗАТЕЛЬСТВА
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Заемные средства</td>
                <td>1510</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1510 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Кредиторская задолженность</td>
                <td>1520</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1520 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Доходы будущих периодов</td>
                <td>1530</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1530 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Оценочные обязательства</td>
                <td>1540</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1540 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие обязательства</td>
                <td>1550</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1550 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>ИТОГО по разделу V</td>
                <td>1500</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1500 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td>БАЛАНС</td>
                <td>1700</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_1700 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td :colspan="filter.periods.length + 2">
                  ОТЧЕТ О ФИНАНСОВЫХ РЕЗУЛЬТАТАХ
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Выручка</td>
                <td>2110</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2110 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Себестоимость продаж</td>
                <td>2120</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2120 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Валовая прибыль (убыток)</td>
                <td>2100</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2100 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Коммерческие расходы</td>
                <td>2210</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2210 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Управленческие расходы</td>
                <td>2220</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2220 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прибыль (убыток) от продаж</td>
                <td>2200</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2200 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Доходы от участия в других организациях</td>
                <td>2310</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2310 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Проценты к получению</td>
                <td>2320</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2320 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Проценты к уплате</td>
                <td>2330</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2330 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие доходы</td>
                <td>2340</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2340 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочие расходы</td>
                <td>2350</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2350 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прибыль (убыток) до налогообложения</td>
                <td>2300</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2300 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Налог на прибыль</td>
                <td>2410</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2410 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Текущий налог на прибыль</td>
                <td>2411</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2411 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Отложенный налог на прибыль</td>
                <td>2412</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2412 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Изменение отложенных налоговых обязательств</td>
                <td>2430</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2430 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Изменение отложенных налоговых активов</td>
                <td>2450</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2450 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Прочее</td>
                <td>2460</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2460 | priceFilter }}
                </td>
              </tr>
              <tr>
                <td class="text-gray-600 font-light">Чистая прибыль (убыток)</td>
                <td>2400</td>
                <td v-for="(balance, i) in balances" :key="i">
                  {{ balance.code_2400 | priceFilter }}
                </td>
              </tr>
              </tbody>
            </table>
          </div>
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {numberFilter, priceFilter, priceStringFilter} from "@/js/api/filters/filters";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import BoxCardBackLine from "@app/modules/Base/Analytics/BoxCardBackLine.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoMultiSelect from "@/js/api/components/YoMultiSelect.vue";

export default {
  name: 'CompanyBalance',
  components: {YoMultiSelect, YoSelect, BoxCardBackLine, LineLoader},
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
      filter: {
        periods: [],
      }
    };
  },
  computed: {
    isEmpty() {
      return this.company.balances.length === 0;
    },
    lastBalance() {
      return !this.isEmpty ? this.company.balances[this.company.balances.length - 1] : [];
    },
    prevBalance() {
      return this.company.balances.length >= 2 ? this.company.balances[this.company.balances.length - 2] : [];
    },
    periods() {
      return this.company.balances.map(function (balance) {
        return {
          label: balance.year,
          value: balance.year,
        };
      });
    },
    balances() {
      if (this.filter.periods.length === 0) {
        return this.company.balances;
      }
      return this.company.balances.filter((balance) => {
        return this.filter.periods.map(p => p.label).includes(balance.year);
      });
    },
  },
  methods: {
    priceFilter,
    priceStringFilter,
    numberFilter,

    generateBuhBalanceTag(code) {
      const balanceKey = 'code_' + code;
      let diff = null;
      if (!this.lastBalance[balanceKey] || !this.prevBalance[balanceKey]) {
        return ''
      }
      if (this.lastBalance[balanceKey] === 0 && this.prevBalance[balanceKey] === 0) {
        diff = 0;
      } else if (this.lastBalance[balanceKey] === 0 && this.prevBalance[balanceKey] !== 0) {
        diff = -100;
      } else if (this.lastBalance[balanceKey] !== 0 && this.prevBalance[balanceKey] === 0) {
        diff = 100;
      } else if (this.prevBalance[balanceKey] > this.lastBalance[balanceKey]) {
        diff = (1 - this.prevBalance[balanceKey] / this.lastBalance[balanceKey]) * 100;
      } else {
        diff = (1 - this.lastBalance[balanceKey] / this.prevBalance[balanceKey]) * 100 * -1;
      }
      let diffIcon = '';
      if (diff > 0) {
        diffIcon = '+';
      } else {
        diffIcon = '-';
      }
      return diffIcon + ' ' + Math.abs(diff.toFixed(2));
    },
    getDiff(code) {
      const balanceKey = 'code_' + code;
      let diff = this.lastBalance[balanceKey] - this.prevBalance[balanceKey];
      let diffSumType = 'руб.';
      if (Math.abs(diff) >= 1000000000) {
        diff = diff / 1000000000;
        diffSumType = 'трлн';
      } else if (Math.abs(diff) >= 1000000) {
        diff = diff / 1000000;
        diffSumType = 'млрд';
      } else if (Math.abs(diff) >= 1000) {
        diff = diff / 1000;
        diffSumType = 'млн';
      } else if (Math.abs(diff) > 0) {
        diff = diff / 1000;
        diffSumType = 'тыс.';
      }
      return diff.toFixed(2) + ' ' + diffSumType;
    },
    downloadBalanceDocument(year) {
      return BrokerCompanyService.downloadBalanceDocument(this.$route.params.id, year);
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
    priceTitleFormat(v) {
      if (v >= 1000000000) {
        return 'трлн';
      }
      if (v >= 1000000) {
        return 'млрд';
      }
      if (v >= 1000) {
        return 'млн';
      }
      return 'тыс.';
    },
  },
  watch: {
    'company.balances': function () {
      if (this.periods.length === 0) {
        return;
      }
      if (this.filter.periods.length === 0) {
        this.filter.periods.push(this.periods[this.periods.length - 1]);
        this.filter.periods.push(this.periods[this.periods.length - 2]);
      }
    },
  },
};
</script>

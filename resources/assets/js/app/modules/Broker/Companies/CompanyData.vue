<template>
  <div>
    <template v-if="loading.main">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box p-5">
        <div class="my-2 text-right">
          <span v-html="companyStatus"/>
        </div>
        <div class="flex gap-4">
          <div>
            <div class="flex gap-4">
              <div class="flex flex-column gap-1 mt-2">
                <small>Полное наименование</small>
                <b>{{ company.main.full_name }}</b>
              </div>
            </div>
            <div class="flex gap-4">
              <div class="flex flex-column gap-1 mt-2">
                <small>Краткое наименование</small>
                <b>{{ company.main.short_name }}</b>
              </div>
            </div>
            <div class="grid grid-cols-12 gap-2 mt-5">
              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1">
                  <small>ИНН</small>
                  <b>{{ company.main.inn }}</b>
                </div>
              </div>

              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1">
                  <small>КПП</small>
                  <b>{{ company.main.kpp }}</b>
                </div>
              </div>
              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1">
                  <small>ОГРН</small>
                  <b>{{ company.main.ogrn }}</b>
                </div>
              </div>
              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1">
                  <small>Дата регистрации </small>
                  <b>{{ company.main.date_reg | dateFormat }}</b>
                </div>
              </div>
              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <small>Уставной капитал</small>
                  <b>{{ company.main.capital | priceFilter }}</b>
                </div>
              </div>
              <div class="col-span-12 md:col-span-6 gap-4">
                <div class="flex flex-column gap-1 mt-2">
                  <small>Реестр МСП</small>
                  <b>{{ companyMsp }}</b>
                  <b>{{ company.main.msp_date | dateFormat }}</b>
                </div>
              </div>
            </div>

          </div>
        </div>
        <div class="flex flex-column gap-1 mt-2">
          <small>Юридический адрес</small>
          <b v-if="company.main.address">{{ company.main.address.str }}</b>
          <b v-else>{{ company.main.address }}</b>
        </div>
        <div class="flex flex-column gap-1 mt-2">
          <small>Основной ОКВЭД</small>
          <div class="flex gap-2">
            <b>{{ company.main.okved.code }}</b>
            <router-link
              v-if="company.main.additional_okved"
              :to="{name:'broker-company-okved'}"
              class="text-blue-500 cursor-pointer"
            >
              еще {{ company.main.additional_okved.length }}
            </router-link>
          </div>


          <small>{{ company.main.okved.description ?? '' }}</small>
        </div>
      </div>

      <div v-if="!!company.main.okpo || !!company.main.oktmo || !!company.main.okfs" class="box p-5 mt-4">
        <table class="intro-y table table-report max-md:table-adaptive w-full mt-2 sm:mt-0 ">
          <tbody>
          <tr>
            <td>ОКПО / Идентификационный номер ТОСП</td>
            <td colspan="2">{{ company.main.okpo ?? '-' }}</td>
          </tr>
          <tr>
            <td>ОГРН / ОГРНИП</td>
            <td colspan="2">{{ company.main.ogrn ?? '-' }}</td>
          </tr>
          <tr>
            <td>Дата регистрации</td>
            <td colspan="2">{{ company.main.date_reg | dateFormat }}</td>
          </tr>
          <tr>
            <td>ИНН</td>
            <td colspan="2">{{ company.main.inn }}</td>
          </tr>
          <tr>
            <td>ОКАТО фактический</td>
            <td>{{ company.main.okato ?? '-' }}</td>
            <td>{{ company.main.okato_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКАТО регистрации</td>
            <td>{{ company.main.okato_reg ?? '-' }}</td>
            <td>{{ company.main.okato_reg_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКТМО фактический</td>
            <td>{{ company.main.oktmo ?? '-' }}</td>
            <td>{{ company.main.oktmo_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКТМО регистрации</td>
            <td>{{ company.main.oktmo_reg ?? '-' }}</td>
            <td>{{ company.main.oktmo_reg_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКОГУ</td>
            <td>{{ company.main.okogu ?? '-' }}</td>
            <td>{{ company.main.okogu_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКФС</td>
            <td>{{ company.main.okfs ?? '-' }}</td>
            <td>{{ company.main.okfs_name ?? '' }}</td>
          </tr>
          <tr>
            <td>ОКОПФ</td>
            <td>{{ company.main.okopf ?? '-' }}</td>
            <td>{{ company.main.okopf_name ?? '' }}</td>
          </tr>
          </tbody>
        </table>
      </div>

      <div v-if="!!company.main.fns_code || !!company.main.pfr_code || !!company.main.fss_code" class="box p-5 mt-4">
        <div v-if="!!company.main.fns_code" class="flex flex-column gap-1 mt-2">
          <small>Регистрация в ФНС</small>
          <b>№{{ company.main.fns_code }}</b>
          <b>{{ company.main.reg_organ_name }}</b>
          <b> c {{ company.main.reg_organ_date | dateFormat }}</b>
        </div>

        <div v-if="!!company.main.pfr_code" class="flex flex-column gap-1 mt-2">
          <small>Регистрация в ПФР</small>
          <b>№{{ company.main.pfr_code }}</b>
          <b>{{ company.main.pfr_organ_name }}</b>
          <b> c {{ company.main.pfr_date | dateFormat }}</b>
        </div>

        <div v-if="!!company.main.fss_code" class="flex flex-column gap-1 mt-2">
          <small>Регистрация в ФСС</small>
          <b>№{{ company.main.fss_code }}</b>
          <b>{{ company.main.fss_organ_name }}</b>
          <b>c {{ company.main.fss_date | dateFormat }}</b>
        </div>
      </div>

      <div
        v-if="company.cbrBlackList.length !== 0"
        class="box p-5 mt-4"
      >
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Черный список ЦБ
          </h2>
        </div>
        <div class="p-5">
          <table
            v-if="company.cbrBlackList.length !== 0"
            class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 "
          >
            <thead>
            <tr>
              <th>Дата</th>
              <th>Адрес</th>
              <th>Причина</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(item, i) in company.cbrBlackList" :key="i">
              <td>{{ item.date | dateFormat }}</td>
              <td>{{ item.address }}</td>
              <td>{{ item.sign }}</td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div class="grid grid-cols-12 gap-4 mt-4">
        <div class="col-span-12 lg:col-span-4">
          <box-card-back-line
            v-if="lastBalance"
            :title="priceStringFilter(lastBalance.code_2110 * 1000)"
            :subtitle="'Выручка'"
            :itemsKey="'code_2110'"
            :items="company.balances"
          />
        </div>
        <div class="col-span-12 lg:col-span-4">
          <box-card-back-line
            v-if="lastBalance"
            :title="priceStringFilter(lastBalance.code_2400 * 1000)"
            :subtitle="'Прибыль'"
            :itemsKey="'code_2400'"
            :items="company.balances"
          />
        </div>
        <div class="col-span-12 lg:col-span-4">
          <box-card
            :title="priceStringFilter(sumTax)"
            :subtitle="'Налогов'"
          />
        </div>
      </div>

      <div class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Сведения о сотрудниках
          </h2>
        </div>
        <div class="p-5">
          <div v-if="employeesIsEmpty" class="alert alert-info">
            Не удалось получить информацию
          </div>
          <table v-else class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <thead>
            <tr>
              <th>Дата</th>
              <th>Год</th>
              <th>Количество сотрудников</th>
            </tr>
            </thead>
            <tbody>
            <tr v-for="(employee, i) in company.employees" :key="i">
              <td>{{ employee.date_state | dateFormat }}</td>
              <td>{{ employee.year }}</td>
              <td>{{ employee.count }}</td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter, priceStringFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import BoxCard from "@app/modules/Base/Analytics/BoxCard.vue";
import BoxCardBackLine from "@app/modules/Base/Analytics/BoxCardBackLine.vue";

export default {
  name: 'CompanyData',
  components: {BoxCardBackLine, BoxCard, LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  computed: {
    companyMsp() {
      return this.company.main.msp_category === '1' ? 'микропредприятие'
        : (this.company.main.msp_category === '2' ? 'малое предприятие'
          : (this.company.main.msp_category === '3' ? 'среднее предприятие' : 'нет'));
    },
    companyStatus() {
      switch (this.company.main.status) {
        case 'ACTUAL':
          return '<span class="badge badge--success">Действующая</span>';
        case 'BAD':
          return '<span class="badge badge--warning mb-2">Не действующая</span>'
            + (this.company.main.egrul_status_name ? `<small>${this.company.main.egrul_status_name}</small>` : '');
        case 'LIQUIDATED':
          return '<span class="badge badge--warning mb-2">Ликвидирована</span>'
            + (this.company.main.egrul_status_name ? `<small>${this.company.main.egrul_status_name}</small>` : '');
        default:
          return '<span class="badge badge--default">Нет данных</span>';
      }
    },
    employeesIsEmpty() {
      return this.company.employees.length === 0;
    },
    isEmptyBalance() {
      return this.company.balances.length === 0;
    },
    lastBalance() {
      return !this.isEmptyBalance ? this.company.balances[this.company.balances.length - 1] : null
    },
    prevBalance() {
      return !this.isEmptyBalance ? this.company.balances[this.company.balances.length - 2] : []
    },
    sumTax() {
      let sum = 0;
      if (this.company.taxes && this.company.taxes[0]) {
        Object.keys(this.company.taxes[0]).forEach((item) => {
          if (item === 'date_doc' || item === 'date_state' || item === 'inn') {
            return;
          }
          if (this.company.taxes[0][item] && this.company.taxes[0][item] > 0) {
            console.log(item + ' - ' + this.company.taxes[0][item]);
            sum += parseFloat(this.company.taxes[0][item]);
          }
        })
      }
      return sum;
    },
  },

  methods: {
    priceStringFilter,
    checkFormat(v) {
      return v ? '<div class="badge badge--success">Положительный результат</div>'
        : '<div class="badge badge--error">Отрицательный результат</div>';
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

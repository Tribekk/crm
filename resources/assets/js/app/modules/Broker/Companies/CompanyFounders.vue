<template>
  <div>
    <template v-if="loading.founders">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="isEmpty" class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <b>Представители</b>
        </div>
        <div class="p-5">
          <div class="alert alert-secondary">
            Для данной организации информация отсутствует
          </div>
        </div>
      </div>
      <template v-else>
        <div v-for="(founder, i) in persons" :key="i" class="box mt-4">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <b>{{ founder.person.fio }}</b>
          </div>
          <div class="p-5">
            <div class="flex gap-4">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ИНН</small>
                    <b>{{ founder.person.inn }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Действует с</small>
                    <b>{{ founder.date_start | dateFormat }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>по</small>
                    <b>{{ founder.date_end | dateFormat }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Доля, %</small>
                    <b>{{ founder.share_percent | priceFilter }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>руб.</small>
                    <b>{{ founder.share_sum | priceFilter }}</b>
                  </div>
                </div>
                <div v-if="founder.position" class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Должность</small>
                    <b>{{ founder.position }}</b>
                  </div>
                </div>
                <div v-if="founder.person.country" class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Страна</small>
                    <b>{{ founder.person.country }}</b>
                  </div>
                </div>
              </div>
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Бенефициарный владелец</small>
                    <b>{{ founder.is_beneficiary | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Исполнительный орган</small>
                    <b>{{ founder.is_director | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Учредитель</small>
                    <b>{{ founder.is_shareholder | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>В отношении данного лица в ЕГРЮЛ имеется признак об ограничении доступа к сведениям</small>
                    <b>{{ founder.is_secure | boolFilter }}</b>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
        <div v-for="(founder, i) in companies" :key="i" class="box mt-4">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <b>{{ founder.company.full_name }}</b>
          </div>
          <div class="p-5">
            <div class="flex gap-4">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ИНН</small>
                    <b>{{ founder.company.inn }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>КПП</small>
                    <b>{{ founder.company.kpp ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ОГРН</small>
                    <b>{{ founder.company.ogrn ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Действует с</small>
                    <b>{{ founder.date_start | dateFormat }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>по</small>
                    <b>{{ founder.date_end | dateFormat }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Доля, %</small>
                    <b>{{ founder.share_percent | priceFilter }}</b>
                  </div>
                  <div class="flex flex-column gap-1 mt-2">
                    <small>руб.</small>
                    <b>{{ founder.share_sum | priceFilter }}</b>
                  </div>
                </div>
                <div v-if="founder.position" class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Должность</small>
                    <b>{{ founder.position }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Юридический адрес</small>
                    <b>{{ founder.company.address?.str ?? '-' }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Дата регистрации</small>
                    <b>{{ founder.company.date_reg | dateFormat }}</b>
                  </div>
                </div>
              </div>
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Бенефициарный владелец</small>
                    <b>{{ founder.is_beneficiary | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Исполнительный орган</small>
                    <b>{{ founder.is_director | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Учредитель</small>
                    <b>{{ founder.is_shareholder | boolFilter }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>В отношении данного лица в ЕГРЮЛ имеется признак об ограничении доступа к сведениям</small>
                    <b>{{ founder.is_secure | boolFilter }}</b>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {boolFilter, priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyFounders',
  components: {LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  computed: {
    isEmpty() {
      return this.company.founders.length === 0;
    },
    persons() {
      return this.company.founders.filter(item => item.type === 'PERSON');
    },
    companies() {
      return this.company.founders.filter(item => item.type === 'ORGANIZATION');
    },
  },
  methods: {
    personStatus(founder) {
      switch (founder.status) {
        case 'ACTUAL':
          return '<div class="tag tag_bg-success">Действующий</div>';
        default:
          return '<div class="tag tag_bg-default">Нет данных</div>';
      }
    },
    companyStatus(founder) {
      switch (founder.status) {
        case 'ACTUAL':
          return '<div class="tag tag_bg-success">Действующая</div>';
        default:
          return '<div class="tag tag_bg-default">Нет данных</div>';
      }
    },
  },
  filters: {
    priceFilter,
    boolFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

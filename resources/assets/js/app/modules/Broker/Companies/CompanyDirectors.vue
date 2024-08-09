<template>
  <div>
    <template v-if="loading.directors">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="isEmpty" class="alert alert-secondary">
        Для данной организации информация отсутствует
      </div>
      <div v-else v-for="(founder, i) in directors" :key="i" class="box mt-4">
        <template v-if="founder.type === 'ORGANIZATION'">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <b>Управляющая компания</b>
          </div>
          <div class="p-5">
            <div class="flex gap-4">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>Наименование</small>
                    <b>{{ founder.company.full_name }}</b>
                  </div>
                </div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ИНН</small>
                    <b>{{ founder.company.inn }}</b>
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
        </template>
        <template v-else>
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <b>{{ founder.position }}</b>
          </div>
          <div class="p-5">
            <div class="flex gap-4">
              <div>
                <div class="flex gap-4">
                  <div class="flex flex-column gap-1 mt-2">
                    <small>ФИО</small>
                    <b>{{ founder.person.fio }}</b>
                  </div>
                </div>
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
        </template>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {boolFilter, priceFilter} from "@app/util/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyDirectors',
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
      return this.directors.length === 0;
    },
    directors() {
      return this.company.directors;
    },
  },
  filters: {
    boolFilter,
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

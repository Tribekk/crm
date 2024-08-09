<template>
  <div>
    <template v-if="loading.events">
      <line-loader />
    </template>
    <template v-else>
      <div class="my-8 flex gap-2">
        <div>
          <yo-field class="col-span-5 flex grid grid-cols-12 w-100 md:flex-col xl:flex-row">
            <yo-select
              v-model="filter.date"
              :list="dateOptions"
              :selectClass="'select-h-auto'"
            />
          </yo-field>
        </div>
        <div>
          <yo-field class="col-span-5 flex grid grid-cols-12 w-100 md:flex-col xl:flex-row">
            <yo-select
              v-model="filter.category"
              :list="categoryOptions"
              :selectClass="'select-h-auto'"
            />
          </yo-field>
        </div>
      </div>
      <div class="box" v-if="isEmpty">
        <div class="p-5">
          <div class="alert alert-secondary">
            Нет событий в истории контрагента
          </div>
        </div>
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-xs">
          Найдено событий: {{ events.length }}
        </div>
        <div class="box mt-4 p-5" v-for="(event, i) in events" :key="i">
          <div class="flex flex-col sm:flex-row items-center justify-space-between items-center">
            <div class="text-xs text-gray-400">
              {{ event.date | dateFormat }}
            </div>
            <div v-if="event.category === 'ACTIVITY'" class="tag tag_bg-success text-white"
                 v-tooltip="'Категория события'">
              <svg-check-circle width="16" height="16" color="#FFFFFF" class="mr-2"/>
              <label class="mt-1">Деятельность</label>
            </div>
            <div v-else-if="event.category === 'GOSTENDERS'" class="tag tag_bg-primary text-white"
                 v-tooltip="'Категория события'">
              <svg-bulb width="16" height="16" color="#FFFFFF" class="mr-2"/>
              <label class="mt-1">Госконтракты</label>
            </div>
            <div v-else class="tag tag_bg-default" v-tooltip="'Категория события'">
              <svg-location v-if="event.type === 'LOCATION'" width="16" height="16" class="mr-2"/>
              <svg-user v-else-if="event.type === 'MANAGEMENT'" width="16" height="16" class="mr-2"/>
              <svg-list v-else width="16" height="16" class="mr-2"/>
              <label class="mt-1">Регистрационные сведения</label>
            </div>
          </div>
          <div class="mt-2">
            <b>
              {{ event.title }}
            </b>
            <div v-if="event.action === 'PURCHASE_DETAILS'">
              <div v-if="!!event.payload.price" class="text-xs mt-2">
                {{ event.payload.price | priceFilter }} ₽
              </div>
              <div v-if="!!event.payload.purchaseNumber" class="text-xs mt-2">
                №{{ event.payload.purchaseNumber }}
                <span v-if="!!event.payload.law">
                 / {{ event.payload.law }}ФЗ
              </span>
              </div>
            </div>
          </div>
          <div class="text-gray-400 mt-4">
            {{ event.text }}
          </div>
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@app/util/filters";
import SvgCheckCircle from "@/components/svg/SvgCheckCircle.vue";
import SvgLocation from "@/components/svg/SvgLocation.vue";
import SvgUser from "@/components/svg/SvgUser.vue";
import SvgBulb from "@/components/svg/SvgBulb.vue";
import SvgList from "@/components/svg/SvgList.vue";
import YoSelect from "@/components/_ui/YoSelect.vue";
import YoField from "@/components/_ui/YoField.vue";
import LineLoader from "@/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyEvents',
  components: {LineLoader, YoField, YoSelect, SvgList, SvgBulb, SvgUser, SvgLocation, SvgCheckCircle},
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
        category: 'ALL',
        date: 0,
      },
      dateOptions: [
        {label: 'За всё время', value: 0},
        {label: 'За последние 6 месяцев', value: 6},
        {label: 'За последний год', value: 12},
        {label: 'За последние 3 года', value: 36},
      ],
      categoryOptions: [
        {label: 'Все события', value: 'ALL'},
        {label: 'Деятельность', value: 'ACTIVITY'},
        {label: 'Регистрационные сведения', value: 'REGDATA'},
        {label: 'Госконтракты', value: 'GOSTENDERS'},
      ],
    };
  },
  computed: {
    isEmpty() {
      return this.events.length === 0;
    },
    events() {
      return this.company.events.filter(event => {
        const categoryFilter = (this.filter.category === 'ALL' || event.category === this.filter.category);
        if (!categoryFilter) {
          return false;
        }
        if (this.filter.date === 0) {
          return true;
        }
        let date = new Date(event.date);
        let finishDate = new Date(date.getFullYear(), (date.getMonth() + this.filter.date), date.getDate());
        return new Date() <= finishDate;
      });
    },
  },
  created() {
    if (localStorage.getItem('broker.company.events.filter')) {
      this.filter = JSON.parse(localStorage.getItem('broker.company.events.filter'));
    }
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
  watch: {
    filter: {
      deep: true,
      handler(filter) {
        localStorage.setItem('broker.company.events.filter', JSON.stringify(filter));
      }
    },
  },
};
</script>

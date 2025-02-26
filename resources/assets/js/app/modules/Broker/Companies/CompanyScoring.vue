<template>
  <div>
    <template v-if="loading.scoring">
      <line-loader/>
    </template>
    <template v-else>
      <div class="box p-5">
        <table
          v-if="company.scoring"
          class="table table-report max-md:table-adaptive w-full mt-6 sm:mt-0"
        >
          <tbody>
          <tr v-for="(item, key) in company.scoring" :key="key">
            <td>
              <div class="mb-2">{{ item.title }}</div>
              <small class="text-gray-400" v-html="item.description"></small>
            </td>
            <td>
              <div
                :class="{'badge-success': item.status === 3, 'badge-warning': item.status === 2, 'badge-danger': item.status === 1}"
                class="badge text-white"
              >
                {{ item.status_title }}
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {numberFilter} from "@/js/api/filters/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyScoring',
  components: {LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  methods: {},
  filters: {
    numberFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

<style lang="scss">
.seller-logo {
  border-radius: 8px;
  width: 120px;
  height: auto;
}
</style>

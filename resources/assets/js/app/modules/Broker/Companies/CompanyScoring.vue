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
              {{ item.title }}
            </td>
            <td>
              <div
                class="tag w-min text-white"
                :class="{'tag_bg-success': item.status === 3, 'tag_bg-warning': item.status === 2, 'tag_bg-danger': item.status === 1}"
              >
                {{ item.status_title }}
              </div>
            </td>
            <td>
              <div v-html="item.description"></div>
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
import {numberFilter} from "@app/util/filters";
import LineLoader from "@/components/_ui/Loaders/LineLoader/line-loader.vue";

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

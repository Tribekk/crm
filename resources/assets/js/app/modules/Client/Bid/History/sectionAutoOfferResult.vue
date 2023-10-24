<template>
  <div class="page-body__component">
    <div >
      <table class="table table-report max-md:table-adaptive">
        <thead>
        <tr>
          <th>
            Наименование
          </th>
          <th style="width: 130px;">Результат</th>
        </tr>
        </thead>
        <tbody v-if="autoOfferResult">
        <tr
          v-for="(item, i) in Object.keys(autoOfferResult)"
          :key="i"
        >
          <td class="bid-client-col">
            <span v-html="autoOfferResult[item].title"></span>
          </td>
          <td class="bid-client-col">
            <svg-success v-if="autoOfferResult[item].success" height="16" width="16" class="mr-2"/>
            <svg-error v-else height="16" width="16" class="mr-2"/>
            {{ getResultSuccess(autoOfferResult[item].success) }}
          </td>
        </tr>
        </tbody>
      </table>
    </div>
  </div>
</template>

<script>

import SvgSuccess from "@app/components/svg/SvgSuccess";
import SvgError from "@app/components/svg/SvgError";

export default {
  name: 'SectionAutoOfferResult',
  components: {SvgError, SvgSuccess},
  props: ['autoOfferResult'],
  methods: {
    getResultSuccess(value) {
      if (value) {
        return 'Пройдено';
      }
      return 'Не прошел';
    },
  },
};
</script>

<style scoped>
.table{
  height: 100vh;
  overflow: auto;
}
</style>

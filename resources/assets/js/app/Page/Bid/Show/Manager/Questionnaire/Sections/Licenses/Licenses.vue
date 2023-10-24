<template>
  <accordion
    v-if="showLicenses"
    :state="sectionState"
    title="Лицензии"
    description="Информация по лицензиям организации"
  >
    <template v-if="!hasLicenses">
      <h5>
        Нет информации о наличии лицензий у клиента
      </h5>
    </template>
    <template v-else>
      <table class="table w-100">
        <thead>
        <tr>
          <th>Номер</th>
          <th>Орган, выдавший лицензию</th>
          <th>Источник</th>
          <th>Деятельность</th>
          <th>Статус</th>
          <th>Срок</th>
          <th>Соответствует егрюл</th>
        </tr>
        </thead>
        <tbody>
        <tr v-for="(license, index) in currentPageLicenses" :key="index">
          <td>{{ license.number }}</td>
          <td>{{ license.issuer || '-' }}</td>
          <td>{{ license.source }}</td>
          <td>{{ license.activity }}</td>
          <td>{{ license.status }}</td>
          <td>{{ getDuration(license) }}</td>
          <td class="text-center">
            <yo-switch
              v-model="license.is_accepted"
              @change="updateLicense(license)"
            />
          </td>
        </tr>
        </tbody>
      </table>
      <yo-pagination
        v-if="showPagination"
        v-model="pagination.currentPage"
        :page-count="totalPages"
      />
    </template>
  </accordion>
</template>

<script>
import Accordion from "@app/components/Business/Bid/_components/Accordion.vue";
import CommonMixin from '@app/modules/Client/Bid/New/Questionnaire/Sections/_mixins/common';
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import {format} from 'date-fns';
import {mapGetters} from "vuex";
import YoSwitch from "@app/components/_ui/YoSwitch.vue";
import ApiLicenseService from "@/js/api/Bid/LicenseService";

export default {
  name: "Licenses",
  components: {YoSwitch, YoPagination, Accordion},
  mixins: [CommonMixin],
  computed: {
    ...mapGetters({
      fieldList: 'bid/fieldList',
    }),
    licenses() {
      return this.bid.principal.licenseList;
    },
    hasLicenses() {
      return this.licenses.length > 0;
    },
    totalPages() {
      return Math.ceil(this.licenses.length / this.pagination.itemsPerPage);
    },
    showPagination() {
      return this.totalPages > 1;
    },
    currentPageLicenses() {
      const start = this.pagination.itemsPerPage * (this.pagination.currentPage - 1);
      const end = start + this.pagination.itemsPerPage;
      return this.licenses.slice(start, end);
    },
    showLicenses() {
      return this.fieldList.fields.principal?.licenses?.included || false;
    },
  },
  data() {
    return {
      sectionName: 'licenses',
      pagination: {
        currentPage: 1,
        itemsPerPage: 5,
      }
    }
  },
  methods: {
    getDuration(license) {
      let dateStart = license.date_start;
      let dateEnd = license.date_end;
      let result = '';

      if (dateStart) {
        result += format(new Date(dateStart), 'dd.MM.yyyy') + ' - '
      }

      if (dateEnd) {
        result += format(new Date(dateEnd), 'dd.MM.yyyy');
      }

      return result;
    },
    updateLicense(license) {
      this.$loader.show();
      return ApiLicenseService.updateLicense(this.bid, license)
        .catch(e => {
          console.error(e);
          this.$toast.error('Произошла ошибка');
        })
        .finally(() => this.$loader.hide());
    }
  }
}
</script>

<template>
  <div class="content">
    <documents-filter @change="filterChange"/>
    <div v-if="isEmpty" class="alert alert-secondary mt-4">
      Не найдено ни одного документа
      <!--      <yo-button-->
      <!--        class="btn btn-sm mx-2"-->
      <!--        label="очистить фильтр"-->
      <!--        @click="filterClear"-->
      <!--      />-->
    </div>
    <div v-else class="mt-4">
      <div class="overflow-x-auto px-2">
        <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
          <thead>
          <tr>
            <th>Организация</th>
            <th>Документ</th>
            <th>Номер</th>
            <th>Дата</th>
            <th>Кем создан</th>
            <th>Сделка</th>
          </tr>
          </thead>
          <tbody>
          <tr v-for="(document, i) in documents">
            <td>{{ document.organizationShortName }}</td>
            <td>
              <span
                v-tooltip="'Скачать документ'"
                class="text-decoration-underline text-primary cursor-pointer"
                @click.prevent="download(document)"
              >
                {{ document.document }} №{{ document.number }} от {{ document.date | dateFormat }}
              </span>
            </td>
            <td>{{ document.number }}</td>
            <td>{{ document.date | dateFormat }}</td>
            <td>{{ document.creatorFio }}</td>
            <td>
              <router-link :to="{name:'crm-deal', params: {id: document.dealId}}" class="text-decoration-underline">
                {{ document.dealTitle }}
              </router-link>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-col sm:flex-row justify-space-between">
        <yo-pagination
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
          @input="pageChange"
        />
        <yo-number-items-per-page
          v-model="limit"
          @input="perPageChange"
        />
      </div>
    </div>
  </div>
</template>
<script>
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import _ from "lodash";
import CrmAccountingDocumentsService from "@/js/api/Documents/CrmAccountingDocumentsService";
import {dateTimeFilterAwesome, dateFormat} from "@/js/api/filters/filters";
import CrmDocumentService from "@/js/api/CRM/CrmDocumentService";
import DocumentsFilter from "@app/modules/Documents/DocumentsFilter.vue";


export default {
  name: "Documents",
  components: {DocumentsFilter, YoPagination, YoNumberItemsPerPage},
  filters: {
    dateTimeFilterAwesome,
    dateFormat
  },
  data() {
    return {
      filter: {},
      page: 1,
      limit: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      sort: {},
      loaded: false,
      documents: [],
      debounce: _.debounce(this.reload, 300, {trailing: true}),
    }
  },
  computed: {
    isEmpty() {
      return this.documents.length === 0 && this.loaded;
    }
  },
  async mounted() {
    await this.reload()
  },
  methods: {
    async reload() {
      this.$loader.show();
      this.loaded = false;
      const response = await CrmAccountingDocumentsService.list(this.filter, this.page, this.limit, this.sort);
      this.documents = response.items ?? [];
      this.page = response.currentPage ?? 1;
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage,
      };
      this.loaded = true;
      this.$loader.hide();
    },
    download(document) {
      CrmDocumentService.downloadAccountDocument(document.dealId, document);
    },
    filterChange(filter) {
      this.filter = {...this.filter, ...filter};
      this.debounce();
    },
    pageChange() {
      this.reload()
    },
    perPageChange(value) {
      this.page = 1
      this.reload()
    },
  },
}
</script>

<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'contacts'}">Клиенты</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div class="content-head">
        <h2 class="content-head_title">
          Список клиентов
        </h2>
        <div class="content-head_actions flex">
          <button
            @click="toggleFilter"
            class=" btn _outline-light _sm filter-open-button ms-2"
            :class="{'__open':showFilter, 'notification-bullet':!isCleanFilters}"
          >
            <svg-filter class="lucide w-4 h-4 mr-0"/>
          </button>
        </div>
      </div>

      <div
        :class="{__hide_filter:!showFilter}"
        class="row filter-block"
      >
        <div class="col-12">
          <filter-block
            :filter="filter"
            :resetSort="resetSort"
            :resetFilter="resetFilter"
            :isCleanSort="isCleanSort"
            :isCleanFilters="isCleanFilters"
            :statusAmount="statusAmount"
          />
        </div>
      </div>

      <div >
        <table class="table table-report max-md:table-adaptive">
          <thead>
          <tr>
            <th>Наименование</th>
            <th>ИНН/КПП</th>
            <th>Дата регистрации</th>
            <th>Адрес</th>
            <th>Количество выданных заявок</th>
            <th>Сумма заявок</th>
          </tr>
          </thead>
          <tbody v-if="lazyLoading || !loading">
          <router-link
            v-for="(entity) in items"
            :key="entity.id"
            :to="{name :'entity', params:{id:entity.id}}"
            class="navigation_item"
            tag="tr"
          >
            <td data-col-name="name">
              {{ entity.shortName }}
            </td>
            <td data-col-name="inn">
              {{ entity.inn }}/
              {{ entity.kpp }}
            </td>
            <td data-col-name="reg-date">
              {{ entity.regDate | dateFormatNotTime }}
            </td>
            <td data-col-name="address">
              {{ entity.address }}
            </td>
            <td data-col-name="bids-count">
              {{ entity.bidsCount }}
            </td>
            <td data-col-name="bids-sum">
              {{ entity.bidsSum | priceFormat }}
            </td>
          </router-link>
          </tbody>
        </table>
        <line-loader v-if="lazyLoading || loading"/>
        <template v-if="!loading && items.length === 0">
          <yo-table-result-not-found/>
        </template>
        <div
          v-if="items.length !== 0"
          class="flex flex-col sm:flex-row justify-space-between "
        >
          <div
            @click="lazyLoad"
            class="btn  another-load"
            :disabled="page === pagination.lastPage"
          >
            Показать еще
          </div>

          <yo-pagination
            v-model="page"
            :pageCount="pagination.lastPage"
          />
          <yo-number-items-per-page
            v-model="itemsPerPage"
          />
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import ApiEntityService from "@/js/api/EntityService";
import tableFilterMixin from "@app/mixins/table-filter";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import SvgFilter from "@app/components/svg/SvgFilter.vue";
import FilterBlock from "./EntityFilterBlock.vue";
import { priceFilter } from "@app/util/filters";
import { format, parseISO } from "date-fns";

export default {
  name: "Index",
  mixins: [tableFilterMixin],
  components: {
    LineLoader,
    YoPagination,
    YoTableResultNotFound,
    YoNumberItemsPerPage,
    SvgFilter,
    FilterBlock,
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    dateFormatNotTime(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy');
    },
  },
  data() {
    return {
      cacheName: 'entity-list',
      defaultSort: {
        order_by: 'id',
      },
      lazyLoading: false,
    }
  },
  watch: {
    'filter.inn'() {
      this.delayedSearchResult()
    },
    'filter.name'() {
      this.delayedSearchResult()
    },
    'filter.address'() {
      this.delayedSearchResult()
    },
  },
  async created() {
    this.blockWatcher = true;
    const localSort = JSON.parse(localStorage.getItem(`${ this.cacheName }.sort`));
    const itemsPerPage = JSON.parse(localStorage.getItem(`${ this.cacheName }.itemsPerPage`));

    this.sort = localSort ? {...localSort} : {...this.defaultSort};
    this.itemsPerPage = itemsPerPage ? itemsPerPage : this.defaultItemsPerPage;
    this.synchronizeQueryFilter();
    await this.loadItems()
    this.blockWatcher = false;
  },
  methods: {
    async loadItems() {
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      localStorage.setItem(this.cacheName + '.itemsPerPage', this.itemsPerPage);
      this.loading = true;
      const result = await ApiEntityService.all(
        {
          page: this.page,
          itemsPerPage: this.itemsPerPage,
          filter: this.filter,
          sort: this.sort,
        }
      );

      if (result) {
        if (!this.lazyLoading) {
          this.items = result.items
          this.statusAmount = result.statusAmount
        } else {
          this.items.push(...result.items)
          this.statusAmount.push(...result.statusAmount)
        }
        this.pagination = {
          total: result.total,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
      this.lazyLoading = false;
    },
  }
}
</script>

<style scoped>

</style>

export default {
  data() {
    return {
      items: [],
      statusAmount: [],
      agentsAmount: [],
      employees: [],
      showFilter: true,
      loading: false,
      sort: {},
      defaultSort: {
        order_by: 'created_at',
        direction: 'desc',
      },
      defaultFilter: {
        month: null,
        year: null,
        type: 'ALL',
      },
      filter: {},
      /** Параметры GET-запроса */
      urlQuery: {
        page: 1
      },
      page: 1,
      itemsPerPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      filter_delay: 500,
      /** Таймер для отложенного поиска */
      searchTimer: null,
      /** Флаг блокировки отслеживания изменений */
      filterConfiguration: false,
      blockWatcher: false,
      lazyLoading: true,
    };
  },
  computed: {
    /**
     * Установлена ли сортировка
     */
    isCleanSort() {
      return JSON.stringify(this.sort) === JSON.stringify(this.defaultSort);
    },
    /**
     * Установлен ли фильтр
     */
    isCleanFilters() {
      return JSON.stringify(this.filter) === JSON.stringify(this.defaultFilter);
    },
  },
  methods: {
    resetPage() {
      this.page = 1;
    },
    resetPageAndLoadItems() {
      this.page = 1;
      this.loadItems();
    },
    loadItems() {
    },
    /**
     * Синхронизация фильтра с параметрами запроса
     */
    synchronizeQueryFilter() {
      this.page = parseInt(this.$route.query.page) || 1;
    },
    async lazyLoad() {
      if (this.page >= this.pagination.lastPage) return;
      this.lazyLoading = true;
      this.page++;
    },
    async delayedSearchResult() {
      if (!this.blockWatcher && !this.filterConfiguration) {
        clearTimeout(this.searchTimer);
        this.searchTimer = setTimeout(
          () => {
            this.blockWatcher = false;
            this.resetPageAndLoadItems();
          },
          this.filter_delay
        );
      }
    },

    /**
     * Очистить фильтр
     */
    resetFilter() {
      this.filter = {...this.defaultFilter};
      sessionStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));
      sessionStorage.setItem(this.cacheName + '.itemsPerPage', 10);
    },

    /**
     * Очистить сортировку
     */
    resetSort() {
      this.sort = {...this.defaultSort};
      sessionStorage.setItem(this.cacheName + '.sort', JSON.stringify(this.sort));
      this.loadItems();
    },

    sortByKey(key) {
      if (this.sort.order_by === key) {
        this.sort.direction = this.sort.direction === 'asc' ? 'desc' : 'asc';
      } else {
        this.sort.order_by = key;
        this.sort.direction = 'desc';
      }
      this.loadItems()
      sessionStorage.setItem(this.cacheName + '.sort', JSON.stringify(this.sort));
    },
    getSortDirection(key) {
      if (this.sort.order_by === key) {
        return this.sort.direction;
      }
      return 'desc';
    },

    toggleFilter() {
      this.showFilter = !this.showFilter
    }
  },
  watch: {
    itemsPerPage() {
      if (!this.blockWatcher && !this.filterConfiguration) {
        this.page = 1;
        this.loadItems();
      }
    },
    page() {
      if (!this.blockWatcher && !this.filterConfiguration) {
        this.urlQuery.page = this.page;
        this.$router.push({name: this.$route.name, query: this.urlQuery});
      }
    },
    '$route'() {
      this.blockWatcher = true;
      this.filterConfiguration = true;
      this.synchronizeQueryFilter();
      this.blockWatcher = false;
      this.filterConfiguration = false;
      this.loadItems();
    }
  },
}

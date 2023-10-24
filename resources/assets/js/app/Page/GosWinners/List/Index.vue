<template>
  <div class="content">

    <div>

      <div class="row">
        <div class="col-12">
          <user-filter-block
            :filter="filter"
            :roles="roles"
          />
        </div>
      </div>
      <div>

        <div
          v-for="(winner, key) in items"
          :key="key"
          class="box p-5 mb-6 relative"
        >
          <div class="flex flex-wrap">
            <div class="flex flex-col md:mr-20">
              <div class="truncate principal-name text-gray-700">
                Победитель
              </div>
              <div class="truncate principal-name">
                {{ winner.data.winner_name }}
              </div>
              <div class="nowrap flex items-center">
                <div class="nowrap flex items-center text-xs text-gray-500">
                  (ИНН {{ winner.winner_inn }})
                </div>

                <svg-clipboard
                  @click.prevent
                  v-tooltip="{content:'Скопировать'}"
                  v-clipboard="() => winner.winner_name + '(ИНН ' + winner.winner_inn + ')'"
                  v-clipboard:success="()=>{$toast.success('Клиент скопирован')}"
                  height="14"
                  width="14"
                  class="text-gray-500 ml-2 hidden sm:block cursor-pointer"
                />

              </div>
            </div>

            <div class="flex flex-wrap mt-3 md:mt-0 gap-4 md:gap-10 ">
              <div>
                <label class="text-gray-500">
                  Сумма
                </label>
                <div class=" text-lg">
                  {{ winner.sum | priceFormat }}
                </div>
              </div>

              <div>
                <label class="text-gray-500">
                  НМЦК
                </label>
                <div class=" text-lg">
                  {{ winner.data.maxprice | priceFormat }}
                </div>
              </div>

              <div>
                <label class="text-gray-500">
                  ОКПД2
                </label>
                <div class=" text-lg">
                  {{ winner.data.mainokpd2 }}
                </div>
              </div>

              <div>
                <label class="text-gray-500">
                  Регион
                </label>
                <div class=" text-lg">
                  {{ winner.data.region ? winner.data.region.name : '-' }}
                </div>
              </div>

            </div>

          </div>

          <div class="flex flex-wrap gap-2 mt-4">
            <div class="tag tag-sm tag_bg-primary">
              {{ winner.bidding_law }} ФЗ
            </div>
            <div class="nowrap flex items-center cursor-pointer">
              <img src="@/images/emblem_gold.svg" height="24" class="mr-2">
              <a :href="winner.data.href" class="text-inherit" target="_blank">
                {{ winner.data.notificationNumber }}
              </a>

              <svg-clipboard
                @click.prevent
                v-tooltip="{content:'Скопировать номер закупки'}"
                v-clipboard="() =>  winner.data.notificationNumber"
                v-clipboard:success="()=>{$toast.success('Номер закупки скопирован')}"
                height="16"
                class="text-gray-500 ml-2 hidden sm:inline-block cursor-pointer"
              />

            </div>
          </div>

          <div class="border-t-2 flex flex-col mt-4 pt-4">
            <div class="flex flex-col">
              <div class="truncate text-gray-500">
                Заказчик
              </div>
              <div class="truncate principal-name text-lg">

                {{ winner.data.customer ? winner.data.customer.shortName : winner.data.customer }}
              </div>
              <div class="nowrap flex items-center">
                <div class="nowrap flex items-center text-xs text-gray-500">
                  (ИНН {{ winner.customer_inn }})
                </div>

                <svg-clipboard
                  @click.prevent
                  v-tooltip="{content:'Скопировать'}"
                  v-clipboard="() => winner.winner_name + '(ИНН ' + winner.winner_inn + ')'"
                  v-clipboard:success="()=>{$toast.success('Клиент скопирован')}"
                  height="14"
                  width="14"
                  class="text-gray-500 ml-2 hidden sm:block cursor-pointer"
                />

              </div>
            </div>
            <div class="truncate text-gray-500 mt-3">
              Объект закупки
            </div>
            {{ winner.data.purchaseObjectInfo }}
          </div>

          <button class="btn btn-primary">
            <svg-circle-plus class="lucide w-4 h-4 mr-2"/>
            Создать
          </button>
        </div>

        <template v-if="loading">
          <line-loader/>
        </template>
        <template v-if="!loading && items.length === 0">
          <yo-table-result-not-found/>
        </template>
      </div>
      <yo-pagination
        v-if="items.length !== 0"
        v-model="page"
        :pageCount="pagination.lastPage"
      />
    </div>
  </div>
</template>

<script>
import { phoneFilter, priceFilter } from "@app/util/filters";
import { parseISO, format } from 'date-fns'
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";
import SvgUserX from "@app/components/svg/SvgUserX.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import UserFilterBlock from "./UserFilterBlock.vue";
import YoTableResultNotFound from "@app/components/_ui/YoTable/YoTableResultNotFound.vue";
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import tableFilterMixin from "@app/mixins/table-filter";
import ApiPermissionService from "@/js/api/PermissionService";
import SvgMail from "@app/components/svg/SvgMail.vue";
import SvgPhone from "@app/components/svg/SvgPhone.vue";
import ApiWinnersService from "@/js/api/WinnersService";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";

export default {
  name: 'Index',
  components: {
    SvgCirclePlus,
    SvgPhone,
    SvgMail,
    SvgClipboard, YoPagination, YoTableResultNotFound, UserFilterBlock, SvgUserPlus, SvgUserX, LineLoader
  },
  mixins: [tableFilterMixin],

  data() {
    return {
      filter: {
        email: null,
        name: null,
        hideBlock: false,
        roles: [],
        types: [],
      },
      cacheName: 'users-list',
      roles: []
    }
  },
  filters: {
    priceFormat(v) {
      return priceFilter(v)
    },
    phoneFormat(v) {
      return phoneFilter(v)
    },
    dateFormat(v) {
      if (!v) return ''
      return format(parseISO(v), 'dd.MM.yyyy HH:mm');
    },
  },
  async created() {
    this.blockWatcher = true;

    /*const localFilter = JSON.parse(localStorage.getItem(this.cacheName + '.filter'));
    const localSort = JSON.parse(localStorage.getItem(this.cacheName + '.sort'));

    this.filter.email = localFilter?.email || this.filter.email;
    this.filter.name = localFilter?.name || this.filter.name;
    this.filter.hideBlock = localFilter?.hideBlock || this.filter.hideBlock;
    this.filter.roles = localFilter?.roles || this.filter.roles;
    this.filter.types = localFilter?.types || this.filter.types;

    this.sort = localSort ? {...localSort} : {...this.defaultSort};

    this.synchronizeQueryFilter();*/
    await this.loadItems()
    this.blockWatcher = false;
  },
  methods: {
    async loadItems() {
      this.$loader.show();
      localStorage.setItem(this.cacheName + '.filter', JSON.stringify(this.filter));

      const result = await ApiWinnersService.getList({
        page: this.page,
        itemsPerPage: this.itemsPerPage,
        filter: this.filter,
        sort: this.sort,
      })
      if (result) {
        this.items = result.items;
        this.pagination = {
          total: result.total,
          itemsPerPage: result.itemsPerPage,
          lastPage: result.lastPage,
        };
      }
      this.loading = false;
      this.$loader.hide();
    },


  },

  watch: {
    itemsPerPage() {
      this.resetPageAndLoadItems();
    },
    page() {
      this.loadItems();
    },
    'filter.fio'() {
      this.delayedSearchResult()
    },
  }
};
</script>


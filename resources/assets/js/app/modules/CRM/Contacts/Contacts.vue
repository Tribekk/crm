<template>
  <div class="content">
    <div class="flex justify-space-between mb-4">
      <div>
        <h1 class="inline-block vertical-align-middle">Мои контакты</h1>
      </div>
      <div v-if="$store.getters['user/hasPermission']('company.write')" class="text-right">
        <button
          class="btn btn-sm btn-primary"
          @click="create"
        >
          Добавить контакт
        </button>
      </div>
    </div>
    <div class="row form-group items-center my-4">
      <div class="col-6">
        <div class="flex justify-space-between items-center">
          <input
            v-model="filter.search"
            autocomplete="off"
            class="form-control w-full box _md_small mr-2"
            placeholder="Быстрый поиск по наименованию компании, ИНН, номеру телефона, email, ФИО"
            type="text"
            @input="debounced"
          >
          <button
            :disabled="!filter.search"
            class="btn btn-sm mr-4"
            @click="searchFilterClear"
          >
            Очистить
          </button>
        </div>
      </div>
    </div>
    <div class="py-4 pr-2 mt-6">
      <div class="overflow-x-auto px-2">
        <table class="table table-report table-agents max-md:table-adaptive sm:mt-2">
          <thead>
          <tr>
            <th-sort :sort="sort" @sort="onSort" name="fio" label="ФИО" />
            <th-sort :sort="sort" @sort="onSort" name="phone" label="Телефон" />
            <th-sort :sort="sort" @sort="onSort" name="email" label="Email" />
            <th-sort :sort="sort" @sort="onSort" name="short_name" label="Компания" />
            <th-sort :sort="sort" @sort="onSort" name="inn" label="ИНН" />
          </tr>
          </thead>
          <tbody>
          <tr v-for="(contact) in contacts" class="cursor-pointer" @click="show(contact)">
            <td>
              {{ contact.fio }}
            </td>
            <td>
              {{ contact.phone }}
              <i
                v-if="!!contact.phone"
                v-clipboard="() => contact.phone"
                v-clipboard:success="()=>{$toast.success('Телефон скопирован')}"
                v-tooltip="{content:'Скопировать телефон'}"
                class="pi pi-copy text-gray-400 cursor-pointer"
                @click.prevent
              />
            </td>
            <td>
              <a v-if="!!contact.email" target="_blank" :href="`mailto:${contact.email}`">
                {{ contact.email }}
              </a>
              <i
                v-if="!!contact.email"
                v-clipboard="() => contact.email"
                v-clipboard:success="()=>{$toast.success('Email скопирован')}"
                v-tooltip="{content:'Скопировать email'}"
                class="pi pi-copy text-gray-400 cursor-pointer"
                @click.prevent
              />
            </td>
            <td>
              {{ contact.entity.short_name }}
            </td>
            <td>
              <div v-if="contact.entity.inn" class="text-sm text-gray-400 mt-2">
                {{ contact.entity.inn }}
                <i
                  v-if="contact.entity.inn"
                  v-clipboard="() => contact.entity.inn"
                  v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                  v-tooltip="{content:'Скопировать ИНН'}"
                  class="pi pi-copy text-gray-400 cursor-pointer"
                  @click.prevent
                />
              </div>
            </td>
          </tr>
          </tbody>
        </table>
      </div>
      <div class="flex flex-col sm:flex-row justify-space-between mb-2">
        <yo-pagination
          v-model="page"
          :pageCount="pagination.lastPage"
          class="intro-y"
          @input="pageChange"
        />
        <yo-number-items-per-page
          v-model="perPage"
          @input="perPageChange"
        />
      </div>
    </div>
  </div>
</template>
<script>
import _ from 'lodash';
import YoPagination from "@app/components/_ui/YoPagination/YoPagination.vue";
import YoNumberItemsPerPage from "@app/components/_ui/YoPagination/YoNumberItemsPerPage.vue";
import {integerStorage, objectStorage, remember} from "@/js/api/utils/storage";
import ThSort from "@/js/api/components/Table/ThSort.vue";
import ApiContactService from "@/js/api/ContactService";

export default {
  name: "Contacts",
  data() {
    return {
      contacts: [],
      filter: {
        search: null,
      },
      sort: {
        direction: 'asc',
        column: 'fio',
      },
      page: 1,
      perPage: 10,
      defaultItemsPerPage: 10,
      pagination: {
        total: 0,
        lastPage: 0
      },
      debounced: _.debounce(this.loadContacts, 150, {trailing: true}),
    };
  },
  components: {
    ThSort,
    YoNumberItemsPerPage,
    YoPagination,
  },
  async mounted() {
    this.page = integerStorage('crm.contacts.page', this.page)
    this.perPage = integerStorage('crm.contacts.perPage', this.perPage)
    this.sort = objectStorage('crm.contacts.sort', this.sort)
    this.filter = objectStorage('crm.contacts.filter', this.filter)
    await this.loadContacts()
  },
  methods: {
    async loadContacts() {
      this.$loader.show();
      const response = await ApiContactService.getByCriteria(
        this.filter,
        this.sort,
        this.page,
        this.perPage
      )
      this.contacts = response.items ?? [];
      this.pagination = {
        total: response.total,
        lastPage: response.lastPage
      };
      this.$loader.hide();
      if (this.page > this.pagination.lastPage) {
        this.page = 1
        remember('crm.contacts.page', this.page)
        await this.loadContacts()
      }
    },
    show(contact) {
      this.$router.push({name: 'contact', params: {id: contact.id} })
    },
    create() {
      this.$router.push({name: 'create-contact'})
    },
    pageChange(value) {
      this.debounced();
      remember('crm.contacts.page', value);
    },
    perPageChange(value) {
      this.page = 1
      this.debounced()
      remember('crm.contacts.perPage', value)
      remember('crm.contacts.page', this.page)
    },
    searchFilterChange() {
      remember('crm.contacts.page', this.page)
      this.debounced()
    },
    searchFilterClear() {
      this.filter = {search: null}
      this.debounced()
    },
    onSort(column, direction) {
      this.sort = { column, direction };
      this.debounced()
    },
  },
}
</script>

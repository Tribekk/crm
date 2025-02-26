<template>
  <div class="list-filter">
    <div class="row form-group items-center mb-4">
      <div class="col-4">
        <div class="flex justify-space-between items-center">
          <input
            v-model="filter.search"
            autocomplete="off"
            class="form-control w-full box mr-2"
            placeholder="Поиск по наименованию, сделке, клиенту или заказчику"
            type="text"
          >
        </div>
      </div>
      <div class="col-8">
        <div class="flex items-center justify-end flex-wrap gap-3">
          <v-dropdown>
            <div :class="{'_active-filter': filter.organizations.length > 0}" class="filter-button filter-tag">
              Исполнитель <i class="pi pi-angle-down ml-2"/>
            </div>
            <template #popper>
              <div class="dropdown-menu">
                <div class="dropdown-content">
                  <div class="property-list">
                    <div v-for="organization in organizations" :key="organization.id" class="form-group mt-2">
                      <input :id="organization.id" v-model="filter.organizations" :value="organization.id" type="checkbox">
                      <label :for="organization.id">{{ organization.shortName }}</label>
                    </div>
                  </div>
                </div>
              </div>
            </template>
          </v-dropdown>
          <date-range
            v-model="filter.date"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            position-from="right"
            position-to="right"
            :style="{'max-width':'300px'}"
          />
        </div>
      </div>
      <div class="col-12 text-right">
        <div v-if="isBlank" class="btn btn-secondary btn-sm" @click="clear">
          Очистить фильтр
        </div>
      </div>
    </div>
  </div>
</template>
<script>


import DateRange from "@app/components/_ui/DateRange.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";

export default {
  name: "DocumentsFilter",
  components: {DateRange},
  data() {
    return {
      filter: {
        search: null,
        date: {from: null, to: null},
        organizations: [],
      },
      organizations: [],
    }
  },
  computed: {
    isBlank() {
      return !!this.filter.search
        || !!this.filter.date.from
        || !!this.filter.date.to
        || this.filter.organizations.length !== 0;
    }
  },
  async mounted() {
    await this.loadOrganizations();
    if (!!localStorage.getItem('documents.filter')) {
      this.filter = {
        ...this.filter,
        ...JSON.parse(localStorage.getItem('documents.filter'))
      }
    }
  },
  methods: {
    async loadOrganizations() {
      await ApiOrganizationService.all().then(list => this.organizations = list)
    },
    clear() {
      this.filter = {
        search: null,
        date: {from: null, to: null},
        organizations: [],
      }
    },
  },
  watch: {
    filter: {
      deep: true,
      handler() {
        this.$emit('change', this.filter);
        localStorage.setItem('documents.filter', JSON.stringify(this.filter));
      }
    }
  },
}
</script>

<template>
  <div>
    <div class="px-4 pt-4 grid grid-cols-3 gap-2 items-start">
      <div v-if="label" class="col-span-1 text-gray-400 flex items-center">{{ label }} *</div>
      <div :class="{'col-span-2':label,'col-span-3':!label}">
        <inn-input v-model="inn" @input="onInput" :disabled="disabled" :placeholder="placeholder"/>
      </div>
      <div class="col-span-3 text-right mb-2">
        <button v-if="(!!company && !!company.inn) || inn" @click="refresh" class="btn btn-sm btn-link p-0">
          обновить из ЕГРЮЛ
        </button>
      </div>
    </div>
    <template v-if="!disabled && loaded">
      <div v-if="!company" class="alert alert-warning">
        Не найдено компаний с ИНН {{ this.inn }}
      </div>
      <company-alert v-else-if="companies.length === 1" v-model="company" />
      <div v-else-if="companies.length > 1">
        <div class="px-4 pt-4 grid grid-cols-3 gap-2 items-start">
          <div class="col-span-1 text-gray-400 flex items-center">ОГРН *</div>
          <div class="col-span-2 text-right">
            <yo-select
              v-model="selectedOgrn"
              :list="companies"
              class="col-span-2"
              option-key="ogrn"
              value-key="ogrn"
              @input="onSelect"
            />
          </div>
        </div>
        <company-alert v-if="company" v-model="company" class="mt-2"/>
      </div>
    </template>
  </div>
</template>

<script>
import _ from "lodash";
import {isIp, isUl} from "@app/util/helper";
import YoSelect from "@/js/api/components/YoSelect.vue";
import CompanyAlert from "@app/components/InnSearch/CompanyAlert.vue";

export default {
  name: "CompanySearch",
  components: {CompanyAlert, YoSelect},
  props: {
    value: {
      type: String|null,
      required: true,
    },
    autoLoad: {
      type: Boolean,
      default: false,
    },
    disabled: {
      type: Boolean,
      default: false,
    },
    label: {
      type: [String, null],
      default: 'ИНН'
    },
    placeholder: {
      type: [String, null],
      default: null
    },
  },
  mounted() {
    this.inn = this.value;
  },
  data() {
    return {
      inn: null,
      loaded: false,
      companies: [],
      company: null,
      selectedOgrn: null,
      debounce: _.debounce(this.search, 500, {trailing: true}),
    }
  },
  methods: {
    onInput() {
      this.debounce();
    },
    refresh() {
      this.loaded = false;
      if (!(this.company?.inn ?? null) && !this.inn) {
        this.$toast.error('Невалидный ИНН и ОГРН');
        return;
      }
      this.$loader.show()
      const search = !!this.company
        ? (this.company.ogrn ? this.company.ogrn : this.company.inn)
        : this.inn;
      this.$server.get(`/company/egrul/${search}`).then(response => {
        if (!response.data.data) {
          this.$toast.error(
            this.company.ogrn
              ? `Не найдено компании по указанному ОГРН: ${search}`
              : `Не найдено компании по указанному ИНН: ${search}`
          );
        }
        this.company = {
          ...this.company,
          ...response.data.data,
          source: this.company?.source ?? response.data.data.source
        }
        this.$emit('input', this.company)
        this.loaded = true;
        this.$toast.success('Данные обновлены');
      }).finally(() => this.$loader.hide());
    },
    search() {
      this.loaded = false;
      this.companies = [];
      this.company = null;
      this.selectedOgrn = null;
      if (!this.inn || (!isIp(this.inn) && !isUl(this.inn))) {
        return;
      }
      this.$loader.show()
      this.$server.get('/company/search/' + this.inn).then(response => {
        this.companies = response.data.data;
        this.company = this.companies.length > 0 ? this.companies[0] : null;
        this.selectedOgrn = this.company ? this.company.ogrn : null;
        this.loaded = true;
        this.$emit('input', this.company)
      }).finally(() => this.$loader.hide());
    },
    onSelect(ogrn) {
      this.company = this.companies.find(item => item.ogrn === ogrn)
      this.$emit('input', this.company)
    },
  },
  watch: {
    value() {
      this.inn = this.value;
      debugger
      if (this.autoLoad) {
        this.onInput()
      }
    },
  }
}
</script>


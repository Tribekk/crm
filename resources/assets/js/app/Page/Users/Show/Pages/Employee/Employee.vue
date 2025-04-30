<template>
  <div>
    <div class="box p-5 mt-5">
      <div class="w-100">
        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label for="position">Дата приема на работу</label>
              <div>
                <Calendar v-model="user.dateEmployment" dateFormat="dd.mm.yy" @date-select="changeDateEmployment($event)"/>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="position">Дата увольнения</label>
              <div>
                <Calendar v-model="user.dateDismissal" dateFormat="dd.mm.yy" @date-select="changeDateDismissal($event)"/>
              </div>
            </div>
          </div>
          <div class="col-12 mt-4">
            <div class="form-group">
              <label for="position">Расчет заработной платы</label>
              <div class="flex gap-4 items-center">
                <yo-checkbox
                  v-model="user.hasSalary"
                  class="mt-2"
                  label="Фиксированный оклад"
                />
                <yo-checkbox
                  v-model="user.isSeniority"
                  class="mt-2"
                  label="Выслуга"
                />
              </div>
            </div>
          </div>
          <div class="col-12 mt-5 text-right text-sm text-gray-400">
            Начальный баланс: {{ user.balance | priceFilter }}
          </div>
        </div>
      </div>
    </div>
    <div class="box p-5 mt-5">
      <div class="w-100">
        <div class="row">
          <div class="col-12 col-md-4">
            <div class="form-group">
              <label for="position">Отдел</label>
              <yo-select
                v-model="user.departmentId"
                :list="departments"
              />
              <div v-if="selectedDepartment" class="text-gray-400 text-right text-sm">
                Руководитель отдела: {{ selectedDepartment.leader_fio ?? 'не назначен' }}
              </div>
            </div>
          </div>
          <div class="col-12 col-md-4">
            <div class="form-group">
              <label for="position">Должность</label>
              <yo-select
                v-model="user.positionId"
                :list="positions"
              />
            </div>
          </div>
          <div v-if="isAnalyst && curators.length !== 0" class="col-12 col-md-4">
            <div class="form-group">
              <label for="position">Куратор</label>
              <yo-select
                v-model="user.curatorId"
                :list="curators"
                option-key="fio"
                value-key="id"
              />
            </div>
          </div>
          <div v-if="isEditable" class="flex gap-2 mt-6">
            <button v-if="selectedDepartment && selectedDepartment.leader_user_id !== user.id" class="btn btn-warning"
                    @click="setLeader">
              <i class="pi pi-star-fill mr-2"/>
              Назначить руководителем отдела
            </button>
          </div>
        </div>
      </div>
    </div>
    <div v-if="isEditable" class="flex gap-2 mt-4 justify-end">
      <button class="btn btn-primary" @click="save">Сохранить</button>
      <button class="btn" @click="reset">Отмена</button>
    </div>
    <div class="box p-5 mt-5">
      <div class="w-100">
        <div class="row">
          <div class="col-12">
            <div class="form-group">
              <label for="position">Месячная норма</label>
            </div>
          </div>
        </div>
      </div>
      <div class="mt-4">
        <button
          v-for="year in productionRatesYears"
          :class="{'btn-primary': currentYear===year, 'btn-secondary': currentYear!==year}"
          class="btn btn-sm mr-2"
          @click="currentYear = year"
        >
          {{ year }}
        </button>
        <button class="btn btn-sm btn-outline-primary" @click="addYear">
          +
        </button>
      </div>
      <div v-if="!productionRatesByYearIsEmpty" class="mt-4 row">
        <div v-for="month in months" class="col-12 col-md-2 mt-2">
          <div class="form-group">
            <label for="lastName">{{ month.title }}</label>
            <input
              v-model="productionRatesByYear[month.id].value"
              v-mask="['###']"
              class="form-control form-control-sm"
              type="text"
              @change="onChangeProductionRate(month.id)"
            />
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>

import YoSelect from "@/js/api/components/YoSelect.vue";
import {mapMutations} from "vuex";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import ApiPositionService from "@/js/api/Directories/PositionService";
import ApiUserService from "@/js/api/UserService";
import {priceFilter} from "@/js/api/filters/filters";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import moment from "moment/moment";
import {MonthsEnum} from "@/js/api/Enums/EnumList";
import _ from "lodash";
import {mask} from "vue-the-mask";

export default {
  name: "Employee",
  components: {YoSelect, YoDatePicker},
  props: ['user'],
  directives: {
    mask,
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['user.write'])
    },
    departments() {
      return this.rawDepartments.map(item => ({label: item.title, value: item.id}))
    },
    selectedDepartment() {
      return this.rawDepartments.find(item => item.id === this.user.departmentId)
    },
    positions() {
      return this.rawPositions.map(item => ({label: item.title, value: item.id}))
    },
    isAnalyst() {
      const position = this.rawPositions.find(item => item.id === this.user.positionId)
      return position && (position.isAnalyst || position.isAnalystBo)
    },
    productionRatesByYear() {
      return _.keyBy(this.productionRates.filter(i => i.year === this.currentYear), 'month')
    },
    productionRatesByYearIsEmpty() {
      return Object.values(this.productionRatesByYear).length === 0
    },
  },
  filters: {
    priceFilter,
  },
  data() {
    return {
      originUser: {},
      rawDepartments: [],
      rawPositions: [],
      curators: [],
      productionRates: [],
      productionRatesYears: [],
      currentYear: moment(new Date()).year(),
      months: Object.values(MonthsEnum)
    }
  },
  created() {
    this.originUser = {...this.user};
    this.loadDepartments()
    this.loadPositions()
    this.loadCurators()
    this.loadProductionRates()
  },
  methods: {
    ...mapMutations({
      setDepartmentId: 'user/setDepartmentId'
    }),
    loadDepartments() {
      return ApiDepartmentService.getDepartments().then(list => this.rawDepartments = list)
    },
    loadPositions() {
      return ApiPositionService.getPositions().then(list => this.rawPositions = list)
    },
    loadCurators() {
      if (!this.user.departmentId) return
      return ApiUserService.getCuratorUsers().then(list => this.curators = (list ?? []))
    },
    async loadProductionRates() {
      this.productionRates = await ApiUserService.getUserProductionRates(this.user.id) ?? []
      this.productionRatesYears = [...new Set(this.productionRates.map(i => i.year))]
    },
    changeDateEmployment(date) {
      if (date) {
        this.user.dateEmployment = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
      }
    },
    changeDateDismissal(date) {
      if (date) {
        this.user.dateDismissal = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
      }
    },
    async setLeader() {
      this.$loader.show()
      await ApiDepartmentService.setDepartmentLeader(this.user.departmentId, this.user.id)
      await this.loadDepartments();
      this.$loader.hide()
    },
    async addYear() {
      const year = Math.max(...this.productionRatesYears) + 1;
      this.$loader.show()
      this.productionRates = await ApiUserService.addYearUserProductionRate(this.user.id, year);
      this.productionRatesYears = [...new Set(this.productionRates.map(i => i.year))]
      this.$loader.hide()
    },
    onChangeProductionRate(month) {
      ApiUserService.updateProductionRate(this.user.id, {
        id: this.productionRatesByYear[month].id,
        value: this.productionRatesByYear[month].value
      });
    },
    async save() {
      this.$loader.show()
      try {
        const result = await ApiUserService.update(this.user.id, this.user);
        if (result) {
          this.$toast.success('Изменения сохранены');
        }
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide()
    },
    reset() {
      this.user = {...this.originUser};
    },
  },
  watch: {
    'user.id': function () {
      this.loadProductionRates()
    },
  }
}
</script>


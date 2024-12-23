<template>
  <div class="w-100">
    <div class="row">
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="position">Отдел</label>
          <yo-select
            v-model="value.departmentId"
            :list="departments"
          />
          <div v-if="selectedDepartment" class="text-gray-400 text-right text-sm">
            Руководитель отдела: {{ selectedDepartment.leader_fio ?? 'не назначен' }}
          </div>
        </div>
      </div>
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="position">Дата приема на работу</label>
          <div>
            <Calendar v-model="value.dateEmployment" dateFormat="dd.mm.yy" @date-select="changeDate($event)" />
          </div>
        </div>
      </div>
      <div class="col-12 mt-5">
        <div class="form-group">
          <label for="position">Надбавки</label>
          <yo-checkbox
            v-model="value.isSeniority"
            class="mt-2"
            v-tooltip="{content:'Выслуга'}"
            label="Выслуга"
          />
        </div>
      </div>
      <div class="col-12 mt-5 text-right text-sm text-gray-400">
        Начальный баланс: {{ value.balance | priceFilter }}
      </div>
      <div v-if="isEditable" class="flex gap-2 mt-4">
        <button v-if="selectedDepartment && selectedDepartment.leader_user_id !== this.value.id" @click="setLeader"
                class="btn btn-warning">
          <i class="pi pi-star-fill mr-2"/>
          Назначить руководителем отдела
        </button>
      </div>
    </div>
  </div>
</template>
<script>
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {mapMutations} from "vuex";
import {priceFilter} from "@app/util/filters";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: "DepartmentInfo",
  components: {YoDatePicker, YoSelect},
  props: {
    value: {
      required: true
    }
  },
  filters: {
    priceFilter,
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
    departments() {
      return this.rawDepartments.map(item => ({label: item.title, value: item.id}))
    },
    selectedDepartment() {
      return this.rawDepartments.find(item => item.id === this.value.departmentId)
    },
  },
  data() {
    return {
      rawDepartments: [],
    }
  },
  created() {
    this.loadDepartments()
  },
  methods: {
    ...mapMutations({
      setDepartmentId: 'user/setDepartmentId'
    }),
    loadDepartments() {
      return ApiDepartmentService.getDepartments().then(list => this.rawDepartments = list)
    },
    changeDate(date) {
      if (date) {
        this.value.dateEmployment = new Date(date.getTime() - date.getTimezoneOffset() * 60000);
      }
      console.log(this.value.dateEmployment);
    },
    async setLeader() {
      this.$loader.show();
      await ApiDepartmentService.setDepartmentLeader(this.value.departmentId, this.value.id)
      await this.loadDepartments();
      this.$loader.hide();
    }
  },
}
</script>

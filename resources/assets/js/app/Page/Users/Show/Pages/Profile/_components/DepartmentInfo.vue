<template>
  <div class="w-100">
    <div class="row">
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="position">Отдел</label>
          <yo-select
            v-model="departmentId"
            :list="departments"
          />
        </div>
      </div>
      <div v-if="isEditable" class="flex gap-2 mt-4">
        <button @click="save" class="btn btn-primary">Сохранить</button>
        <button
          v-if="shouldDisplayResetButton"
          @click="reset"
          class="btn">
          Отмена
        </button>
      </div>
    </div>
  </div>
</template>
<script>
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import ApiUserService from "@/js/api/UserService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {mapGetters, mapMutations} from "vuex";

export default {
  name: "DepartmentInfo",
  components: {YoSelect},
  computed: {
    ...mapGetters({
      'userId': 'user/id',
      'currentDepartmentId': 'user/departmentId',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
    departments() {
      return this.rawDepartments.map(item => ({label: item.title, value: item.id}))
    },
    shouldDisplayResetButton() {
      return this.currentDepartmentId !== this.departmentId
    },
  },
  data() {
    return {
      rawDepartments: [],
      departmentId: null,
    }
  },
  created() {
    this.loadDepartments()

    this.departmentId = this.currentDepartmentId
  },
  methods: {
    ...mapMutations({
      setDepartmentId: 'user/setDepartmentId'
    }),
    loadDepartments() {
      return ApiDepartmentService.getDepartments().then(list => this.rawDepartments = list)
    },
    save() {
      return ApiUserService.attachToDepartment(this.userId, this.departmentId).then(() => {
        this.setDepartmentId(this.departmentId)
        this.$toast.success('Успешно')
      })
    },
    reset() {
      this.departmentId = this.currentDepartmentId
    }
  },
}
</script>

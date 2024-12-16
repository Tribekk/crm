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
          <div v-if="selectedDepartment" class="text-gray-400 text-right text-sm">
            Руководитель отдела: {{ selectedDepartment.leader_fio ?? 'не назначен' }}
          </div>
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
        <button v-if="selectedDepartment && selectedDepartment.leader_user_id !== this.user.id" @click="setLeader" class="btn btn-warning">
          <i class="pi pi-star-fill mr-2" />
          Назначить руководителем отдела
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
  props: {
    user: {
      required: true
    }
  },
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['users.update'])
    },
    departments() {
      return this.rawDepartments.map(item => ({label: item.title, value: item.id}))
    },
    selectedDepartment() {
      return this.rawDepartments.find(item => item.id === this.departmentId)
    },
    shouldDisplayResetButton() {
      return this.user.departmentId !== this.departmentId;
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
    this.departmentId = this.user.departmentId;
  },
  methods: {
    ...mapMutations({
      setDepartmentId: 'user/setDepartmentId'
    }),
    loadDepartments() {
      return ApiDepartmentService.getDepartments().then(list => this.rawDepartments = list)
    },
    save() {
      return ApiUserService.attachToDepartment(this.user.id, this.departmentId).then(() => {
        this.setDepartmentId(this.departmentId);
        this.$toast.success('Успешно');
        this.$emit('update', { ...this.user, departmentId: this.departmentId });
      })
    },
    reset() {
      this.departmentId = this.user.departmentId;
    },
    async setLeader() {
      this.$loader.show();
      await ApiDepartmentService.setDepartmentLeader(this.departmentId, this.user.id)
      await this.loadDepartments();
      this.$loader.hide();
    }
  },
}
</script>

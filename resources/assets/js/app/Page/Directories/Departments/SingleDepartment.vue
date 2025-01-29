<template>
  <modal ref="singleDepartment">
    <template v-slot:title>
      {{ department.id ? `Редактирование отдела "${department.title}"` : 'Создание нового отдела' }}
    </template>
    <template v-slot:body>
      <div class="row form-group">
        <div class="col-12 mt-4">
          <yo-input v-model="department.title" label="Наименование отдела"/>
        </div>
        <div v-if="curators.length !== 0" class="col-12 mt-4">
          <label>Кураторы отдела</label>
          <yo-multi-select
            v-model="department.curators"
            :multiple="true"
            :options="curators"
            option-key="fio"
            placeholder="Выберите одно или несколько значений"
            value-key="id"
          />
        </div>
        <div v-if="leaders.length !== 0" class="col-12 mt-4">
          <label>Руководитель отдела</label>
          <yo-select
            v-model="department.leader_user_id"
            :list="leaders"
            class="flex-1"
            option-key="fio"
            value-key="id"
          />
        </div>
        <div class="col-6 mt-4">
          <yo-checkbox
            v-model="department.is_managers"
            label="Менеджеры"
          />
        </div>
        <div class="col-6 mt-4">
          <yo-checkbox
            v-model="department.is_analysts"
            label="Аналитический отдел"
          />
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button class="btn _sm _primary" @click="hide">Отменить</button>
      <button :disabled="!department.title" class="btn _sm btn-primary ml-2" @click="save">
        {{ department.id ? 'Сохранить' : 'Создать' }}
      </button>
    </template>
  </modal>
</template>
<script>

import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import ApiUserService from "@/js/api/UserService";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoMultiSelect from "@app/components/_ui/YoMultiSelect.vue";

export default {
  name: "SingleDepartment",
  props: {
    department: {
      type: Object,
      required: true
    }
  },
  data() {
    return {
      leaders: [],
      curators: [],
    }
  },
  components: {YoMultiSelect, YoSelect, Modal},
  computed: {},
  methods: {
    async loadUsers() {
      if (!this.department.id) return
      const users = await ApiUserService.getUsersByDepartment(this.department.id) ?? [];
      this.curators = Object.values(users);
      this.leaders = Object.values(users);
      this.leaders.unshift({
        fio: 'Нет руководителя',
        id: null
      })
    },
    show() {
      this.$refs.singleDepartment.show();
    },
    hide() {
      this.$refs.singleDepartment.hide();
    },
    save() {
      if (this.department.id) {
        ApiDepartmentService.updateDepartment(this.department.id, {
          title: this.department.title,
          leaderId: this.department.leader_user_id,
          curators: this.department.curators,
          isManagers: this.department.is_managers,
          isAnalysts: this.department.is_analysts,
        }).then(() => this.$emit('update')).finally(() => this.hide())
        return
      }
      ApiDepartmentService.createDepartment({
        title: this.department.title
      }).then(() => this.$emit('update')).finally(() => this.hide())
    },
  },
  watch: {
    'department.id': function () {
      this.loadUsers()
    }
  }
}
</script>

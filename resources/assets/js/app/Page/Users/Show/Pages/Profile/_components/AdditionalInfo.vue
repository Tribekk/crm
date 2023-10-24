<template>
  <div class="w-100">
    <div class="row">
      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="position">Должность</label>
          <input
            v-model="admin.position"
            :disabled="!isEditable"
            id="position"
            type="text"
            class="form-control"
            placeholder="Введите должность"
            autocomplete="off"
          >
        </div>
      </div>

      <div class="col-12 col-md-6">
        <div class="form-group">
          <label for="based-on">Действует на основании</label>
          <input
            v-model="admin.basedOn"
            :disabled="!isEditable"
            id="based-on"
            type="text"
            class="form-control"
            placeholder="На основании чего действует"
            autocomplete="off"
          >
        </div>
      </div>
    </div>
    <div v-if="isEditable" class="row mt-3 buttons-row">
      <div class="col-12">
        <button @click="saveMainInfo" class="btn btn-primary">Сохранить</button>
        <button @click="resetForm" class="btn">Отмена</button>
      </div>
    </div>
  </div>
</template>

<script>
import ApiUserService from "@/js/api/AdminService";

export default {
  name: 'AdditionalInfo',
  props: {
    admin: {
      required: true
    }
  },
  data() {
    return {
      originAdmin: {},
    }
  },
  created() {
    this.originAdmin = {...this.admin};
  },
  computed:{
    isEditable(){
      return this.$store.getters['user/hasPermission'](['users.update'])
    }
  },
  methods: {
    async saveMainInfo() {
      this.$loader.show();
      try {
        const result = await ApiUserService.update(this.admin.id, this.admin);
        if (result) {
          this.originAdmin = {...this.admin};
          this.$toast.success('Изменения сохранены');
        }
      } catch (e) {
        this.$toast.error('Ошибка сохранения');
        console.error(e);
      }
      this.$loader.hide();
    },
    async resetForm() {
      for (const key in this.originAdmin) {
        this.admin[key] = this.originAdmin[key];
      }
    }
  },
};
</script>

<style lang="scss" scoped>
.buttons-row {
  .btn + .btn {
    margin-left: 10px;
  }
}

</style>

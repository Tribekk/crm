<template>
  <div>
    <!-- Электронная почта -->
    <div class="box p-5 mt-5">
      <div class="border-b pb-5 -mx-5 px-5">
        <div class="truncate ml-5">Электронная почта</div>
      </div>
      <div class="w-100 py-5">
        <div class="row">
          <div class="col-4">
            <div class="form-group">
              <label for="position">Хост</label>
              <div>
                <yo-input v-model="user.mailSetting.host"/>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label for="position">Порт</label>
              <div>
                <yo-input v-model="user.mailSetting.port"/>
              </div>
            </div>
          </div>
          <div class="col-4">
            <div class="form-group">
              <label for="position">Пароль</label>
              <div>
                <input v-model="user.mailSetting.password" type="password" autocomplete="off" />
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <!-- SIPUNI -->
    <div class="box p-5 mt-5">
      <div class="border-b pb-5 -mx-5 px-5">
        <div class="truncate ml-5">SIPUNI</div>
      </div>
      <div class="w-100 py-5">
        <div class="row">
          <div class="col-6">
            <div class="form-group">
              <label for="position">Номер сотрудника</label>
              <div>
                <yo-input v-model="user.sipuniShortNumber"/>
              </div>
            </div>
          </div>
          <div class="col-6">
            <div class="form-group">
              <label for="position">Имя сотрудника</label>
              <div>
                <yo-input v-model="user.sipuniName"/>
              </div>
            </div>
          </div>
          <div class="col-12">
            <div class="form-group">
              <label for="position">Каналы сотрудника (каждый канал на новой строке)</label>
              <div>
                <textarea
                  v-model="user.sipuniChannels"
                  class="form-control mt-2 w-full"
                  rows="5"
                >
                </textarea>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    <div v-if="isEditable" class="flex gap-2 mt-4 justify-end">
      <button class="btn btn-primary" @click="save">Сохранить</button>
      <button class="btn" @click="reset">Отмена</button>
    </div>
  </div>
</template>

<script>

import ApiUserService from "@/js/api/UserService";

export default {
  name: "Integration",
  props: ['user'],
  computed: {
    isEditable() {
      return this.$store.getters['user/hasPermission'](['user.write'])
    },
  },
  data() {
    return {
      originUser: {},
    }
  },
  created() {
    this.originUser = {...this.user};
  },
  methods: {
    async save() {
      this.$loader.show()
      try {
        const result = await ApiUserService.update(this.user.id, this.user);
        if (result) {
          this.$toast.success('Изменения сохранены');
        }
        this.user = { ...this.user, mailSetting: { ...this.user.mailSetting, password: null }}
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
}
</script>


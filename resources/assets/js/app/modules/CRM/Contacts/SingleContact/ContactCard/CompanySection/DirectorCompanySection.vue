<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Директор
      </div>
      <div class="col-span-1 text-gray-400">Фамилия *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.last_name"
          placeholder="Фамилия"
          @input="fioChange(contact.entity.director.last_name)"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Имя *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.first_name"
          placeholder="Имя"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Отчество *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.middle_name"
          placeholder="Отчество"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Должность *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.position"
          placeholder="Должность"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Документ, подтверждающий полномочия</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.power_document"
          placeholder="Документ, подтверждающий полномочия"
          :disabled="readonly"
        />
      </div>
    </div>
  </div>
</template>
<script>

import {fioSplit} from "@app/util/helper";
import {mapGetters} from "vuex";

export default {
  name: "DirectorCompanySection",
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
  methods: {
    fioChange(string) {
      let fio = fioSplit(string);
      if (!fio) return;
      let contact = { ...this.contact };
      contact.entity.director.lastName = fio.lastName;
      contact.entity.director.firstName = fio.firstName;
      contact.entity.director.middleName = fio.middleName;
      this.contact = { ...contact }
    },
  },
  watch: {},
}
</script>

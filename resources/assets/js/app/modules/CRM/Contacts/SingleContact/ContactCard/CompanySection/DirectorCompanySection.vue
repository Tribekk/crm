<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <template v-if="contact.entity.director.type === FounderType.PERSON.id">
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Директор
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
        <div class="col-span-2">
          <yo-input
            v-model="contact.entity.director.person.lastName"
            placeholder="Фамилия"
            @input="fioChange(contact.entity.director.person.lastName)"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
        <div class="col-span-2">
          <yo-input
            v-model="contact.entity.director.person.firstName"
            placeholder="Имя"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
        <div class="col-span-2">
          <yo-input
            v-model="contact.entity.director.person.middleName"
            placeholder="Отчество"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Должность *</div>
        <div class="col-span-2">
          <yo-input
            v-model="contact.entity.director.position"
            placeholder="Должность"
            :disabled="readonly"
          />
        </div>
      </template>
      <template v-else>
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Управляющая компания
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Наименование организации *</div>
        <div class="col-span-2">
          <yo-input
            v-model="contact.entity.director.company.fullName"
            placeholder="Наименование организации"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
        <div class="col-span-2">
          <inn-input
            v-model="contact.entity.director.company.inn"
            placeholder="ИНН"
          />
        </div>
      </template>
      <div class="col-span-1 text-gray-400 flex items-center">Документ, подтверждающий полномочия</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.director.powerDocument"
          placeholder="Документ, подтверждающий полномочия"
        />
      </div>
    </div>
  </div>
</template>

<script>

import {fioSplit} from "@app/util/helper";
import {mapGetters} from "vuex";
import {FounderType} from "@/js/api/Enums/EnumList";

export default {
  name: "DirectorCompanySection",
  data() {
    return {
      FounderType
    };
  },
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
}
</script>

<style scoped>
::v-deep(.yo-input input) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  box-sizing: border-box;
}
</style>

<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <template v-if="company.entity.director.type === FounderType.PERSON.id">
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Директор
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
        <div class="col-span-2">
          <yo-input
            v-model="company.entity.director.person.lastName"
            placeholder="Фамилия"
            @input="fioChange(company.entity.director.person.lastName)"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
        <div class="col-span-2">
          <yo-input
            v-model="company.entity.director.person.firstName"
            placeholder="Имя"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
        <div class="col-span-2">
          <yo-input
            v-model="company.entity.director.person.middleName"
            placeholder="Отчество"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Должность *</div>
        <div class="col-span-2">
          <yo-input
            v-model="company.entity.director.position"
            placeholder="Должность"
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
            v-model="company.entity.director.company.fullName"
            placeholder="Наименование организации"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
        <div class="col-span-2">
          <inn-input
            v-model="company.entity.director.company.inn"
            placeholder="ИНН"
          />
        </div>
      </template>
      <div class="col-span-1 text-gray-400 flex items-center">Документ, подтверждающий полномочия</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.director.powerDocument"
          placeholder="Документ, подтверждающий полномочия"
        />
      </div>
    </div>
  </div>
</template>
<script>

import {mapGetters, mapMutations} from "vuex";
import {fioSplit} from "@app/util/helper";
import {FounderType} from "@/js/api/Enums/EnumList";

export default {
  name: "DirectorSection",
  data() {
    return {
      FounderType
    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
    }),
  },
  methods: {
    ...mapMutations({
      fillCompany: 'company/fillCompany',
    }),
    fioChange(string) {
      let fio = fioSplit(string);
      if (!fio) return;
      let company = { ...this.company };
      company.entity.director.lastName = fio.lastName;
      company.entity.director.firstName = fio.firstName;
      company.entity.director.middleName = fio.middleName;
      this.fillCompany({ ...company})
    },
  },
}
</script>

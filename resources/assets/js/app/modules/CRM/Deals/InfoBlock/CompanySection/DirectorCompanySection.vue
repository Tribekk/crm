<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <template v-if="deal.company.entity.director.type === FounderType.PERSON.id">
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Директор
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.director.person.lastName"
            placeholder="Фамилия"
            @input="fioChange(deal.company.entity.director.person.lastName)"
            :disabled="!isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.director.person.firstName"
            placeholder="Имя"
            :disabled="!isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Отчество *</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.director.person.middleName"
            placeholder="Отчество"
            :disabled="!isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">Должность *</div>
        <div class="col-span-2">
          <yo-input
            v-model="deal.company.entity.director.position"
            placeholder="Должность"
            :disabled="!isEditable"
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
            v-model="deal.company.entity.director.company.fullName"
            placeholder="Наименование организации"
            :disabled="!isEditable"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
        <div class="col-span-2">
          <inn-input
            v-model="deal.company.entity.director.company.inn"
            placeholder="ИНН"
            :disabled="!isEditable"
          />
        </div>
      </template>
      <div class="col-span-1 text-gray-400 flex items-center">Док-т, подтв. полномочия</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.powerDocument"
            placeholder="Документ, подтверждающий полномочия"
            :disabled="!isEditable"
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
  name: "DirectorCompanySection",
  data() {
    return {
      FounderType
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
    }),
    fioChange(string) {
      let fio = fioSplit(string);
      if (!fio) return;
      let company = { ...this.deal.company };
      company.entity.director.lastName = fio.lastName;
      company.entity.director.firstName = fio.firstName;
      company.entity.director.middleName = fio.middleName;
      this.fillDeal({ ...this.deal, company: { ...company }})
    },
  },
}
</script>

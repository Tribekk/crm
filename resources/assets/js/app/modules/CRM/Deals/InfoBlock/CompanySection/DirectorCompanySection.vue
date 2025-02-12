<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
        Директор
      </div>
      <div class="col-span-1 text-gray-400">Фамилия *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.lastName"
            placeholder="Фамилия"
        />
      </div>
      <div class="col-span-1 text-gray-400">Имя *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.firstName"
            placeholder="Имя"
        />
      </div>
      <div class="col-span-1 text-gray-400">Отчество *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.middleName"
            placeholder="Отчество"
        />
      </div>
      <div class="col-span-1 text-gray-400">Должность *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.position"
            placeholder="Должность"
        />
      </div>
      <div class="col-span-1 text-gray-400">Документ, подтверждающий полномочия</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.director.powerDocument"
            placeholder="Документ, подтверждающий полномочия"
        />
      </div>
    </div>
  </div>
</template>
<script>
import {mapGetters} from "vuex";

export default {
  name: "DirectorCompanySection",
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
  },
}
</script>

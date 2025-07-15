<template>
  <div>

    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
      <div class="col-span-2">
        <inn-input
          v-model="contact.entity.inn"
          :disabled="true"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">{{ isIP ? 'ОГРНИП' : 'ОГРН' }} *</div>
      <div class="col-span-2">
        <yo-input v-model="contact.entity.ogrn" :disabled="readonly" />
      </div>
      <template v-if="!isIP">
        <div class="col-span-1 text-gray-400 flex items-center">КПП *</div>
        <div class="col-span-2">
          <yo-input v-model="contact.entity.kpp" :disabled="readonly" />
        </div>
      </template>
      <div class="col-span-1 text-gray-400 flex items-center">Полное наименование *</div>
      <div class="col-span-2">
        <yo-input v-model="contact.entity.fullName" :disabled="readonly" />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Адрес регистрации *</div>
      <div class="col-span-2 relative">
        <yo-input v-model="contact.entity.address" :disabled="readonly" />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Дата регистрации *</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="contact.entity.registrationDate"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Раб. тел *</div>
      <div class="col-span-2">
        <phone-input
          v-model="contact.entity.contactPhone"
          placeholder="Введите номер телефона"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Email *</div>
      <div class="col-span-2">
        <yo-input
          v-model="contact.entity.contactEmail"
          placeholder="Введите email"
          type="email"
          :disabled="readonly"
        />
      </div>
    </div>
  </div>
</template>

<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import {mapGetters} from "vuex";

export default {
  name: "MainCompanySection",
  components: {YoDatePicker, InnSearch},
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  data() {
    return {
      companies: [],
      sourceCompanyId: null,
    };
  },
  async mounted() {
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    isIP() {
      return isIp(this.contact.entity.inn)
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
}
</script>

<style scoped>
/* Универсальные стили полей внутри секции */
::v-deep(.yo-input input),
::v-deep(.yo-date-picker input),
::v-deep(.inn-input input),
::v-deep(.phone-input input),
input {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  box-sizing: border-box;
}
</style>

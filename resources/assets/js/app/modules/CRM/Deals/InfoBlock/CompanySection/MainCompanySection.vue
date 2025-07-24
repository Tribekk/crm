<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">ИНН *</div>
      <div class="col-span-2">
        <inn-input
            v-model="deal.company.entity.inn"
            placeholder="Введите ИНН"
            :disabled="true"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">ОГРН *</div>
      <div class="col-span-2">
        <ogrn-input
            v-model="deal.company.entity.ogrn"
            disabled
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Полное наименование *</div>
      <div class="col-span-2 relative">
        <yo-input
            v-model="deal.company.entity.fullName"
            :disabled="true"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Адрес регистрации *</div>
      <div class="col-span-2 relative">
        <yo-input
            v-model="deal.company.entity.address"
            :disabled="!isEditable"
        />
      </div>
      <div class="col-span-3 text-right mb-2">
        <button v-if="!showAddress" class="btn btn-sm btn-link p-0" @click.prevent="showAddress = true">разложить</button>
        <button v-else class="btn btn-sm btn-link p-0" @click.prevent="showAddress = false">свернуть</button>
      </div>
    </div>
    <address-data
      v-if="showAddress"
      v-model="deal.company.entity.addressData"
      @change="addressDataOnChange"
      view="grid"
    />
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400 flex items-center">Дата регистрации *</div>
      <div class="col-span-2">
        <yo-date-picker
            v-model="deal.company.entity.registrationDate"
            format="DD.MM.YYYY"
            placeholder="дд.мм.гггг"
            position="right"
            :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Раб. тел *</div>
      <div class="col-span-2">
        <phone-input
            v-model="deal.company.entity.contactPhone"
            placeholder="Введите номер телефона"
            :disabled="!isEditable"
        />
      </div>
      <div class="col-span-1 text-gray-400 flex items-center">Email *</div>
      <div class="col-span-2">
        <yo-input
            v-model="deal.company.entity.contactEmail"
            placeholder="Введите email"
            type="email"
            :disabled="!isEditable"
        />
      </div>
    </div>
  </div>
</template>
<script>
import {mapGetters, mapMutations} from "vuex";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import AddressData from "@app/components/Address/AddressData.vue";

export default {
  name: "MainCompanySection",
  components: {
    AddressData,
    YoDatePicker,
  },
  data() {
    return {
      showAddress: false,
    };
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
    addressDataOnChange(value) {
      this.fillDeal({
        ...this.deal,
        company: {
          ...this.deal.company,
          entity: {
            ...this.deal.company.entity,
            addressData: { ...value }
          }
        }
      });
    },
  },
}
</script>


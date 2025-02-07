<template>
  <div
    :class="leftBlockClasses"
    class="left-block flex flex-col overflow-y-auto relative"
  >
    <div class="overflow-y-auto inputs-section h-full">
      <div class="p-4 bg-primary">
        <div class="flex items-center gap-10">
          <div>
            <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'">
              <i class="pi pi-arrow-left text-white"/>
            </a>
          </div>
          <div>
            <div class="text-xl deal-title">{{ company.entity.fullName ?? 'Новая компания' }}</div>
            <div class="mt-2 flex gap-6 items-center">
              <div v-if="company.entity.inn" class="flex gap-2 items-center">
                <label class="mt-1">ИНН {{ company.entity.inn }}</label>
                <i
                  v-clipboard="() => company.entity.inn"
                  v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
                  v-tooltip="{content:'Скопировать ИНН'}"
                  class="pi pi-copy cursor-pointer"
                  @click.prevent
                />
              </div>
            </div>
          </div>
        </div>

      </div>
      <div class="flex">
        <div
          v-for="s in sections"
          :key="s.name"
          :class="{'bg-primary': section === s.name}"
          class="p-2 px-4 cursor-pointer text-xs"
          @click="section = s.name"
          v-html="s.title"
        />
      </div>

      <!-- Основная информация -->
      <main-section v-if="section === 'main'"/>

      <!-- Сделки -->
      <deals-section v-if="section === 'deals'"/>

    </div>

  </div>
</template>
<script>
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {mapGetters} from "vuex";
import MainSection from "@app/modules/CRM/Company/LeftBlock/MainSection.vue";
import DealsSection from "@app/modules/CRM/Company/LeftBlock/DealsSection.vue";

export default {
  name: "LeftBlock",
  components: {
    DealsSection,
    MainSection,
    YoSelect,
    YoOgrn,
    YoGroupedSelect,
    ContactValues
  },
  data() {
    return {
      section: localStorage.getItem('crm.company.info-block') ?? 'main',
    };
  },
  computed: {
    ...mapGetters({
      deals: 'company/companyDeals',
      company: 'company/company',
      isCompanyModified: 'company/isCompanyModified',
    }),
    sections() {
      return [
        {
          name: 'main',
          title: 'Основная информация'
        },
        {
          name: 'deals',
          title: 'Сделки: ' + this.deals.length
        },
      ];
    },
    leftBlockClasses() {
      return {
        'left-block__is-modified': this.isCompanyModified,
      }
    },
  },
}
</script>
<style lang="scss" scoped>
.add-contact-button {
  color: rgb(var(--color-gray-400));
}

.add-phone-button {
  color: rgb(var(--color-gray-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}

.remove-phone-button {
  color: rgb(var(--color-red-300));
  position: absolute;
  left: -1.2rem;
  cursor: pointer;
}
</style>

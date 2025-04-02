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
            <div class="text-xl deal-title">
              {{ isNewCompany ? 'Новая компания' : company.entity.fullName }}
              <i
                v-if="!isNewCompany"
                @click="deleteCrmCompany"
                v-tooltip="'Удалить компанию'"
                class="pi pi-trash cursor-pointer ml-2"
              />
            </div>
            <div v-if="!isNewCompany" class="flex gap-2 items-center">
              #{{ companyId }}
              <i
                v-clipboard="() => companyId"
                v-clipboard:success="()=>{$toast.success('ID скопирован')}"
                v-tooltip="{content:'Скопировать ID'}"
                class="pi pi-copy cursor-pointer"
                @click.prevent
              />
            </div>
          </div>
        </div>
        <div class="mt-2">
          <span class="text-sm">ИНН</span> {{ company.entity.inn ?? '-' }}
          <i
            v-if="company.entity.inn"
            v-clipboard="() => company.entity.inn"
            v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
            v-tooltip="{content:'Скопировать ИНН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
          <span class="text-sm ml-2">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</span> {{ company.entity.ogrn ?? '-' }}
          <i
            v-if="company.entity.ogrn"
            v-clipboard="() => company.entity.ogrn"
            v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
            v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
        </div>
        <div v-if="!!company.entity.kpp">
          <span class="text-sm">КПП</span> {{ company.entity.kpp }}
          <i
            v-clipboard="() => company.entity.kpp"
            v-clipboard:success="()=>{$toast.success('КПП скопирован')}"
            v-tooltip="{content:'Скопировать КПП'}"
            class="pi pi-copy cursor-pointer"
            @click.prevent
          />
        </div>
      </div>

      <!-- Меню -->
      <div class="flex flex-wrap">
        <div
          v-for="s in sections"
          v-if="(s.isShow ?? true)"
          :key="s.name"
          :class="{'bg-primary': section === s.name}"
          class="p-2 px-4 cursor-pointer text-xs"
          @click="section = s.name"
          v-html="s.title"
        />
      </div>
      <!-- Содержимое -->
      <component :is="section" :ref="section" />
    </div>

    <!-- Подвал -->
    <div
      v-if="duplicate"
      class="p-4 bg-danger absolute bottom-0 w-full flex items-center justify-space-between gap-2 text-white"
    >
      <div>Данная компания уже существует</div>
      <router-link
        :to="{name: 'crm-company', params: {id: duplicate.id}}"
        class="btn-sm bg-white text-black"
      >
        Перейти к компании
      </router-link>
    </div>
    <div
      v-else-if="isModified"
      class="p-4 bg-primary fixed bottom-0 w-max flex gap-2 actions-panel justify-end"
    >
      <yo-button
        class-list="btn-sm bg-white text-black"
        label="Сохранить"
        @click="update"
      />
      <yo-button
        class-list="btn-sm"
        label="Отменить"
        @click="cancel"
      />
    </div>

  </div>
</template>
<script>
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {mapActions, mapGetters, mapMutations} from "vuex";
import MainSection from "@app/modules/CRM/Company/CompanyCard/MainSection.vue";
import CompanySection from "@app/modules/CRM/Company/CompanyCard/CompanySection/CompanySection.vue";
import DealsSection from "@app/modules/CRM/Company/CompanyCard/DealsSection.vue";
import DocumentsSection from "@app/modules/CRM/Company/CompanyCard/DocumentsSection.vue";
import StatisticsSection from "@app/modules/CRM/Company/CompanyCard/StatisticsSection.vue";
import AccountingDocumentsSection from "@app/modules/CRM/Company/CompanyCard/AccountingDocumentsSection.vue";
import {remember, storage} from "@/js/api/utils/storage";
import {handleRequestException, isIp} from "@app/util/helper";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "CompanyCard",
  components: {
    MainSection,
    CompanySection,
    DealsSection,
    DocumentsSection,
    StatisticsSection,
    AccountingDocumentsSection,
    YoSelect,
    YoGroupedSelect,
    ContactValues
  },
  data() {
    return {
      section: 'MainSection',
    };
  },
  async mounted() {
    if (!this.isNewCompany) {
      this.section = storage('crm.company.info-block', 'MainSection')
    }
  },
  computed: {
    ...mapGetters({
      deals: 'company/companyDeals',
      company: 'company/company',
      duplicate: 'company/duplicate',
      isModified: 'company/isCompanyModified',
    }),
    companyId() {
      return this.$route.params.id
    },
    isNewCompany() {
      return !this.companyId
    },
    isIP() {
      return isIp(this.company.entity.inn)
    },
    sections() {
      return {
        main: {
          name: 'MainSection',
          title: 'Основная информация'
        },
        company: {
          name: 'CompanySection',
          title: 'Компания',
        },
        documents: {
          name: 'DocumentsSection',
          title: 'Документы',
          isShow: !this.isNewCompany,
        },
        deals: {
          name: 'DealsSection',
          title: 'Сделки: ' + this.deals.length,
          isShow: !this.isNewCompany,
        },
        statistics: {
          name: 'StatisticsSection',
          title: 'Статистика',
          isShow: !this.isNewCompany,
        },
        accounting: {
          name: 'AccountingDocumentsSection',
          title: 'Бух. документы',
          isShow: !this.isNewCompany,
        },
      };
    },
    leftBlockClasses() {
      return {
        'left-block__is-modified': this.isCompanyModified,
      }
    },
  },
  methods: {
    ...mapMutations({
      resetCompanyToOriginal: 'company/resetCompanyToOriginal',
    }),
    ...mapActions({
      loadCompany: 'company/loadCompany',
      loadCompanyHistory: 'company/loadCompanyHistory',
      createCompany: 'company/createCompany',
      saveCompany: 'company/saveCompany',
      deleteCompany: 'company/deleteCompany',
    }),
    async update() {
      try {
        if (this.isNewCompany) {
          const result = await this.createCompany()
          await this.$router.push({name: 'crm-company', params: {id: result.id}})
          return;
        } else {
          await this.saveCompany()
        }
      } catch (e) {
        return handleRequestException(e, this.$toast, true)
      }
      this.$toast.success('Успешно')
      await this.loadCompany(this.company.id)
      await this.loadCompanyHistory(this.company.id)
    },
    cancel() {
      this.resetCompanyToOriginal()
    },
    deleteCrmCompany() {
      return ConfirmModal.show({
        title: 'Удаление компании',
        message: `Вы уверены, что хотите удалить компанию "${this.company.entity.fullName}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          const result = await this.deleteCompany(this.company.id);
          ConfirmModal.hide();
          if (!!result) {
            this.$toast.error(result);
            return;
          }
          this.$toast.success('Компания успешно удалена');
          this.$router.push({
            name: 'crm-companies',
          });
        },
      })
    },
  },
  watch: {
    section(value) {
      remember('crm.company.info-block', value)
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

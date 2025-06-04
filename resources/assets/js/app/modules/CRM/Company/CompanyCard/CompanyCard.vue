<template>
  <div :class="leftBlockClasses" class="company-card-wrapper flex flex-col overflow-y-auto relative">

    <!-- Верхняя панель -->
    <div class="company-card-header">
      <div class="flex items-center gap-4">
        <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'" class="back-button">
          <i class="pi pi-arrow-left" />
        </a>
        <div class="text-xl font-semibold text-main">
          {{ isNewCompany ? 'Новая компания' : company.entity.fullName }}
          <i
            v-if="!isNewCompany"
            @click="deleteCrmCompany"
            v-tooltip="'Удалить компанию'"
            class="pi pi-trash cursor-pointer ml-2 text-gray-500 hover:text-red-500 transition"
          />
        </div>
      </div>
      <div class="company-meta mt-2 text-sm text-main">
        <span>ИНН</span> {{ company.entity.inn ?? '-' }}
        <i
          v-if="company.entity.inn"
          v-clipboard="() => company.entity.inn"
          v-clipboard:success="()=>{$toast.success('ИНН скопирован')}"
          v-tooltip="{content:'Скопировать ИНН'}"
          class="pi pi-copy cursor-pointer ml-1"
          @click.prevent
        />
        <span class="ml-3">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</span> {{ company.entity.ogrn ?? '-' }}
        <i
          v-if="company.entity.ogrn"
          v-clipboard="() => company.entity.ogrn"
          v-clipboard:success="()=>{$toast.success(isIP?'ОГРНИП скопирован':'ОГРН скопирован')}"
          v-tooltip="{content:isIP?'Скопировать ОГРНИП':'Скопировать ОГРН'}"
          class="pi pi-copy cursor-pointer ml-1"
          @click.prevent
        />
        <template v-if="company.entity.kpp">
          <span class="ml-3">КПП</span> {{ company.entity.kpp }}
          <i
            v-clipboard="() => company.entity.kpp"
            v-clipboard:success="()=>{$toast.success('КПП скопирован')}"
            v-tooltip="{content:'Скопировать КПП'}"
            class="pi pi-copy cursor-pointer ml-1"
            @click.prevent
          />
        </template>
      </div>
    </div>

    <!-- Меню -->
    <div class="company-tabs flex flex-wrap">
      <div
        v-for="s in sections"
        v-if="(s.isShow ?? true)"
        :key="s.name"
        :class="['company-tab', { 'company-tab--active': section === s.name }]"
        @click="section = s.name"
        v-html="s.title"
      />
    </div>

    <!-- Динамический компонент -->
    <div class="flex-1 overflow-y-auto relative">
      <component :is="section" :ref="section" />
    </div>

    <!-- Уведомление о дубликате -->
    <div v-if="duplicate" class="company-duplicate-banner">
      <div>Данная компания уже существует</div>
      <router-link :to="{name: 'crm-company', params: {id: duplicate.id}}" class="btn-go">
        Перейти к компании
      </router-link>
    </div>

    <!-- Кнопки действий -->
    <div
      v-else-if="isModified"
      class="company-actions-bar"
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
    YoGroupedSelect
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
@import "@/scss/redesign/theme";

.company-card-wrapper {
  background-color: $gray-soft;
  padding: 1.5rem;
  height: 100%;
  box-sizing: border-box;
}

.company-card-header {
  background-color: $gray-dark;
  border-radius: 1rem;
  padding: 1rem;
  margin-bottom: 1rem;
}

.back-button {
  color: #333;
  font-size: 1.25rem;
  transition: color 0.2s ease;

  &:hover {
    color: #000;
  }
}

.company-meta {
  line-height: 1.6;
}

.company-tabs {
  margin-bottom: 1rem;
  gap: 0.5rem;

  .company-tab {
    background: $gray-soft;
    border-radius: 0.75rem;
    padding: 0.5rem 1rem;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;

    &--active {
      background-color: $blue-soft;
    }

    &:hover {
      background-color: $lavender-soft;
    }
  }
}

.company-duplicate-banner {
  background-color: $red-soft;
  color: white;
  padding: 1rem;
  border-radius: 1rem;
  margin-top: 1rem;
  display: flex;
  justify-content: space-between;
  align-items: center;

  .btn-go {
    background-color: white;
    color: black;
    padding: 0.25rem 0.75rem;
    border-radius: 0.5rem;
    font-weight: 600;
  }
}

.company-actions-bar {
  background-color: $purple-soft;
  border-radius: 1rem;
  padding: 1rem;
  margin-top: 1rem;
  display: flex;
  justify-content: flex-end;
  gap: 1rem;
}
</style>


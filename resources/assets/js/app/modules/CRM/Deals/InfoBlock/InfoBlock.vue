<template>
  <div
    :class="leftBlockClasses"
    class="left-block flex flex-col overflow-y-auto relative"
  >
    <div class="overflow-y-auto inputs-section h-full">
      <div class="p-4 bg-primary">
        <yo-button
          v-if="deal.id"
          @click="deleteDealConfirm"
          v-tooltip="'Удалить сделку'"
          class-list="btn-link btn-sm text-white btn-delete-deal"
        >
          <i v-tooltip="'Удалить сделку'" class="pi pi-trash" />
        </yo-button>
        <div class="flex items-center gap-10">
          <div>
            <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'">
              <i class="pi pi-arrow-left text-white"/>
            </a>
          </div>
          <div>
            <div class="text-xl flex items-center gap-2">
              {{ deal.title ?? 'Новая сделка' }}
            </div>
            <div v-if="deal.id" class="mt-2">
              #{{ deal.id }}
            </div>
          </div>
        </div>
        <div class="mt-2">
          {{ deal.board.title }}
        </div>
        <div>
          <deal-state-select v-model="state" :boards="boards" @change="onStateChange"/>
        </div>
      </div>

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

      <!-- Основная информация -->
      <main-section v-if="section === 'main'"/>

      <!-- Компания -->
      <company-section v-if="section === 'company'"/>

      <!-- Информация по сделке -->
      <deal-section v-if="section === 'deal'"/>

      <!-- Другие сделки -->
      <other-section v-if="section === 'other'"/>

      <!-- Статистика / доп. информация -->
      <statistics-section v-if="section === 'statistics'"/>

      <!-- Бухгалтерские документы -->
      <accounting-documents-section v-if="section === 'accounting-documents'" ref="accountingDocumentsSection"/>

      <!-- Список файлов -->
      <files-section v-if="section === 'files'"/>

      <!-- Интеграция с YoFin -->
      <yo-fin-section v-if="section === 'yofin'"/>

    </div>
    <div v-if="shouldDisplayActions" class="p-4 bg-primary absolute bottom-0 w-full flex gap-2">
      <yo-button
        class-list="btn-sm bg-white text-black"
        label="Сохранить"
        @click="performSave"
      />
      <yo-button
        class-list="btn-sm"
        label="Отмена"
        @click="performReset"
      />
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import CrmService from "@/js/api/CRM/CrmService";
import {DealClientType, DealProductType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import {handleRequestException} from "@app/util/helper";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import MainSection from "@app/modules/CRM/Deals/InfoBlock/MainSection.vue";
import FilesSection from "@app/modules/CRM/Deals/InfoBlock/FilesSection.vue";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import DealStateSelect from "@app/modules/CRM/Deals/InfoBlock/DealStateSelect.vue";
import YoFinSection from "@app/modules/CRM/Deals/InfoBlock/YoFinSection.vue";
import AccountingDocumentsSection from "@app/modules/CRM/Deals/InfoBlock/AccountingDocumentsSection.vue";
import CompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection.vue";
import DealSection from "@app/modules/CRM/Deals/InfoBlock/DealSection.vue";
import OtherSection from "@app/modules/CRM/Deals/InfoBlock/OtherSection.vue";
import StatisticsSection from "@app/modules/CRM/Deals/InfoBlock/StatisticsSection.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";

export default {
  name: "InfoBlock",
  components: {
    DealSection,
    OtherSection,
    StatisticsSection,
    CompanySection,
    AccountingDocumentsSection,
    YoFinSection,
    DealStateSelect,
    FilesSection,
    MainSection,
    YoInputDropDownV2,
    ContactValues,
    YoGroupedSelect,
    YoSelect
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      dealAttachments: 'deal/dealAttachments',
      dealBids: 'deal/dealBids',
      deal: 'deal/deal',
      originalDeal: 'deal/originalDeal',
      assignableUsers: 'deal/assignableUsers',
      isDealModified: 'deal/isDealModified',
      departments: 'departments',
    }),
    isNewDeal() {
      return this.$route.name === 'crm-new-deal'
    },
    shouldDisplayActions() {
      return this.isDealModified
    },
    showAccountingDocuments() {
      return this.originalDeal.state === 'APPROVED'
        || this.originalDeal.state === 'PAID';
    },
    leftBlockClasses() {
      return {
        'left-block__is-modified': this.isDealModified,
      }
    },
    sections() {
      return {
        main: {
          name: 'main',
          title: 'Общая информация',
        },
        company: {
          name: 'company',
          title: 'Клиент'
        },
        deal: {
          name: 'deal',
          title: 'Сделка'
        },
        files: {
          name: 'files',
          title: this.dealAttachments.length
            ? 'Документы по компании: ' + this.dealAttachments.length
            : 'Документы по компании'
        },
        other: {
          name: 'other',
          title: 'Другие сделки'
        },
        statistics: {
          name: 'statistics',
          title: 'Статистика / доп. информация'
        },
        'accounting-documents': {
          name: 'accounting-documents',
          title: 'Бух. документы',
          isShow: this.showAccountingDocuments,
        },
        // yofin: {
        //   name: 'yofin',
        //   title: 'YoFin: ' + this.dealBids.length
        // },
      };
    },
  },
  created() {
    this.state = this.deal.state;
    if (localStorage.getItem('crm.deals.info-block')) {
      this.section = (this.sections[localStorage.getItem('crm.deals.info-block')].isShow ?? true)
        ? localStorage.getItem('crm.deals.info-block')
        : 'main';
    }
    this.loadAssignableUsers();
    this.loadBoards();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealProductType,
      DealSourceChannel,
      section: 'main',
      state: null,
      boards: [],
    }
  },
  methods: {
    ...mapMutations({
      fillDeal: 'deal/fillDeal',
      resetCompany: 'deal/resetCompany',
      addContactFromBlueprint: 'deal/addContactFromBlueprint',
      deleteEntityContactByIndex: 'deal/deleteEntityContactByIndex',
      resetDealToOriginal: 'deal/resetDealToOriginal',
    }),
    ...mapActions({
      loadAssignableUsers: 'deal/loadAssignableUsers',
      loadDealHistory: 'deal/loadDealHistory',
      saveDeal: 'deal/saveDeal',
    }),
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        this.boards = response;
      });
    },
    onStateChange(data) {
      this.state = data.state.id;
      this.deal.state = data.state.id;
      this.deal.board = {
        id: data.board.id,
        title: data.board.title,
        type: data.board.type,
      };
    },
    deleteDealConfirm() {
      return ConfirmModal.show({
        title: 'Удаление сделки',
        message: `Вы уверены, что хотите удалить сделку "${this.deal.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          this.deleteDeal(this.deal.id);
          this.$toast.success('Сделка успешно удалена');
          ConfirmModal.hide();
          this.$router.push({
            name: 'crm-deal-board',
            params: {id: this.deal.board.id},
          });
        },
      })
    },
    async performSave() {
      try {
        const deal = await this.saveDeal()
        if (this.isNewDeal) {
          await this.$router.replace({name: 'crm-deal', params: {id: deal.id}})
        }
      } catch (e) {
        return handleRequestException(e, this.$toast, true)
      }
      this.$toast.success('Успешно')
      this.$refs.accountingDocumentsSection.loadDocuments();
      await this.loadDealHistory();
    },
    performReset() {
      this.resetDealToOriginal()
    },
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
    searchCompanies(query) {
      if (!String(query).trim()) {
        return Promise.resolve([])
      }
      return CrmCompanyService.searchCompanies(query).then(list => list)
    },
    detachCompany() {
      this.resetCompany()
    },
  },
  watch: {
    section(value) {
      localStorage.setItem('crm.deals.info-block', value);
    },
  },
}
</script>
<style lang="scss" scoped>
.btn-delete-deal {
  position: absolute;
  top: 16px;
  right: 24px;
}
.bg-primary {
  &:hover {
    background: rgb(var(--color-primary));
  }
}
</style>

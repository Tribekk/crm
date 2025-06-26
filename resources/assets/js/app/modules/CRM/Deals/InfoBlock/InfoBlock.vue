<template>
  <div
    :class="leftBlockClasses"
    class="left-block flex flex-col relative"
  >
    <div class="inputs-section overflow-y-auto h-full">

      <!-- Шапка -->
      <div class="p-4 bg-primary">
        <div class="flex items-center gap-10">
          <div>
            <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'">
              <i class="pi pi-arrow-left text-white"/>
            </a>
          </div>
          <div>
            <div class="text-xl flex items-center gap-2">
              {{ deal.title ?? 'Новая сделка' }}
              <i
                v-if="deal.id && isRemoveable"
                @click="deleteDealConfirm"
                v-tooltip="'Удалить сделку'"
                class="pi pi-trash cursor-pointer ml-2"
              />
            </div>
          </div>
        </div>
        <div v-if="!isNewDeal" class="mt-2">
          {{ deal.board.title }}
        </div>
        <div v-if="!isNewDeal">
          <deal-state-select
            v-if="isEditable && !!state.id"
            v-model="state"
            :boards="boards"
            @change="onStateChange"
            :disable="isNewDeal"
          />
          <span v-else-if="!!deal.state">{{ deal.state.title }}</span>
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

      <!-- Основная информация -->
      <main-section v-if="section === 'main'"/>

      <!-- Компания -->
      <company-section v-if="section === 'company'"/>

      <!-- Информация по сделке -->
      <deal-section v-if="section === 'deal'"/>

      <!-- Другие сделки -->
      <related-deal-section v-if="section === 'related'"/>

      <!-- Статистика / доп. информация -->
      <statistics-section v-if="section === 'statistics'"/>

      <!-- Бухгалтерские документы -->
      <accounting-documents-section v-if="section === 'accounting-documents'" ref="accountingDocumentsSection"/>

      <!-- Список файлов -->
      <files-section v-if="section === 'files'"/>

      <!-- Интеграция с YoFin -->
      <yo-fin-section v-if="section === 'yofin'"/>

    </div>
    <div v-if="shouldDisplayActions && isEditable" class="p-4 bg-primary fixed bottom-0 w-max flex gap-2 actions-panel">
      <yo-button
        class-list="btn-sm bg-white text-black"
        label="Сохранить"
        @click="performSave"
      />
      <yo-button
        class-list="btn-sm"
        label="Отменить"
        @click="performReset"
      />
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@/js/api/components/YoSelect.vue";
import {priceFilter} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";
import {DealClientType, DealProductType, DealSourceChannel, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import {handleRequestException} from "@app/util/helper";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import MainSection from "@app/modules/CRM/Deals/InfoBlock/MainSection/MainSection.vue";
import FilesSection from "@app/modules/CRM/Deals/InfoBlock/FilesSection.vue";
import DealStateSelect from "@app/modules/CRM/Deals/InfoBlock/DealStateSelect.vue";
import YoFinSection from "@app/modules/CRM/Deals/InfoBlock/YoFinSection.vue";
import AccountingDocumentsSection from "@app/modules/CRM/Deals/InfoBlock/AccountingDocumentsSection.vue";
import CompanySection from "@app/modules/CRM/Deals/InfoBlock/CompanySection/CompanySection.vue";
import DealSection from "@app/modules/CRM/Deals/InfoBlock/DealSection.vue";
import StatisticsSection from "@app/modules/CRM/Deals/InfoBlock/StatisticsSection.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import RelatedDealSection from "@app/modules/CRM/Deals/InfoBlock/RelatedDealSection.vue";
import {remember, storage} from "@/js/api/utils/storage";
import PromptModal from "@app/components/_ui/Modals/PromptModal";

export default {
  name: "InfoBlock",
  components: {
    DealSection,
    RelatedDealSection,
    StatisticsSection,
    CompanySection,
    AccountingDocumentsSection,
    YoFinSection,
    DealStateSelect,
    FilesSection,
    MainSection,
    YoInputDropDownV2,
    YoGroupedSelect,
    YoSelect
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
      departmentId: 'user/departmentId',
      dealAttachments: 'deal/dealAttachments',
      dealBids: 'deal/dealBids',
      deal: 'deal/deal',
      originalDeal: 'deal/originalDeal',
      assignableUsers: 'deal/assignableUsers',
      isDealModified: 'deal/isDealModified',
      departments: 'departments',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    isRemoveable() {
      return this.$store.getters['user/hasPermission']('deal.delete');
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
    shouldDisplayActions() {
      return this.isDealModified
    },
    leftBlockClasses() {
      return {
        'left-block__is-modified': this.isDealModified && this.isEditable,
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
          title: 'Клиент',
        },
        deal: {
          name: 'deal',
          title: 'Сделка',
        },
        files: {
          name: 'files',
          title: this.dealAttachments.length
            ? 'Документы по компании: ' + this.dealAttachments.length
            : 'Документы по компании',
          isShow: !this.isNewDeal,
        },
        related: {
          name: 'related',
          title: 'Другие сделки',
          isShow: !this.isNewDeal,
        },
        statistics: {
          name: 'statistics',
          title: 'Статистика / доп. информация',
        },
        'accounting-documents': {
          name: 'accounting-documents',
          title: 'Бух. документы',
          isShow: !this.isNewDeal,
        },
        // yofin: {
        //   name: 'yofin',
        //   title: 'YoFin: ' + this.dealBids.length
        // },
      };
    },
  },
  async created() {
    this.state = { ...this.deal.state };
    if (!this.isNewDeal) {
      const sectionName = storage('crm.deals.info-block', 'main')
      this.section = (this.sections[sectionName]?.isShow ?? true) ? sectionName : 'main';
    }
    await this.loadAssignableUsers();
    await this.loadBoards();
    await this.loadStates();
    this.autofill();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealProductType,
      DealSourceChannel,
      section: 'main',
      state: {},
      boards: [],
      states: [],
    }
  },
  methods: {
    ...mapMutations({
      fillDealFromBlueprint: 'deal/fillDealFromBlueprint',
      resetDealToOriginal: 'deal/resetDealToOriginal',
      fillDeal: 'deal/fillDeal',
    }),
    ...mapActions({
      loadAssignableUsers: 'deal/loadAssignableUsers',
      loadDealHistory: 'deal/loadDealHistory',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
      saveDeal: 'deal/saveDeal',
      deleteDeal: 'deal/deleteDeal',
    }),
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        this.boards = response;
      });
    },
    async loadStates() {
      this.states = await CrmService.getAllStates();
    },
    onStateChange(data) {
      if (data.board.type === 'INACTIVE_CLIENTS' && !this.deal.refusalReason) {
        return PromptModal.show({
          title: 'Причина отказа',
          message: 'Введите причину отказа',
          allowSendOnEmpty: false,
          declineText: 'Отмена',
          type: 'text',
          confirmHandler: async reason => {
            this.setState(data, reason)
            PromptModal.hide()
          },
          clickOutside: false,
        });
      }
      this.setState(data, this.deal.refusalReason)
    },
    setState(data, reason) {
      this.state = { ...data.state }
      this.fillDeal({
        ...this.deal,
        state: { ...data.state },
        board: {
          id: data.board.id,
          title: data.board.title,
          type: data.board.type,
        },
        refusalReason: reason
      })
    },
    deleteDealConfirm() {
      return ConfirmModal.show({
        title: 'Удаление сделки',
        message: `Вы уверены, что хотите удалить сделку "${this.deal.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deleteDeal(this.deal.id);
          this.$toast.success('Сделка успешно удалена');
          ConfirmModal.hide();
          await this.$router.push({
            name: 'crm-deals',
            query: {board: this.deal.board.id},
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
      await this.loadDealHistory()
      await this.loadDealMails(this.deal.id)
      await this.loadDealCalls(this.deal.id)
      await this.$refs.accountingDocumentsSection.loadDocuments()
    },
    performReset() {
      this.resetDealToOriginal()
    },
    autofill() {
      if (!this.isNewDeal) {
        return;
      }
      this.fillDeal({
        ...this.deal,
        responsibleUser: { id: this.userId },
        manager: { id: this.userId },
        department: { id: this.departmentId },
      })
    },
  },
  watch: {
    section(value) {
      remember('crm.deals.info-block', value)
    },
    isNewDeal: {
      immediate: true,
      async handler() {
        if (!this.isNewDeal) return
        this.section = 'main';
        this.fillDealFromBlueprint()
        await this.loadDealHistory()
        this.autofill();
      }
    },
    'deal.id': {
      immediate: true,
      async handler() {
        this.section = 'main';
        await this.loadDealHistory()
      }
    },
    'deal.state': {
      deep: true,
      async handler() {
        this.state = { ...this.deal.state }
      }
    },
  },
}
</script>


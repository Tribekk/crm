<template>
  <div :class="leftBlockClasses" class="section-wrapper flex flex-col overflow-y-auto relative">

      <!-- Верхняя панель -->
      <div class="section-header">
        <div class="flex items-center gap-4">
          <a @click.prevent="$router.go(-1)" v-tooltip="'Назад'" class="back-button">
            <i class="pi pi-arrow-left" />
          </a>
          <div class="text-xl font-semibold text-main">
            {{ deal.title ?? 'Новая сделка' }}
            <i
              v-if="deal.id && isRemoveable"
              @click="deleteDealConfirm"
              v-tooltip="'Удалить сделку'"
              class="pi pi-trash cursor-pointer ml-2"
            />
          </div>
        </div>
        <div v-if="!isNewDeal" class="mt-2">
          {{ deal.board?.title ?? '-' }}
        </div>
        <div class="mt-2" v-if="!isNewDeal">
          <deal-state-select
            v-if="isEditable && !!state.id"
            v-model="state"
            @change="onStateChange"
            :disable="isNewDeal"
          />
          <span v-else-if="!!deal.state">{{ deal.state.title ?? '-' }}</span>
        </div>
      </div>

      <!-- Меню -->
      <div class="section-tabs flex flex-wrap">
        <div
          v-for="s in sections"
          v-if="(s.isShow ?? true)"
          :key="s.name"
          :class="['section-tab', { 'section-tab--active': section === s.name }]"
          @click="section = s.name"
          v-html="s.title"
        />
      </div>

    <!-- Динамический компонент -->
    <div class="flex-1 overflow-y-auto relative"  :style="{ maxHeight: 'calc(100vh - 295px)' }">
      <component :is="section" :ref="section" />
    </div>

    <!-- Кнопки действий -->
    <div
      v-if="isModified && isEditable"
      class="section-actions-bar"
    >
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
      isDealModified: 'deal/isDealModified',
      departments: 'list/departments',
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
    isModified() {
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
          name: 'MainSection',
          title: 'Общая информация',
        },
        company: {
          name: 'CompanySection',
          title: 'Клиент'
        },
        deal: {
          name: 'DealSection',
          title: 'Сделка'
        },
        files: {
          name: 'FilesSection',
          title: this.dealAttachments.length
            ? 'Документы по компании: ' + this.dealAttachments.length
            : 'Документы по компании',
          isShow: !this.isNewDeal,
        },
        related: {
          name: 'RelatedDealSection',
          title: 'Другие сделки',
          isShow: !this.isNewDeal,
        },
        statistics: {
          name: 'StatisticsSection',
          title: 'Статистика / доп. информация',
        },
        'accounting-documents': {
          name: 'AccountingDocumentsSection',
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
      const sectionName = storage('crm.deals.info-block', 'MainSection')
      this.section = (this.sections[sectionName]?.isShow ?? true) ? sectionName : 'MainSection';
    }
    this.$store.dispatch('list/loadUserEmployees')
    await this.$store.dispatch('list/loadBoardVerbose')
    this.autofill();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealProductType,
      DealSourceChannel,
      section: 'MainSection',
      state: {},
    }
  },
  methods: {
    ...mapMutations({
      fillDealFromBlueprint: 'deal/fillDealFromBlueprint',
      resetDealToOriginal: 'deal/resetDealToOriginal',
      fillDeal: 'deal/fillDeal',
    }),
    ...mapActions({
      loadDealHistory: 'deal/loadDealHistory',
      loadDealMails: 'deal/loadDealMails',
      loadDealCalls: 'deal/loadDealCalls',
      saveDeal: 'deal/saveDeal',
      deleteDeal: 'deal/deleteDeal',
    }),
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
      if (!!this.$refs.accountingDocumentsSection) {
        await this.$refs.accountingDocumentsSection.loadDocuments()
      }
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
        this.section = 'MainSection';
        this.fillDealFromBlueprint()
        await this.loadDealHistory()
        this.autofill();
      }
    },
    'deal.id': {
      immediate: true,
      async handler() {
        this.section = 'MainSection';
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


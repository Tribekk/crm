<template>
  <div
    class="left-block flex flex-col overflow-y-auto relative"
    :class="leftBlockClasses"
  >
    <div class="overflow-y-auto inputs-section h-full">
      <div class="p-4 bg-primary">
        <div class="text-xl">{{ deal.title }}</div>
        <div
          v-if="deal.id"
          class="mt-2"
        >
          #{{ deal.id }}
        </div>
        <div class="mt-2">
          {{ deal.board.title }}
        </div>
        <div>
          <yo-select
            @change="onStateChange"
            v-model="state"
            :list="states"
          />
        </div>
      </div>

      <div class="flex">
        <div
          v-for="s in sections"
          :key="s.name"
          @click="section = s.name"
          class="p-2 px-4 cursor-pointer text-xs"
          :class="{'bg-primary': section === s.name}"
          v-html="s.title"
        />
      </div>

      <!-- Основная информация -->
      <main-section v-if="section === 'main'"/>

      <!-- Список файлов -->
      <files-section v-if="section === 'files'"/>

    </div>
    <div
      v-if="shouldDisplayActions"
      class="p-4 bg-primary absolute bottom-0 w-full flex gap-2"
    >
      <yo-button
        @click="performSave"
        label="Сохранить"
        class-list="btn-sm bg-white text-black"
      />
      <yo-button
        @click="performReset"
        label="Отмена"
        class-list="btn-sm"
      />
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters, mapMutations} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import CrmService from "@/js/api/CRM/CrmService";
import {DealClientType, DealProductType, DealSourceType} from "@app/modules/CRM/Enum/EnumList";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";
import {handleRequestException} from "@app/util/helper";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import SvgShare from "@app/components/svg/SvgShare.vue";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import MainSection from "@app/modules/CRM/Deals/InfoBlock/MainSection.vue";
import FilesSection from "@app/modules/CRM/Deals/InfoBlock/FilesSection.vue";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";

export default {
  name: "InfoBlock",
  components: {
    FilesSection,
    MainSection,
    YoInputDropDownV2,
    SvgShare,
    ContactValues, SvgXCircle, SvgLink, SvgMoreHorizontal, SvgCirclePlus, YoGroupedSelect, YoOgrn, YoSelect
  },
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      dealAttachments: 'deal/dealAttachments',
      deal: 'deal/deal',
      isNewDeal: 'deal/isNewDeal',
      assignableUsers: 'deal/assignableUsers',
      isDealModified: 'deal/isDealModified',
      departments: 'departments',
    }),
    shouldDisplayActions() {
      return this.isDealModified
    },
    leftBlockClasses() {
      return {
        'left-block__is-modified': this.isDealModified,
      }
    },
    sections() {
      return [
        {
          name: 'main',
          title: 'Основная информация'
        },
        {
          name: 'files',
          title: 'Файлы: ' + this.dealAttachments.length
        },
      ];
    },
  },
  created() {
    this.state = this.deal.state;
    this.loadAssignableUsers();
    this.loadBoards();
  },
  data() {
    return {
      DealClientType,
      DealSourceType,
      DealProductType,
      section: localStorage.getItem('crm.deals.info-block') ?? 'main',
      state: null,
      boards: [],
      states: [],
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
        response.forEach(board => {
          this.states.push({disabled: true, label: board.title, value: board.id});
          board.states.forEach(state => {
            this.states.push({label: state.title, value: state.id});
          });
        });
        this.boards = response;
      });
    },
    onStateChange() {
      const boardByState = this.boards.find(board => {
        return !!board.states.find(state => state.id === this.state);
      });
      if (!boardByState) {
        this.state = this.deal.state;
        return;
      }
      this.deal.state = this.state;
      this.deal.board = {
        id: boardByState.id,
        title: boardByState.title,
        type: boardByState.type,
      };
    },
    async performSave() {
      try {
        await this.saveDeal()
        if (this.isNewDeal) {
          await this.$router.replace({name: 'crm-deal', params: {id: deal.id}})
        }
      } catch (e) {
        return handleRequestException(e, this.$toast, true)
      }
      this.$toast.success('Успешно')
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
<style scoped lang="scss">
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

::v-deep(.company-link) {
  color: rgb(var(--color-black));

  & svg {
    height: 1rem;
  }
}

.bg-primary {
  &:hover {
    background: rgb(var(--color-primary));
  }
}

</style>

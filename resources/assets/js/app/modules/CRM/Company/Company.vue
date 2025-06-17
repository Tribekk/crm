<template>
  <div class="h-full">
    <modal
      ref="companyModal"
      :clickOutside="false"
      :scrollable="false"
      class="company-modal"
      position="right"
      size="full"
      @hide="onHideCompany"
    >
      <template v-slot:body>
        <div v-if="shouldDisplayCompany" class="company-layout">
          <button
            @click.prevent="hide"
            v-tooltip="'Закрыть окно'"
            class="close-button"
          >
            <i class="pi pi-times" />
          </button>

          <!-- Левая часть -->
          <div class="company-left">
            <ui-widget-card bg="bg-gray-soft" class="w-full h-full">
              <company-card />
            </ui-widget-card>
          </div>

          <!-- Правая часть -->
          <div class="company-right">
            <ui-widget-card bg="bg-gray-soft" class="w-full h-full">
              <right-block />
            </ui-widget-card>
          </div>
        </div>
      </template>
    </modal>
  </div>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import CompanyCard from "@app/modules/CRM/Company/CompanyCard/CompanyCard.vue";
import RightBlock from "@app/modules/CRM/Company/RightBlock/RightBlock.vue";
import UiWidgetCard from "@app/components/_ui/redesign/UiWidgetCard.vue";
import { mapActions, mapGetters } from "vuex";

export default {
  name: "Company",
  components: {
    Modal,
    CompanyCard,
    RightBlock,
    UiWidgetCard,
  },
  computed: {
    ...mapGetters({
      hasPreviousPage: "hasPreviousPage",
      isCompanyLoaded: "company/isCompanyLoaded",
      isTaskTypesLoaded: "tasks/isTypesLoaded",
    }),
    companyId() {
      return this.$route.params.id;
    },
    isNewCompany() {
      return this.$route.name === "crm-new-company";
    },
    shouldDisplayCompany() {
      return this.isCompanyLoaded && this.isTaskTypesLoaded;
    },
  },
  created() {
    this.loadTaskTypes();
    this.loadAssignableUsers();
  },
  mounted() {
    this.$refs.companyModal.show();
  },
  methods: {
    ...mapActions({
      loadCompany: "company/loadCompany",
      resetCompany: "company/resetCompany",
      loadCompanyHistory: "company/loadCompanyHistory",
      loadCompanyDeals: "company/loadCompanyDeals",
      loadTaskTypes: "tasks/loadTypes",
      loadAssignableUsers: "company/loadAssignableUsers",
    }),
    onHideCompany() {
      if (this.hasPreviousPage) {
        this.$router.go(-1);
      } else {
        this.$router.push({ name: "index" });
      }
    },
    hide() {
      this.$refs.companyModal.hide();
    },
  },
  watch: {
    companyId: {
      immediate: true,
      handler(companyId) {
        if (!this.isNewCompany && companyId) {
          this.loadCompany(this.companyId);
          this.loadCompanyHistory(this.companyId);
          this.loadCompanyDeals(this.companyId);
        } else {
          this.resetCompany();
        }
      },
    },
  },
};
</script>

<style lang="scss" scoped>
@import "@app/styles/overlay-modal";

.company-modal {
  background-color: #fdfdfc;
}

.close-button {
  position: absolute;
  top: 0rem;
  right: 0rem;
  z-index: 10;
  background: transparent;
  border: none;
  font-size: 1.25rem;
  color: #888;
  cursor: pointer;
  transition: color 0.2s ease;

  &:hover {
    color: #000;
  }
}

.company-layout {
  display: flex;
  height: 100%;
  width: 100%;
}

.company-left {
  width: 26rem;        // ~416px
  min-width: 22.5rem;  // ~360px
  max-width: 30rem;    // ~480px
  padding: 0;
  margin: 0;
  display: flex;
  align-items: stretch;
  justify-content: stretch;
  box-sizing: border-box;
}

.company-right {
  flex: 1;
  padding: 0;
  margin: 0;
  display: flex;
  align-items: stretch;
  justify-content: stretch;
  box-sizing: border-box;
}

@media (max-width: 64rem) {
  .company-layout {
    flex-direction: column;
  }

  .company-left,
  .company-right {
    width: 100%;
    max-width: 100%;
    padding: 0;
  }

  .company-right {
    margin-top: 0;
  }

  .close-button {
    top: 1rem;
    right: 1rem;
  }
}
</style>


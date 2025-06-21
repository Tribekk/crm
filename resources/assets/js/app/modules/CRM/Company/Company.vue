<template>
  <div class="h-full">
    <modal
      ref="companyModal"
      :clickOutside="false"
      :scrollable="false"
      position="right"
      size="full"
      @hide="onHideCompany"
    >
      <template v-slot:body>
        <div v-if="shouldDisplayCompany" class="layout">
          <button
            @click.prevent="hide"
            v-tooltip="'Закрыть окно'"
            class="hide-button"
          >
            <i class="pi pi-times" />
          </button>

          <!-- Левая часть -->
          <div class="left-modal-section">
            <ui-widget-card bg="bg-gray-soft" class="w-full h-full">
              <company-card />
            </ui-widget-card>
          </div>

          <!-- Правая часть -->
          <div class="right-modal-section">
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

<style lang="scss">
@import "@app/components/_ui/Modals/Modal/modal-card-style";
</style>


<template>
  <div class="h-full">
    <modal
      @hide="onHideCompany"
      :clickOutside="false"
      :leftClose="true"
      ref="companyModal"
      position="right"
      size="full"
      class="no-padding"
    >
      <template v-slot:body>
        <div
          v-if="shouldDisplayCompany"
          class="flex h-full"
        >
          <left-block/>
          <right-block/>
        </div>
      </template>
    </modal>
  </div>
</template>
<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import LeftBlock from "@app/modules/CRM/Company/LeftBlock/LeftBlock.vue";
import RightBlock from "@app/modules/CRM/Company/RightBlock/RightBlock.vue";
import {mapActions, mapGetters} from "vuex";

export default {
  name: "Company",
  components: {RightBlock, LeftBlock, Modal},
  computed: {
    ...mapGetters({
      hasPreviousPage: 'hasPreviousPage',
      isCompanyLoaded: 'company/isCompanyLoaded',
      isTaskTypesLoaded: 'tasks/isTypesLoaded',
    }),
    companyId() {
      return this.$route.params.id
    },
    shouldDisplayCompany() {
      return this.isCompanyLoaded
        && this.isTaskTypesLoaded
    },
  },
  created() {
    this.loadCompany(this.companyId)
    this.loadCompanyHistory(this.companyId)
    this.loadTaskTypes()
    this.loadAssignableUsers()
  },
  mounted() {
    this.$refs.companyModal.show()
  },
  methods: {
    ...mapActions({
      loadCompany: 'company/loadCompany',
      loadCompanyHistory: 'company/loadCompanyHistory',
      loadTaskTypes: 'tasks/loadTypes',
      loadAssignableUsers: 'company/loadAssignableUsers',
    }),
    onHideCompany() {
      if (this.hasPreviousPage) {
        this.$router.go(-1)
      } else {
        this.$router.push({name: 'index'})
      }
    }
  }
}
</script>
<style scoped lang="scss">
@import "@app/modules/CRM/_styles/overlay-modal";
</style>

<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Организация</div>
      <div class="col-span-2">
        <yo-select
          v-model="deal.organizationId"
          :list="organizations"
          option-key="title"
          value-key="id"
        />
      </div>
    </div>
    <div v-if="!!deal.organizationId">

    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import ApiOrganizationService from "@/js/api/Directories/OrganizationService";

export default {
  name: "AccountingDocumentsSection",
  components: {
    YoSelect
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
    }),
  },
  async created() {
    this.loadOrganizations();
  },
  data() {
    return {
      organizations: [],
    }
  },
  methods: {
    async loadOrganizations() {
      this.organizations = [];
      this.organizations = await ApiOrganizationService.all() ?? [];
    }
  },
}
</script>

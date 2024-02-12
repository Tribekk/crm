<template>
  <div>
    <v-dropdown :placement="'bottom-end'">
      <svg-burger v-if="value.isIndividual"
                  class="mt-2 ml-4 lucide w-6 h-6 text-gray-400 cursor-pointer"
                  v-tooltip="{ content: 'Запрошенный документ' }"
      />
      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content">
            <div @click="$refs.individualUpdateModal.show()" class="dropdown-item">
              Изменить
            </div>
            <div @click="remove" class="dropdown-item">
              Удалить
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
    <individual-update-modal ref="individualUpdateModal" :value="value" />
  </div>
</template>

<script>
import SvgBurger from "@app/components/svg/SvgBurger.vue";
import BidIndividualDocumentService from "@/js/api/Document/BidIndividualDocumentService";
import IndividualUpdateModal from "@app/Page/Bid/_components/Documents/BidDocument/IndividualUpdateModal.vue";

export default {
  name: "IndividualDocument",
  components: {
    IndividualUpdateModal,
    SvgBurger,
  },
  props: {
    value: {
      required: true,
      type: Object,
    },
  },
  methods: {
    async remove() {
      await BidIndividualDocumentService.delete(this.value.id);
      this.$store.commit('bid/removeDocument', {
        package: this.value.type,
        name: this.value.name,
      });
    },
  },
}
</script>


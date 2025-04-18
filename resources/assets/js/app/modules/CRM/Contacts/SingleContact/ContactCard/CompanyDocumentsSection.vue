<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
    </div>
  </div>
</template>
<script>

import {mapGetters} from "vuex";

export default {
  name: "CompanyDocumentsSection",
  props: {
    contact: {
      type: Object,
      required: true
    },
  },
  async mounted() {
  },
  computed: {
    ...mapGetters({
      userId: 'user/id',
    }),
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
        || (!!this.contact.owner_id && this.contact.owner_id !== this.userId)
    },
  },
}
</script>

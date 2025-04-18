<template>
  <div class="p-4 pt-4 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <div class="flex-grow-1 gap-3 flex flex-col">
    </div>
  </div>
</template>
<script>

export default {
  name: "ContactHistory",
  data() {
    return {

    };
  },
  async mounted() {
  },
  computed: {
    contactId() {
      return this.$route.params.id
    },
    isNewContact() {
      return !this.contactId
    },
  },
  methods: {

  },
}
</script>

<template>
  <div class="border-t-2 flex gap-4 mt-4 pt-4">
    <div>
      <label class="text-gray-500">
        Менеджер
      </label>
      <template>
        <div class="flex">
          {{ bid.managerFio ?? 'Отсутствует' }}
        </div>
      </template>
    </div>
  </div>
</template>

<script>

export default {
  name: 'BidItemEmployee',
  props: {
    bid: {
      type: Object,
      required: true,
      default: () => {
        return {
          managerFio: null,
        }
      },
    },
  },
  data() {
    return {
      showModal: false,
    };
  },
  methods: {
    managerFio(id) {
      const manager = this.$store.getters['managersDirectory'].find(item => item.id === id);
      return manager ? manager.fio : null;
    },
  },
}
</script>

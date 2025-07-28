<template>
  <div v-if="calculated">
    <div v-if="banks.length" class="col-span-3 mt-6">
      <h3 class="text-lg font-semibold mb-2">Доступные банки:</h3>
      <ul class="space-y-2">
        <li
          v-for="bank in banks"
          :key="bank.bank.id"
          class="p-2 border rounded bg-gray-50"
        >
          <strong>{{ bank.bank.full_name }}</strong><br />
          ИНН: {{ bank.bank.inn }}<br />
          ОГРН: {{ bank.bank.ogrn }}<br />
          Ставка: <span class="font-semibold">{{ formatRate(bank.rate) }}%</span>
        </li>
      </ul>
    </div>

    <div v-else class="col-span-3 mt-6 text-gray-500 italic">
      Банки не найдены или не соответствуют условиям.
    </div>
  </div>
</template>

<script>
export default {
  name: 'BankResults',
  props: {
    banks: {
      type: Array,
      required: true,
    },
    calculated: {
      type: Boolean,
      default: false,
  },
  },
  methods: {
    formatRate(rate) {
      if (rate === null || rate === undefined || isNaN(rate)) return '—';
      return parseFloat(rate).toFixed(2);
    },
  },
};
</script>

<style scoped>
ul {
  list-style: none;
  padding: 0;
}
</style>

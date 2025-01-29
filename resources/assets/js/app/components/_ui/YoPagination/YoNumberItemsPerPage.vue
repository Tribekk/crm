<template>
  <div class="number-items-per-page">
    <label>Кол-во элементов на странице</label>
    <select v-model="number" class="form-select" @change="update">
      <option disabled>Выбрать</option>
      <option
        v-for="item in items"
        :key="'number-items-per-page-'+item"
        :value="item"
      >
        {{ item }}
      </option>
    </select>
  </div>

</template>

<script>

export default {
  name: "YoNumberItemsPerPage",
  data() {
    return {
      items: [10, 25, 50, 100],
      number: null
    }
  },
  props: {
    value: {
      require: true,
    },
  },
  created() {
    this.number = this.value;
  },
  computed: {},
  methods: {
    update() {
      this.$emit('input', this.number)
    }
  },
  watch: {
    value() {
      this.number = this.value;
    }
  }
}
</script>

<style lang="scss" scoped>
.number-items-per-page {
  display: flex;
  align-items: center;

  label {
    font-size: 14px;
    width: 130px;
    margin-right: 10px;
  }

  select {
    width: 90px;
  }
}

@media (max-width: 480px) {
  .number-items-per-page {
    display: none;
    width: 100%;
    justify-content: space-between;

    label {
      font-size: 16px;
      width: 100%;
    }

    select {
      width: 90px;
    }
  }
}
</style>

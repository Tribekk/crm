<template>
  <div>
    <div class="intro-y box bg-primary-2 p-5">
      <div class="text-lg pb-3">
        Продукты
      </div>
      <div
        v-for="item in Object.values(products)"
        @click="change(item.id)"
        :key="item.id"
        :class="{'box-active-menu-item':product === item.id}"
        class="flex items-center px-3 py-2 rounded-md font-medium text-sm cursor-pointer"
      >
        {{ item.shortTitle }}
      </div>

    </div>

  </div>

</template>

<script>

import { ContractTypesEnum } from "@/js/api/Enums/ContractTypesEnum";

export default {
  name: "LeftProductSelector",
  props: {
    value: {}
  },
  data() {
    return {
      product: null
    }
  },
  created() {
    if (this.value !== null && this.value !== '') {
      this.product = this.value
    }
  },
  computed: {
    products() {
      return ContractTypesEnum
    }
  },
  methods: {
    change(val) {
      this.product = val;
      this.$emit('input', val)
    }
  },
  watch: {
    value() {
      if (this.value !== null && this.value !== '') {
        this.product = this.value
      }
    },
  }
}
</script>

<style lang="scss" scoped>
.contract-type-list {
  overflow-x: auto;

  .contract-type-wrapper {
    display: flex;
    flex-direction: row;
    margin-bottom: 30px;

    .contract-type_item {
      cursor: pointer;
      max-width: 260px;
      display: flex;
      justify-content: center;
      align-items: center;
      flex-direction: row;
      border-radius: 10px;
      border: 1px solid;
      border-color: rgb(var(--color-primary));
      padding: 15px 25px;
      margin-right: 15px;
      color: rgb(var(--color-text-primary));

      &:hover {
        background-color: rgba(var(--color-primary), .5);
        color: rgb(var(--color-gray-700));
      }

      &._active-type {
        background-color: rgb(var(--color-primary));
        color: rgb(var(--color-text-primary));
      }

      .contract-type_icon {
        flex: 1;
        display: flex;
        align-items: center;
        margin-right: 20px;

        svg {
          height: 30px;
          width: 30px;
        }
      }
    }
  }
}

@media (max-width: 480px) {
  .contract-type-list {
    width: 100%;

    .contract-type-wrapper {
      display: inline-flex;

      .contract-type_item {
        flex-direction: column;
        padding: 10px;

        &._kik {
          width: 215px;
        }

        .contract-type_icon {
          margin-right: 0;
          margin-bottom: 10px;

          svg {
          }
        }
      }
    }
  }
}

.dark .contract-type-list .contract-type-wrapper .contract-type_item._active-type {
  background-color: rgb(var(--color-primary));
  color: rgb(var(--color-gray-100));
}
</style>

<template>
  <div class="">
    <div class="contract-type-list">
      <div class="contract-type-wrapper">
        <div
          @click="change(0)"
          :class="{'_active-type':product === 0}"
          class="contract-type_item  "
        >
          <div class="contract-type_icon">
            <svg-state/>
          </div>
          <div class="">
            Банковская гарантия
          </div>
        </div>
        <div
          @click="change(7)"
          :class="{'_active-type':product === 7}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            Кредит на исполнение контракта
          </div>
        </div>
        <div
          @click="change(11)"
          :class="{'_active-type':product === 11}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            Кредит на пополнение оборотных средств
          </div>
        </div>
        <div
          @click="change(13)"
          :class="{'_active-type':product === 13}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-dollar/>
          </div>
          <div class="">
            Коммерческая гарантия
          </div>
        </div>

        <div
          @click="change(17)"
          :class="{'_active-type':product === 17}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            Корпоративная банковская гарантия
          </div>
        </div>

        <div
          @click="change(18)"
          :class="{'_active-type':product === 18}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            Корпоративный кредит
          </div>
        </div>

        <div
          @click="change(19)"
          :class="{'_active-type':product === 19}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            Лизинг
          </div>
        </div>
        <div
          @click="change(21)"
          :class="{'_active-type':product === 21}"
          class="contract-type_item _kik "
        >
          <div class="contract-type_icon">
            <svg-credit/>
          </div>
          <div class="">
            КраудКредит
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import SvgState from "@app/components/svg/SvgState.vue";
import SvgCredit from "@app/components/svg/SvgCredit.vue";
import SvgDollar from "@app/components/svg/SvgDollar.vue";

export default {
  name: "ProductSelector",
  components: { SvgDollar, SvgCredit, SvgState },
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
    gap: 15px;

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
      padding: 15px;
      color: rgb(var(--color-gray-500));

      &:hover {
        background-color: rgba(var(--color-primary),.5);
        color: rgb(var(--color-gray-700));
      }

      &._active-type {
        background-color: rgb(var(--color-primary));
        color: rgb(var(--color-text-on-primary-bg));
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

<template>
  <modal ref="bankSelectorModal">
    <template v-slot:title>
      Выбрать банк
    </template>
    <template v-slot:body>
      <select
        v-model="selectedBankSlug"
        class="form-control">
        <option
          v-for="bank in bankList"
          :key="bank.slug"
          :value="bank.slug"
        >
          {{ bank.title }}
        </option>
      </select>
    </template>
    <template v-slot:footer>
      <button @click="hide" class="btn">Отмена</button>
      <button @click="add" class="btn btn-primary">Добавить</button>
    </template>
  </modal>
</template>

<script>
import Modal from "@/components/_ui/Modals/Modal/Modal";
import {BankSlugsForFilterEnum} from "@/api/Enums/BankSlugEnum";

export default {
  name: "BankChooseModal",
  components: {Modal},
  props: {
    except: {
      type: Array,
      default() {
        return []
      }
    }
  },
  computed: {
    bankList() {
      const filter = item => !this.except.includes(item.slug);
      return Object.values(this.bankSlugEnum).filter(filter);
    }
  },
  data() {
    return {
      selectedBankSlug: null,
      bankSlugEnum: BankSlugsForFilterEnum,
    }
  },
  methods: {
    show() {
      this.selectedBankSlug = this.bankList[0]?.slug;
      this.$refs.bankSelectorModal.show()
    },
    hide() {
      this.$refs.bankSelectorModal.hide()
    },
    add() {
      const bank = this.bankList.find(item => item.slug === this.selectedBankSlug);
      this.$emit('add', bank);
      this.hide();
    },
  }
}
</script>

<style scoped>

</style>

<template>
  <div
    v-click-outside="collapseList"
    class="yo-control yo-dadata"
  >
    <yo-input
      v-bind="$attrs"
      v-model="addressString"
      @input="onInput"
      @focus="onFocus"
      @blur="onBlur"
      :placeholder="placeholder"
      :disabled="disabled"
    />
    <div
      v-if="expanded"
      class="yo-dadata-dropdown__list-wrapper">
      <div class="yo-dadata-dropdown__list">
        <div v-if="isLoading"
             class="yo-dadata-dropdown__list-item">
          Загрузка...
        </div>
        <div v-else-if="!isLoading && !hasSuggestions"
             class="yo-dadata-dropdown__list-item">
          Нет данных...
        </div>
        <template v-else>
          <div
            v-for="address in addressList"
            @click="selectAddress(address)"
            :key="address.str"
            class="yo-dadata-dropdown__list-item">
            {{ address.strOrigin }}
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script>

import _ from 'lodash';
import YoInput from "@app/components/_ui/YoInput.vue";
import vClickOutside from 'v-click-outside';
import ApiAddressService from "@/js/api/AddressService";
import RulesMixin from '@app/components/_ui/Specific/mixins/rules';

export default {
  name: "YoDaData",
  components: {YoInput},
  mixins: [RulesMixin],
  directives: {
    clickOutside: vClickOutside.directive,
  },
  props: {
    /**
     * Объект адреса
     */
    value: {
      required: true,
    },
    placeholder: {
      required: false,
      default: () => {
        return 'Введите адрес';
      }
    },
    disabled: {
      type: Boolean,
      default: false
    }
  },
  computed: {
    hasSuggestions() {
      return !_.isEmpty(this.addressList);
    },
    addressString: {
      get() {
        return this.value?.str || this.value?.strOrigin || '';
      },
      set(addressString) {
        this.value.str = addressString;
      }
    }
  },
  data() {
    return {
      /**
       * Формат адреса соответствует объекту \App\Models\Base\Address а бэке
       */
      address: {},
      // Последний полностью успешно загруженный адрес
      lastFilledAddress: {},
      addressList: [],
      expanded: false,
      isLoading: false,
      debounce: null,
      // Выбран ли адрес из выпадающего списка
      isAddressSelected: false,
    }
  },
  created() {
    this.address = this.value || {};
    this.debounce = _.debounce(this.getSuggestions, 700, {trailing: true});
    this.lastFilledAddress = _.cloneDeep(this.address);
  },
  methods: {
    search() {
      if (!this.addressString) {
        return;
      }
      this.expandList();
      this.isLoading = true;
      this.debounce();
    },
    getSuggestions() {
      return ApiAddressService.getAddressSuggestions(this.addressString)
        .then(list => {
          this.addressList = list;
        })
        .catch(error => {
          console.error(error);
          this.addressList = [];
        })
        .finally(() => this.isLoading = false);
    },
    onInput(value) {
      if (value === this.lastFilledAddress.str) {
        this.address = _.cloneDeep(this.lastFilledAddress);
        this.$emit('input', this.address);
      } else {
        this.address = {};
        this.$set(this.address, 'strOrigin', value);
        this.$set(this.address, 'str', value);
        this.$set(this.address, 'isVerified', false);
        this.$emit('input', this.address);
      }
      this.search();
    },
    onFocus() {
      if (this.hasSuggestions) {
        this.expandList();
      }
      this.$emit('focus');
    },
    onBlur() {
      this.$emit('blur');
    },

    selectAddress(address) {
      this.addressString = address.str || address.strOrigin || null;
      this.address = address;
      this.$emit('input', address);
      this.collapseList();
      this.lastFilledAddress = _.cloneDeep(this.address);
    },

    collapseList() {
      this.expanded = false;
    },

    expandList() {
      this.expanded = true;
    },

  }
}
</script>
<style lang="scss" scoped>
.yo-dadata-dropdown__list-wrapper {
  position: relative;

  .yo-dadata-dropdown__list {
    position: absolute;
    width: 100%;
    border: 1px solid;
    border-top: none;
    border-bottom-left-radius: 8px;
    border-bottom-right-radius: 8px;
    background: rgb(var(--color-gray-50));
    border-color: rgb(var(--color-yellow-800));
    z-index: 4;

    .yo-dadata-dropdown__list-item {
      padding: 10px;
      cursor: pointer;

      &:hover {
        background: rgb(var(--color-gray-50));
      }
    }
  }
}
</style>

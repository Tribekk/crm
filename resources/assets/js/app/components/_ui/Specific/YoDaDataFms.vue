<template>
  <div
    v-click-outside="collapseList"
    class="yo-control yo-dadata"
  >
    <yo-input
      v-model="model"
      v-bind="$attrs"
      v-mask="['###-###']"
      @input="onInput"
      @focus="onFocus"
      @blur="onBlur"
      :placeholder="placeholder"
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
            v-for="fms in fmsList"
            @click="selectFms(fms)"
            :key="fms.code"
            class="yo-dadata-dropdown__list-item">
            {{ fms.name }}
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
import {mask} from 'vue-the-mask';
import { length } from "vee-validate/dist/rules";
import {extend} from "vee-validate";

extend("length", length)

export default {
  name: "YoDaDataFms",
  components: {YoInput},
  mixins: [RulesMixin],
  directives: {
    clickOutside: vClickOutside.directive,
    mask,
  },
  props: {
    /**
     * Объект адреса
     */
    value: {
      required: true,
    },
    /**
     * Данные ФМС {name, code}
     */
    fms: {
      required: false,
    },
    placeholder: {
      required: false,
      default: () => {
        return 'Введите код подразделения';
      }
    }
  },
  computed: {
    model: {
      get() {
        return this.value;
      },
      set(value) {
        this.$emit('input', value);
      }
    },
    hasSuggestions() {
      return !_.isEmpty(this.fmsList);
    },
    rules() {
      return {length: 7};
    },
  },
  data() {
    return {
      // Последнее успешно загруженное ФМС
      lastFilledFms: {},
      fmsList: [],
      expanded: false,
      isLoading: false,
      debounce: null
    }
  },
  created() {
    this.debounce = _.debounce(this.getSuggestions, 700, {trailing: true});
  },
  methods: {
    search() {
      if (!this.model) {
        return;
      }
      this.expandList();
      this.isLoading = true;
      this.debounce();
    },
    getSuggestions() {
      return ApiAddressService.getFmsSuggestions(this.model)
        .then(list => {
          this.fmsList = list;
        })
        .catch(error => {
          console.error(error);
          this.fmsList = [];
        })
        .finally(() => this.isLoading = false);
    },
    onInput(value) {
      if (value === this.lastFilledFms.code) {
        this.$emit('update:fms', this.lastFilledFms);
      } else {
        this.$emit('update:fms', {});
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
    selectFms(fms) {
      this.model = fms.code;
      this.$emit('update:fms', fms);
      this.collapseList();
      this.lastFilledFms = _.cloneDeep(fms)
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
        background: var(--color-gray-50);
      }
    }
  }
}
</style>

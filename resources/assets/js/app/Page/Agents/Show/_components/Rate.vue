<template>
  <div>
    <ValidationObserver ref="updateRateForm">
      <div class="grid grid-cols-12 gap-x-5">
        <div class="col-span-12">
          <div class="form-group">
            <label>Коэффициент интегратора (% годовых)</label>
            <validation-provider :name="`rates.${rate.bankSlug}.${index}.integratorFactor`" rules="required" v-slot="v">
              <div class="input-group">
                <currency-input
                  v-model="rate.integratorFactor"
                  :disabled="!isEditable"
                  :class="{_error:v.failed}"
                  pattern="\d*"
                  type="text"
                  class="form-control"
                  autocomplete="off"
                />
                <span class="error_text">{{ v.errors[0] }}</span>
              </div>
            </validation-provider>
          </div>
        </div>
        <div class="col-span-12 md:col-span-6">
          <div class="form-group">
            <label>Ставка</label>
            <validation-provider name="startRate" rules="required" v-slot="v">
              <div class="input-group">
                <input
                  v-model.number="rate.startRate"
                  :disabled="!isEditable"
                  :class="{_error:v.failed}"
                  type="text"
                  class="form-control"
                  autocomplete="off"
                >
                <span class="error_text">{{ v.errors[0] }}</span>
              </div>
            </validation-provider>
          </div>
        </div>
        <div class="col-span-12 md:col-span-6">
          <div class="form-group">
            <label>Процент от превышения</label>
            <validation-provider name="excess" rules="required" v-slot="v">
              <div class="input-group">
                <input
                  v-model.number="rate.excess"
                  :disabled="!isEditable"
                  :class="{_error:v.failed}"
                  type="text"
                  class="form-control"
                  autocomplete="off"
                >
                <span class="error_text">{{ v.errors[0] }}</span>
              </div>
            </validation-provider>
          </div>
        </div>

      </div>
    </ValidationObserver>
  </div>
</template>

<script>
import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { required } from 'vee-validate/dist/rules';
import ru_not from '@/util/validate/messages-empty.json';

localize('ru_not', ru_not);
extend('required', required);

export default {
  name: 'Rate',
  components: { ValidationProvider, ValidationObserver },
  props: {
    rate: {},
    isEditable: {
      required: false,
      type: Boolean,
    },
    index: {
      required: true,
    }
  },
};
</script>

<style lang="scss" scoped>
.rate-row {
  padding: 10px 15px;
  font-size: 1rem;

  .rate-id {
  }

  .rate-title {
  }

  .rate-percent {
  }
}
</style>

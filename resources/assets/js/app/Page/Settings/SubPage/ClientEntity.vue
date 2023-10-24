<template>
  <validation-observer ref="validationObserver" class="box" tag="div" id="agentProfileEntity">
    <div class="flex items-center px-5 py-5 sm:py-3 border-b">
      <h2 class="font-medium text-base mr-auto">
        Профиль
      </h2>
    </div>
    <div class="p-5">
      <div class="grid grid-cols-12 gap-2">
        <div class="col-span-12 2xl:col-span-7">
          <yo-validation v-slot="validation" :rules="{required: true}">
            <yo-input
              v-model="client.fullName"
              :has-errors="validation.hasErrors"
              label="Полное наименование"
            />
          </yo-validation>
        </div>
        <div class="col-span-12 sm:col-span-6 2xl:col-span-3">
          <yo-validation v-slot="validation" :rules="{required: true, validInn: true}">
            <yo-inn
              v-model="client.inn"
              :has-errors="validation.hasErrors"
              label="ИНН"
            />
          </yo-validation>
        </div>
      </div>

    </div>
    <div class="p-5">
      <button type="button" @click="saveMainInfo" class="btn btn-primary">Сохранить</button>
      <button type="button" @click="resetForm" class="btn ml-4">Отмена</button>
    </div>
  </validation-observer>
</template>

<script>
import YoValidation from "@app/components/_ui/YoValidation.vue";
import {extend, localize, ValidationObserver} from "vee-validate";
import {validInn} from "@app/util/validate/custom-rules";
import ru_not from "@app/util/validate/messages-empty.json";
import YoInput from "@app/components/_ui/YoInput.vue";
import {regex, required} from "vee-validate/dist/rules";
import YoInn from "@app/components/_ui/Specific/YoInn.vue";
import ApiClientService from "@/js/api/Client/ClientService";

extend("validInn", validInn);
extend("required", required);
extend("regex", regex);
localize("ru_not", ru_not);

export default {
  name: "ClientEntity",
  components: {YoInn, YoInput, YoValidation, ValidationObserver},
  data() {
    return {
      originClient: {},
      client: {}
    }
  },
  created() {
    this.loadMainInfo();
  },
  methods: {
    async loadMainInfo() {
      const data = await ApiClientService.getAuthClient()
      if (data) {
        this.client = {...data};
        this.originClient = {...data};
      }
    },
    async saveMainInfo() {
      const passed = await this.$refs.validationObserver.validate();
      if (!passed) {
        return;
      }

      this.$loader.show();
      try {
        const result = await ApiClientService.updateAuthClient(this.client);
        if (result) {
          this.originClient = {...this.client};
          this.$toast.success('Изменения сохранены');
        }
      } catch (e) {
        this.$toast.error('Произошла ошибка');
        console.error(e);
      }
      this.$loader.hide();
    },
    async resetForm() {
      this.client = {...this.originClient};
    },
  },
}
</script>

<style scoped>

</style>

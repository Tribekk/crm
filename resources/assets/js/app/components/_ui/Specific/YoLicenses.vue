<template>
  <div>
    <div
      v-for="license in value"
      :key="license.officialNum"
      class="row"
    >
      <div class="col-md-4">
        <yo-input
          v-model="license.officialNum"
          disabled="true"
          label="№ лицензии"
        />
      </div>
      <div class="col-md-4">
        <yo-input
          v-model="license.dateStart"
          disabled="true"
          label="Дата выдачи"
        />
      </div>
      <div class="col-md-4">
        <yo-input
          v-model="license.dateEnd"
          disabled="true"
          label="Срок действия"
        />
      </div>
      <div class="col-12">
        <yo-input
          v-model="license.issuerName"
          disabled="true"
          label="Кем выдана"
        />
      </div>
      <div v-if="license.services" class="col-12 services-column">
        <h6 class="mt-4">
          Лицензируемая деятельность
        </h6>
        <ul>
          <li v-for="(license, index) in license.services" :key="index">
            {{ license }}
          </li>
        </ul>
      </div>
    </div>
  </div>
</template>

<script>
import YoInput from "@app/components/_ui/YoInput.vue";

export default {
  name: "YoLicenses",
  components: {YoInput},
  props: {
    value: {
      required: false,
      default: () => {
        return [];
      }
    }
  }
}
</script>
<style lang="scss" scoped>
.row {
  padding: 20px 0;
  border-radius: 8px;

  & + .row {
    margin-top: 10px;
  }
}
</style>

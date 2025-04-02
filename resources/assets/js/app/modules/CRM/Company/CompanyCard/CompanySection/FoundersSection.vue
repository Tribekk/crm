<template>
  <div>

  </div>
</template>
<script>

import {mapGetters, mapMutations} from "vuex";
import {isIp} from "@app/util/helper";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";

export default {
  name: "FoundersSection",
  data() {
    return {

    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
    }),
  },
  methods: {

  },
}
</script>

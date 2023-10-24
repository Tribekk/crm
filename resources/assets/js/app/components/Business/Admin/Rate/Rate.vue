<template>
  <div class="content-wrapper">
    <div
      class="card __inline-form"
    >
      <div class="card-head cursor-pointer">
        <div class="card_head_t">
          <div class="card-head_title">
            Ставка
          </div>
          <div class="card-head_description">
            КВ, % от превышения, гриды
          </div>
        </div>
        <div class="card-head_icon-block">
          <svg-percent/>
        </div>
      </div>
      <div class="card-content __b-top">
        <div class="card-row __between">
          <rates v-if="agent" :agent="agent"/>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import Rates from "@app/modules/Admin/Agents/Show/Rates";
import SvgPercent from "@app/components/svg/SvgPercent.vue";
import mixin from "@app/modules/Admin/Agents/Show/mixin";

export default {
  name: "Rate",
  mixins: [mixin],
  components: {SvgPercent, Rates},
  props: {
    agent: {
      type: Object
    },
  },
}
</script>

<style scoped>

</style>

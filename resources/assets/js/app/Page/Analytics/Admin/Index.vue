<template>
  <div class="content">
    <div class=" mt-4">
      <ul class="nav nav-tabs" role="tablist">
        <li class="nav-item" role="presentation">
          <button
            @click="section=0"
            :class="{active:section===0}"
            class="nav-link w-full py-2 cursor-pointer"
            type="button"
            role="tab"
            aria-selected="true"
          >
            Заработок
          </button>
        </li>
        <li class="nav-item" role="presentation">
          <button
            @click="section=1"
            :class="{active:section===1}"
            class="nav-link w-full py-2 cursor-pointer"
            type="button"
            role="tab"
          >
            Digital
          </button>
        </li>
      </ul>

      <div class="tab-content w-full border-l border-r border-b">
        <div class="tab-pane p-5 active" role="tabpanel">
          <base-analytic
            v-show="section===0"
          />
          <digital-analytic
            v-show="section===1"
          />
        </div>
      </div>

    </div>
  </div>
</template>

<script>

import BaseAnalytic from "./_components/BaseAnalytic.vue";
import DigitalAnalytic from "./_components/DigitalAnalytic.vue";

export default {
  name: "Index",
  components: {DigitalAnalytic, BaseAnalytic},

  data() {
    return {
      section: 0
    }
  },
  created() {
  },

}
</script>

<style>
.trigger {
  width: 100%;
}
</style>

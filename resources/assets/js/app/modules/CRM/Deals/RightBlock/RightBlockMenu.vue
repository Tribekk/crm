<template>
  <div class="flex right-block-menu p-4 pr-16">
    <button class="btn btn-sm" :class="{'btn-primary': section === 'main'}" @click="select('main')">
      История сделки
    </button>
    <button
      v-for="mail in dealMails"
      @click="select(mail.email)"
      class="btn btn-sm ml-4 block-menu-item"
      :class="{'pr-4': mail.items.length !== 0, 'btn-primary': section === mail.email }"
    >
      {{ mail.email }}
      <div
        v-if="mail.items.length !== 0"
        class="ml-4 text-sm badge badge-circle counter badge-primary"
      >
        {{ mail.items.length > 99 ? '99+' : mail.items.length }}
      </div>
    </button>
  </div>
</template>
<script>
import {mapGetters} from "vuex";

export default {
  name: "RightBlockMenu",
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealMails: 'deal/dealMails',
    }),
  },
  data() {
    return {
      section: 'main',
    }
  },
  methods: {
    select(section) {
      this.section = section;
      this.$emit('change', section);
    }
  }
}
</script>

<style lang="scss" scoped>
.block-menu-item {
  position: relative;
}

.counter {
  position: absolute;
  top: -12px;
  right: -12px;
}
</style>

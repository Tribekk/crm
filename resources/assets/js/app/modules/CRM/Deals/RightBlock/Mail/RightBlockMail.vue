<template>
  <div>
    <div
      v-for="mail in mails"
      class="flex"
      :class="{'justify-end': mail.to === value}"
    >
      <div class="mail-item" :class="{'mail-item-to': mail.to === value}">
        <div class="mail-item-body p-4">
          <b>{{ mail.subject }}</b>
          <hr class="my-2"/>
          {{ mail.body }}
        </div>
        <div class="mail-item-date text-right p-1 text-sm text-gray-400">
          {{ mail.date | dateTimeFilterAwesome }}
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {mapGetters} from "vuex";
import {dateTimeFilterAwesome} from "@app/util/filters";

export default {
  name: "RightBlockMail",
  props: {
    value: {
      type: String,
      required: true,
    }
  },
  computed: {
    ...mapGetters({
      dealMails: 'deal/dealMails',
    }),
    mails() {
      return this.dealMails.find(item => item.email === this.value).items ?? [];
    }
  },
  data() {
    return {}
  },
  filters: {
    dateTimeFilterAwesome
  }
}
</script>

<style lang="scss">
.mail-item {
  max-width: 45%;
  .mail-item-body {
    background: rgb(var(--color-white));
    border-radius: 16px;
  }

  &.mail-item-to {
    .mail-item-body {
      background: rgb(var(--color-primary));
      color: rgb(var(--color-white));
    }
  }
}
</style>

<template>
  <div>
    <div v-if="mails.length === 0 && dealMailsMessage" class="alert alert-secondary">
      {{ dealMailsMessage }}
    </div>
    <div v-else-if="mails.length === 0" class="alert alert-secondary">
      Электронных сообщений с адресатом <b>{{ value }}</b> не обнаружено
    </div>
    <div
      v-for="mail in mails"
      class="flex mt-4"
      :class="{'justify-end': mail.to === value}"
    >
      <div class="mail-item" :class="{'mail-item-to': mail.to === value}">
        <div class="mail-item-body p-4">
          <b>{{ mail.subject }}</b>
          <hr class="my-2"/>
          <div v-html="mail.body" />
          <template v-if="mail.attachments.length > 0">
            <hr class="my-2"/>
            <div class="flex items-center">
              <button
                v-for="attachment in mail.attachments"
                @click="download(attachment)"
                class="btn btn-sm btn-link p-0 text-decoration-underline mr-2"
              >
                {{ attachment.title }}
              </button>
            </div>
          </template>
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
import {dateTimeFilterAwesome} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";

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
      deal: 'deal/deal',
      dealMails: 'deal/dealMails',
      dealMailsMessage: 'deal/dealMailsMessage',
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
  },
  methods: {
    download(attachment) {
      CrmService.downloadDealMailAttachment(this.deal.id, attachment);
    },
  },
}
</script>

<style lang="scss">
.mail-item {
  max-width: 75%;
  .mail-item-body {
    background: rgb(var(--color-white));
    border-radius: 16px;
    * {
      font-size: 0.875rem;
      line-height: 1.25rem;
      color: rgb(var(--color-black));
      background: initial;
    }
    img {
      max-width: 100%;
    }
  }

  &.mail-item-to {
    .mail-item-body {
      background: rgb(var(--color-primary));
      color: rgb(var(--color-white));
      * {
        font-size: 0.875rem;
        line-height: 1.25rem;
        color: rgb(var(--color-white));
      }
    }
  }
}
</style>

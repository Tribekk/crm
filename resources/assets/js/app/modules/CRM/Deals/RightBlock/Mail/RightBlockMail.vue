<template>
  <div>
    <div class="flex flex-wrap gap-1 right-block-menu px-4">
      <button
        v-for="mail in dealMails"
        @click="current = mail.email"
        class="btn btn-sm block-menu-item"
        :class="{
          'pr-4': mail.items.length !== 0,
          'mr-3': mail.items.length !== 0,
          'btn-primary': current === mail.email
        }"
      >
        {{ mail.email }}
        <div v-if="mail.items.length !== 0" class="text-sm badge badge-circle counter badge-primary-2">
          {{ mail.items.length > 99 ? '99+' : mail.items.length }}
        </div>
      </button>
    </div>
    <template v-if="!!current">
      <div v-if="mails.length === 0 && dealMailsMessage" class="alert alert-secondary mt-4">
        {{ dealMailsMessage }}
      </div>
      <div v-else-if="mails.length === 0" class="alert alert-secondary mt-4">
        Электронных сообщений с адресатом <b>{{ current }}</b> не обнаружено
      </div>
      <div
        v-for="mail in mails"
        class="flex mt-4"
        :class="{'justify-end': mail.to === current}"
      >
        <div class="mail-item" :class="{'mail-item-to': mail.to === current}">
          <div class="mail-item-body p-4">
            <b>{{ mail.subject }}</b>
            <hr class="my-2"/>
            <div v-html="mail.body"/>
            <template v-if="mail.attachments.length > 0">
              <hr class="my-2"/>
              <div class="flex items-center flex-wrap">
                <a
                  v-for="attachment in mail.attachments"
                  :href="href(attachment)"
                  target="_blank"
                  class="btn btn-sm btn-link p-0 text-decoration-underline mr-4 mb-2"
                >
                  {{ attachment.title }}
                </a>
<!--                <button-->
<!--                  v-for="attachment in mail.attachments"-->
<!--                  @click="download(attachment)"-->
<!--                  class="btn btn-sm btn-link p-0 text-decoration-underline mr-2"-->
<!--                >-->
<!--                  {{ attachment.title }}-->
<!--                </button>-->
              </div>
            </template>
          </div>
          <div class="mail-item-date text-right p-1 text-sm text-gray-400">
            {{ mail.date | dateTimeFilterAwesome }}
          </div>
        </div>
      </div>
    </template>


  </div>
</template>
<script>
import {mapGetters} from "vuex";
import {dateTimeFilterAwesome} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "RightBlockMail",
  data() {
    return {
      current: null,
    }
  },
  mounted() {
    this.current = this.dealMails[0]?.email ?? null
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealMails: 'deal/dealMails',
      dealMailsMessage: 'deal/dealMailsMessage',
    }),
    mails() {
      return this.dealMails.find(item => item.email === this.current).items ?? [];
    }
  },
  filters: {
    dateTimeFilterAwesome
  },
  methods: {
    download(attachment) {
      CrmService.downloadDealMailAttachment(this.deal.id, attachment);
    },
    href(attachment) {
      console.log(`crm/v1/deal/${this.deal.id}/mails/attachment/${attachment.id}?t=${Date.now()}`)
      return `crm/v1/deal/${this.deal.id}/mails/attachment/${attachment.id}?t=${Date.now()}`;
    },
  },
}
</script>

<style lang="scss">
.block-menu-item {
  position: relative;
}

.counter {
  position: absolute;
  top: -12px;
  right: -12px;
  z-index: 11;
}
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

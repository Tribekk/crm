<template>
  <div class="flex gap-1 p-2 flex-col event-block">
    <div class="flex gap-3">
      <div class="text-gray-400">
        {{ record.createdAt | dateTimeSeconds }}
      </div>
      <div v-if="record.content.status_before">
        Заявка YoFin
        <a :href="record.content.link" class="text-decoration-underline text-black"
           target="_blank">№{{ record.content.bidId }}</a> изменила статус
        <br>Банк "{{ record.content.bank | bankName }}"
        <br>
        <div class="flex items-center">
          <b>{{ record.content.status_before | statusTitle }}</b>
          <i class="pi pi-angle-right mx-2"></i>
          <b>{{ record.content.status | statusTitle }}</b>
        </div>
      </div>
      <div v-else>
        Заявка YoFin
        <a :href="record.content.link" class="text-decoration-underline text-black"
           target="_blank">№{{ record.content.bidId }}</a>
        получила статус <b>"{{ record.content.status | statusTitle }}"</b>
        <br>Банк "{{ record.content.bank | bankName }}"
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";
import {BidStatusesEnum} from "@/js/api/Enums/BidStatusesEnum";

export default {
  name: "BidStatusChangeEvents",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
    bankName(slug) {
      if (!slug) return '-';
      const bank = Object.values(BankSlugsEnum).find(item => item.slug === slug)
      if (bank) {
        return bank.title
      }
      return '-'
    },
    statusTitle(statusId) {
      const status = Object.values(BidStatusesEnum).find(item => item.id === parseInt(statusId, 10));
      return status === undefined ? '-' : status.title;
    },
  },
  props: {
    record: {
      required: true,
      type: Object,
    }
  },
}
</script>


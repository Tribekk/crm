<template>
  <div>
    <!-- Номер и наименование клиента, закупка -->
    <div>
      <div class="flex items-center">
        <div class="flex flex-wrap flex-col">
          <div class="nowrap flex items-center">
            <router-link
              class="bid-number text-lg text-inherit"
              :to="{ name: 'client-bid-new', params: {id: bid.id} }"
            >
              {{ bid.number }}
            </router-link>
            <svg-clipboard
              @click.prevent
              v-tooltip="{ content: 'Скопировать' }"
              v-clipboard="() => bid.number"
              v-clipboard:success="() => { $toast.success('Номер заявки скопирован') }"
              height="14"
              width="14"
              class="ml-2 hidden sm:block cursor-pointer"
            />
          </div>
          <div>
            <div class="nowrap flex items-center">
              <span class="truncate principal-name text-sm">
                {{ bid.principal.shortName }}
              </span>
              <span class="nowrap flex items-center text-xs text-gray-500 ml-2">
                (ИНН {{ bid.principal.inn }})
              </span>
              <svg-clipboard
                @click.prevent
                v-tooltip="{ content: 'Скопировать' }"
                v-clipboard="() => bid.principal.inn"
                v-clipboard:success="() => { $toast.success('Клиент скопирован') }"
                height="14"
                width="14"
                class="text-gray-500 ml-2 hidden sm:block cursor-pointer"
              />
            </div>
          </div>
          <div
            v-if="bid.purchase"
            class="nowrap flex items-center mt-2"
          >
            <img src="@/images/emblem_gold.svg" height="16" class="mr-2">
            {{ bid.purchase }}
            <svg-clipboard
              @click.prevent
              v-tooltip="{ content: 'Скопировать номер закупки' }"
              v-clipboard="() => bid.purchase"
              v-clipboard:success="() => { $toast.success('Номер закупки скопирован') }"
              height="16"
              class="text-gray-500 ml-2 hidden sm:inline-block cursor-pointer"
            />
          </div>
        </div>
      </div>
    </div>
    <!-- Сумма и срок -->
    <div>
      <div class="flex flex-wrap mt-3 gap-4">
        <div>
          <label class="text-gray-500">
            Сумма
          </label>
          <div class=" text-lg">
            {{ bid.execSum | priceFormat }}
          </div>
        </div>
        <div>
          <label class="text-gray-500">
            Срок
          </label>
          <div class=" text-lg">
            {{ bid.bgDays | daysFormat }}
          </div>
        </div>
      </div>
    </div>
    <!-- Статус, продукт, тип заявки -->
    <div class="flex flex-wrap gap-2 mt-4">
      <div :class="statusStyle" class="tag tag-sm">
        {{ statusTitle }}
      </div>
      <div class="tag tag-sm bg-primary">
        {{ contractTypeTitle }}
      </div>
      <div class="tag tag-sm bg-primary">
        {{ bgTypeTitle }}
      </div>
    </div>
    <!-- Создана, выдана, комментарии и чат -->
    <div class="flex flex-wrap gap-6 mt-4">
      <div>
        <label class="text-gray-500">
          Создана
        </label>
        <div class="text-sm">
          {{ bid.createdAt | dateFormat }}
        </div>
      </div>
      <div v-if="bid.releaseDate">
        <label class="text-gray-500">
          Выдана
        </label>
        <div class="text-sm text-center">
          {{ bid.releaseDate | dateFormatNotTime }}
        </div>
      </div>
      <!-- Комментарии в заявке -->
      <div @click="showAddCommentModal()">
        <bid-comments :value="commentCount"/>
      </div>
      <!-- Сообщения чата -->
      <router-link
        :to="{ name: 'client-bid-new-discussions', params:{ id: bid.id } }"
        exact-active-class="active"
        exact
      >
        <bid-chat :value="messageCount"/>
      </router-link>
    </div>
  </div>
</template>

<script>

import SvgClipboard from "@app/components/svg/SvgClipboard.vue";
import {daysFilter, priceFilter} from "@app/util/filters";
import {getBidStatusesTitle} from "@/js/api/Enums/BidStatusesEnum";
import {getContractTypeName} from "@/js/api/Enums/ContractTypesEnum";
import {BidStatusEnum} from "@/js/api/Enums/EnumList";
import {BgTypesEnum} from "@/js/api/Enums/BgTypesEnum";
import BidChat from "@app/Page/Bid/_components/BidChat.vue";
import SvgCalendarCheckOutline from "@app/components/svg/SvgCalendarCheckOutline.vue";
import BidComments from "@app/Page/Bid/_components/BidComments.vue";
import {format, parseISO} from "date-fns";

export default {
  name: 'BidItemContent',
  components: {BidComments, SvgCalendarCheckOutline, BidChat, SvgClipboard},
  props: {
    bid: {
      type: [Object],
      required: true,
    },
    commentCount: {
      type: [Number, null],
      required: false,
      default: null,
    },
    messageCount: {
      type: [Number, null],
      required: false,
      default: null,
    },
  },
  filters: {
    priceFormat(v, replaceNull = false) {
      if (!v && replaceNull) return '-'
      return priceFilter(v)
    },
    daysFormat(v) {
      if (!v) return '-'
      return daysFilter(v)
    },
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy HH:mm');
    },
    dateFormatNotTime(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy');
    },
  },
  computed: {
    statusTitle() {
      return this.getBidStatusesTitle(this.bid.status);
    },
    statusStyle() {
      if (
        this.bid.status === BidStatusEnum.STATUS_DRAFT.id
        || this.bid.status === BidStatusEnum.STATUS_PASSED_TO_BANK.id
        || this.bid.status === BidStatusEnum.STATUS_REVIEW.id
      ) {
        return 'tag_bg-info'
      }
      if (
        this.bid.status === BidStatusEnum.STATUS_RETURNED_TO_REWORK.id
      ) {
        return 'tag_bg-warning'
      }
      if (
        this.bid.status === BidStatusEnum.STATUS_PROPOSAL_PREPARATION.id
        || this.bid.status === BidStatusEnum.STATUS_PROPOSAL_SENT.id
        || this.bid.status === BidStatusEnum.STATUS_PROPOSAL_ACCEPTED.id
        || this.bid.status === BidStatusEnum.STATUS_RELEASED.id
        || this.bid.status === BidStatusEnum.STATUS_WAITING_SIGNING.id
      ) {
        return 'tag_bg-success'
      }
      if (
        this.bid.status === BidStatusEnum.STATUS_BANK_DECLINED.id
        || this.bid.status === BidStatusEnum.STATUS_PRESCORE_DECLINED.id
        || this.bid.status === BidStatusEnum.STATUS_REMOVED.id
      ) {
        return 'tag_bg-danger'
      }
      return 'tag_default'
    },
    contractTypeTitle() {
      return this.getContractTypeName(this.bid.contractType);
    },
    bgTypeTitle() {
      const bgType = Object.values(BgTypesEnum).find(item => item.id === parseInt(this.bid.bgType, 10));
      return bgType === undefined ? 'Не определен' : bgType.name;
    },
  },
  methods: {
    getBidStatusesTitle,
    getContractTypeName,
    showAddCommentModal() {
      this.$emit('onComment');
    },
  },
};
</script>


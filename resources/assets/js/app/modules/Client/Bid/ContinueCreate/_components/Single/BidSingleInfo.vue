<template>
  <div v-if="isBidLoaded">

    <div class="flex items-center justify-start px-6 py-6 pb-16 bg-primary">
      <div class="">
        <h2 class="font-medium text-2xl mr-auto dark:text-gray-50">
          Заявка № {{ bid.numberRequest }}
        </h2>
      </div>
      <div class="ml-auto">
        <div
          @click="removeBidConfirm"
          title="Удалить заявку"
          class="btn btn-danger btn-sm cursor-pointer flex items-center"
        >
          <svg-trash class="lucide w-4 h-4 mr-2"/>
          Удалить
        </div>
      </div>
    </div>

    <div class="px-2 md:px-6 -mt-10">
      <div class="intro-y box p-6 flex justify-space-between flex-col md:flex-row">
        <div class="truncate sm:whitespace-normal flex items-center bid-info-item">
          <div class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-rub/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Сумма заявки
            </h6>
            <h6 class="font-medium text-lg">
              {{ bid.execSum | priceFormat }}
            </h6>
          </div>
        </div>
        <div class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item">
          <div class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-calendar/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Срок
            </h6>
            <h6 class="font-medium text-lg">
              {{ bid.bgDays | daysFormat }}
            </h6>
          </div>
        </div>
        <div class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item">
          <div class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-user/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Клиент
            </h6>
            <h6
              v-tooltip="bid.entity?.shortName"
              class="font-medium text-lg truncate"
            >
              {{ bid.entity?.shortName || '-'}}
            </h6>
          </div>
        </div>
        <div class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item">
          <div class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-short-info />
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Продукт
            </h6>
            <h6 v-if="bid.contractType !== undefined" class="font-medium text-lg truncate">
              {{ ContractTypeEnum.from(bid.contractType).getShortTitle() }}
            </h6>
          </div>
        </div>
        <div class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item">
          <div class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-short-info />
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Тип
            </h6>
            <h6
                  v-if="bid.bgType !== undefined"
              v-tooltip="BidTypeEnum.from(bid.bgType).getTitle()"
              class="font-medium text-lg truncate"
            >
              {{ BidTypeEnum.from(bid.bgType).getTitle() }}
            </h6>
          </div>
        </div>
      </div>
    </div>

  </div>

</template>

<script>
import { getContractTypeFullName } from "@/js/api/Enums/ContractTypesEnum";
import { daysFilter, priceFilter } from "@app/util/filters";
import { format, parseISO } from "date-fns";
import SvgRub from "@app/components/svg/SvgRub.vue";
import SvgCalendar from "@app/components/svg/SvgCalendar.vue";
import SvgUser from "@app/components/svg/SvgUser.vue";
import {BidTypeEnum, ContractTypeEnum} from "@/js/api/Enums/EnumList";
import SvgShortInfo from "@app/components/svg/SvgShortInfo.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import _ from 'lodash';

export default {
  name: "BidSingleInfo",
  components: {SvgTrash, SvgShortInfo, SvgUser, SvgCalendar, SvgRub},
  props: {
    bid: {
      type: Object
    },
  },
  computed: {
    isBidLoaded() {
      return !_.isEmpty(this.bid);
    },
  },
  filters: {
    priceFormat(v) {
      if (!v) return '-'
      return priceFilter(v)
    },
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yy HH:mm');
    },
    daysFormat(v) {
      if (!v) return '-'
      return daysFilter(v)
    },
  },
  data() {
    return {
      ContractTypeEnum,
      BidTypeEnum,
    }
  },
  methods: {
    getContractTypeFullName,
    removeBidConfirm() {
      return ConfirmModal.show({
        title: "Удаление заявки",
        message: "Вы уверены, что хотите удалить заявку?",
        confirmHandler: () => {
          ConfirmModal.hide();
          this.$emit("removeBid", this.bid.id);
        },
      });
    },
  }
}
</script>

<style lang="scss" scoped>
.bid-info-item {
  max-width: 25%;
}

@media (max-width: 1280px) {
  .bid-info-item {
    max-width: 100%;
  }
}
</style>


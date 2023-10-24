<template>
  <div v-if="bid">

    <div class="flex px-6 py-6 pb-16 bg-primary text-on-primary-bg">
      <h2 class="font-medium text-2xl mr-auto  dark:text-gray-50">
        Группа № {{ bid.multibidGroup }}
      </h2>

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

    <div class="px-6 -mt-10">
      <div class="intro-y box p-6 flex justify-space-between flex-col md:flex-row">
        <div class="truncate sm:whitespace-normal flex items-center mt-4 md:mt-0">
          <div
            class="w-14 h-14 flex-none image-fit bg-primary rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-user/>
          </div>
          <div class="ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Клиент
            </h6>
            <h6 class="font-medium text-lg truncate">
              {{ bid.principal.shortName }}
            </h6>
          </div>
        </div>
        <div
          v-if="contractType !== undefined"
          class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item"
        >
          <div
            class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-short-info/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Продукт
            </h6>
            <h6 class="font-medium text-lg truncate">
              {{ ContractTypeEnum.from(contractType).getShortTitle() }}
            </h6>
          </div>
        </div>
        <div
          v-if="bgType !== undefined"
          class="truncate sm:whitespace-normal flex items-center mt-4 xl:mt-0 bid-info-item"
        >
          <div
            class="w-14 h-14 flex-none image-fit bg-primary text-on-primary-bg rounded-full flex items-center justify-center dark:text-gray-100">
            <svg-short-info/>
          </div>
          <div class="truncate ml-4">
            <h6 class="font-normal text-sm text-gray-400">
              Тип
            </h6>
            <h6
              v-tooltip="BidTypeEnum.from(bgType).getTitle()"
              class="font-medium text-lg truncate"
            >
              {{ BidTypeEnum.from(bgType).getTitle() }}
            </h6>
          </div>
        </div>
      </div>
    </div>

  </div>

</template>

<script>
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgTrash from "@app/components/svg/SvgTrash.vue";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal/ConfirmModal.vue";
import {ContractTypeEnum, BidTypeEnum} from "@/js/api/Enums/EnumList";
import SvgShortInfo from "@app/components/svg/SvgShortInfo.vue";

export default {
  name: "BidGroupInfo",
  components: {SvgShortInfo, SvgTrash, SvgUser},
  props: {
    bid: {
      type: Object
    },
  },
  computed: {
    bgType() {
      return this.bid.attachedBids?.[0]?.bgType;
    },
    contractType() {
      return this.bid.attachedBids?.[0]?.contractType;
    }
  },
  data() {
    return {
      ContractTypeEnum,
      BidTypeEnum,
    }
  },
  methods: {
    removeBidConfirm() {
      return ConfirmModal.show({
        title: "Удаление групповой заявки",
        message: "Все заявки из группы будут удалены. Вы уверены?",
        confirmHandler: () => {
          ConfirmModal.hide();
          this.$emit("removeGroup", this.bid.multibidGroup);
        },
      });
    },
  }
}
</script>

<style lang="scss" scoped>
</style>


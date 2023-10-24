<template>
  <div class="box p-4 flex mt-4 items-center">
    <div class="mr-3">
      <svg-check-circle v-if="isFinished" class="text-green-600"/>
      <svg-calendar-check-outline v-else class="text-gray-600"/>
    </div>
    <div class="flex flex-col">
      <div class="text-gray-700">
        <span class="text-gray-500 text-sm">{{ dateTime }}</span>&nbsp;
        <span>Для {{ responsible }}</span>
      </div>
      <router-link
        :to="{name:'selling-task-show', params:{id:id}}"
        :class="messageClasses"
        class="font-light text-slate-900"
      >
        {{ title }}
      </router-link>
    </div>
  </div>
</template>

<script>
import SvgCheckCircle from "@app/components/svg/SvgCheckCircle.vue";
import { SellingTaskStatusEnum } from "@/js/api/Enums/EnumList";
import SvgCalendarCheckOutline from "@app/components/svg/SvgCalendarCheckOutline.vue";

export default {
  name: "TaskRecord",
  components: {SvgCalendarCheckOutline, SvgCheckCircle},
  props: {
    dateTime: {
      required: true,
      type: String,
    },
    responsible: {
      required: true,
      type: String,
    },
    title: {
      required: true,
      type: String,
    },
    message: {
      required: true,
      type: String,
    },
    status: {
      required: true,
      type: String,
    },
    id: {
      required: true
    },
  },
  computed: {

    isFinished() {
      return SellingTaskStatusEnum.from(this.status)
        .equals(SellingTaskStatusEnum.FINISHED);
    },

    messageClasses() {
      return {
        "through": this.isFinished,
      }
    },

  }
}
</script>

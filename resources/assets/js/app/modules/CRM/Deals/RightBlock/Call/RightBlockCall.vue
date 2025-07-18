<template>
  <div>
    <div class="flex flex-wrap gap-1 right-block-menu px-4">
      <button
        v-for="call in dealCalls"
        @click="current = call.phone"
        class="btn btn-sm block-menu-item"
        :class="{
          'pr-4': call.items.length !== 0,
          'mr-3': call.items.length !== 0,
          'btn-primary': current === call.phone
        }"
      >
        {{ call.phone }}
        <div
          v-if="call.items.length !== 0"
          class="text-sm badge badge-circle counter badge-primary-2"
        >
          {{ call.items.length > 99 ? '99+' : call.items.length }}
        </div>
      </button>
    </div>
    <template v-if="!!current">
      <div v-if="calls.length === 0 && dealCallsMessage" class="alert alert-secondary mt-4">
        {{ dealCallsMessage }}
      </div>
      <div v-else-if="calls.length === 0" class="alert alert-secondary mt-4">
        Данных в SIPUNI с абонентом <b>{{ current }}</b> не обнаружено
      </div>
      <div v-for="call in calls" class="flex gap-3 flex-col mt-4">
        <div>
          <div class="flex flex-col border p-2 comment-block">
            <div class="text-gray-400 flex gap-3 justify-space-between">
              <div class="flex gap-3">
                <div>
                  {{ call.date | dateTimeFilterAwesome}}
                </div>
                <div class="badge badge-info">
                  {{ call.type }}
                </div>
              </div>
              <div class="flex gap-1">
                <div class="badge badge-primary">
                  {{ call.status }}
                </div>
                <div v-if="call.is_new_client" class="badge badge-success">
                  новый клиент
                </div>
                <div v-if="call.label" class="badge badge-info flex items-center gap-1" v-tooltip="'Метка'">
                  <i class="pi pi-info-circle text-sm"/>
                  {{ call.label }}
                </div>
              </div>
            </div>
            <div class="text-gray-400 text-sm mt-2 flex items-center gap-2">
              <span v-tooltip="'Откуда'">{{ call.fromUser ?? call.from }}</span>
              <i class="pi pi-arrow-right"></i>
              <span v-tooltip="'Куда'">{{ call.toUser ?? call.to }}</span>
              <div v-if="!!call.to_answer" class="badge badge-info flex items-center gap-1" v-tooltip="'Ответил'">
                <i class="pi pi-arrow-circle-right text-sm"/>
                {{ call.to_answer }}
              </div>
            </div>
            <div class="flex gap-8 mt-4">
              <div class="flex items-center gap-2">
                <span class="text-gray-400">Схема</span>
                <span class="text-decoration-underline">{{ call.scheme }}</span>
              </div>
              <div class="flex items-center gap-2">
                <span class="text-gray-400">Инициатор</span>
                <span class="text-decoration-underline">{{ call.initiator }}</span>
              </div>
            </div>
            <div class="text-right mt-4">
              <audio v-if="!!call.url" :src="call.url" controls="controls"></audio>
            </div>
            <div class="flex items-center gap-2 justify-end mt-1 text-sm">
              <div class="flex items-center gap-2" v-tooltip="'Длительность звонка'">
                <span class="text-gray-400">Звонок</span>
                {{ call.call_duration }}
              </div>
              <div class="flex items-center gap-2" v-tooltip="'Длительность разговора'">
                <span class="text-gray-400">Разговор</span>
                {{ call.conversation_duration }}
              </div>
              <div class="flex items-center gap-2" v-tooltip="'Ожидание ответа'">
                <span class="text-gray-400">Ожидание</span>
                {{ call.response_time }}
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </div>
</template>
<script>
import {dateTimeFilterAwesome} from "@/js/api/filters/filters";
import {mapGetters} from "vuex";

export default {
  name: "RightBlockCall",
  data() {
    return {
      current: null,
    }
  },
  mounted() {
    this.current = this.dealCalls[0]?.phone ?? null
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealCalls: 'deal/dealCalls',
      dealCallsMessage: 'deal/dealCallsMessage',
    }),
    calls() {
      return this.dealCalls.find(item => item.phone === this.current)?.items ?? [];
    },
  },
  filters: {
    dateTimeFilterAwesome
  },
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
  z-index: 11;
}
</style>

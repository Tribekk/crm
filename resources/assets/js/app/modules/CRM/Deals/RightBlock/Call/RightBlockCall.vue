<template>
  <div>
    <div v-if="calls.length === 0 && dealCallsMessage" class="alert alert-secondary">
      {{ dealCallsMessage }}
    </div>
    <div v-else-if="calls.length === 0" class="alert alert-secondary">
      Данных в SIPUNI с абонентом <b>{{ value }}</b> не обнаружено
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
            <span v-tooltip="'Откуда'">{{ call.from }}</span>
            <i class="pi pi-arrow-right"></i>
            <span v-tooltip="'Куда'">{{ call.to }}</span>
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
  </div>
</template>
<script>
import {mapGetters} from "vuex";
import {dateTimeFilterAwesome} from "@/js/api/filters/filters";

export default {
  name: "RightBlockCall",
  props: {
    value: {
      type: String,
      required: true,
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealCalls: 'deal/dealCalls',
      dealCallsMessage: 'deal/dealCallsMessage',
    }),
    calls() {
      return this.dealCalls.find(item => item.phone === this.value)?.items ?? [];
    },
  },
  data() {
    return {}
  },
  filters: {
    dateTimeFilterAwesome
  },
}
</script>

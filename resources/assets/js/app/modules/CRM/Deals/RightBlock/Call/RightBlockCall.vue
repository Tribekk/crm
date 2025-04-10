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
            </div>
          </div>
          <div class="text-gray-400 text-sm mt-2 flex items-center">
            {{ call.from }} <i class="pi pi-angle-right"></i> {{ call.to }}
            <span v-if="!!call.to_answer">: {{ call.to_answer }}</span>
          </div>
          <div class="flex gap-8 mt-4">
            <div>
              <div>Длительность звонка: {{ call.call_duration }}</div>
              <div>Длительность разговора: {{ call.conversation_duration }}</div>
              <div>Время ответа: {{ call.response_time }}</div>
            </div>
            <div>
              <div>Схема: {{ call.scheme }}</div>
              <div>Инициатор: {{ call.initiator }}</div>
              <div>Метка: {{ call.label }}</div>
            </div>
          </div>
          <div class="text-right mt-4">
            <audio v-if="!!call.path" :src="getAudio(call)" controls="controls"></audio>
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
      return this.dealCalls.find(item => item.phone === this.value).items ?? [];
    }
  },
  data() {
    return {}
  },
  filters: {
    dateTimeFilterAwesome
  },
  methods: {
    getAudio(call) {
      return `http://localhost:89/api/crm/v1/deal/${this.deal.id}/calls/audio/${call.id}?t=${Date.now()}`
    },
  },
}
</script>

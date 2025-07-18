<template>
  <div>
    <div class="flex flex-col text-sm px-2">
      <div class="text-gray-400">
        <div class="flex items-top gap-3">
          <div class="flex flex-col">
            <div>{{ record.createdAt | dateTimeSeconds }}</div>
            <div class="text-gray-300">{{ record.user.fio }}</div>
          </div>
          <div>
            <template v-if="isStateChange">
              <div class="flex items-center">
                <div class="badge badge-info" :style="{'background-color':changeState.before.color}">
                  {{ changeState.before.title }}
                </div>
                <i class="pi pi-angle-right text-sm mx-1"/>
                <div class="badge badge-info" :style="{'background-color':changeState.after.color}">
                  {{ changeState.after.title }}
                </div>
              </div>
            </template>
            <div v-if="changeFields.length === 1" class="mt-1">
              {{ !!changeFields[0].before ? 'Изменено поле' : 'Установлено значение для поля' }}
              "{{ changeFields[0].title }}":
              <template v-if="!!changeFields[0].before">
                "{{ changeFields[0].before }}"
                <i class="pi pi-angle-right text-sm mx-1"/>
              </template>
              <b>"{{ changeFields[0].after }}"</b>
            </div>
            <div v-else-if="changeFields.length > 1" class="mt-1">
              <div>
                Внесены изменения в комиссию:
                <span class="text-underline cursor-pointer" v-tooltip="'Подробнее'" @click="isShow = true">
                {{ changeFields.length }}
              </span>
              </div>
              <div v-if="isShow">
                <div v-for="item in changeFields" :key="item.field">
                  {{
                    !item.before
                      ? 'Установлено значение для поля'
                      : (!item.after ? 'Поле очищено' : 'Изменено значение поля')
                  }}
                  "{{ item.title }}":
                  <template v-if="!!item.before">
                    "{{ item.before }}"
                    <i class="pi pi-angle-right text-sm mx-1"/>
                  </template>
                  <b v-if="!!item.after">"{{ item.after }}"</b>
                  <b v-else>Значение очищено</b>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>
<script>
import {format} from "date-fns";

export default {
  name: "DealCommissionUpdated",
  filters: {
    dateTimeSeconds(value) {
      return format(new Date(value), 'dd.MM.yyyy HH:mm:ss')
    },
  },
  data() {
    return {
      isShow: false,
    }
  },
  props: {
    record: {
      required: true,
      type: Object,
    },
  },
  computed: {
    isStateChange() {
      return !!this.record.content.state_id
        || !!this.record.content.state
    },
    changeState() {
      return !!this.record.content.state_id ? this.record.content.state_id : this.record.content.state
    },
    changeFields() {
      return Object.values(this.record.content).filter(value => value.field !== 'state_id')
    },
  },
}
</script>


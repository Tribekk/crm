<template>
  <div>
    <template v-if="loading.federalMessages">
      <line-loader/>
    </template>
    <template v-else>
      <div v-if="isEmpty" class="box">
        <div class="p-5">
          <div class="alert alert-secondary">
            Для контрагента сообщений не обнаружено
          </div>
        </div>
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-xs">
          Найдено записей: {{ messages.length }}
        </div>
        <div v-for="(message, i) in messages" :key="i" class="box mt-4">
          <div class="px-5 pt-5 sm:pt-3 flex flex-col sm:flex-row items-center justify-space-between items-center">
            <div class="text-gray-400">
              <small>Сообщение №{{ message.number }} от {{ message.date_publish | dateFormat }}</small>
            </div>
            <div class="">
              <span v-html="tag(message)"/>
            </div>
          </div>
          <div class="flex items-center px-5 pb-5 pt-2 sm:pb-3 border-b">
            <b>{{ message.title }}</b>
          </div>
          <div class="p-5">
            <div v-if="message.publisher_name" class="flex items-center">
              <div :class="{'text-warning':message.is_publisher_in_sanction_list}">
                <div class="mb-2 flex items-center">
                  Публикатор
                  <span v-if="message.is_publisher_in_sanction_list" class="ml-1">
                  (публикатор найден в санкционных списках)
                </span>
                </div>
                <div class="mt-2">
                  - {{ message.publisher_name }}
                </div>
              </div>
            </div>
            <div v-if="message.participants.length" class="mt-4 flex items-center">
              <div :class="{'text-warning':message.is_participant_in_sanction_list}">
                <div class="mb-2 flex items-center">
                  {{ message.participants.length > 1 ? 'Участники' : 'Участник' }}
                  <span v-if="message.is_participant_in_sanction_list" class="ml-1">
                  {{
                      message.participants.length > 1 ? '(один или несколько участников найдены в санкционных списках)' : '(участник найден в санкционных списках)'
                    }}
                </span>
                </div>
                <div v-for="(participant, j) in message.participants" :key="j" class="mt-2">
                  - {{ participant.replace('ИП ', '').replace('ип ', '') }}
                </div>
              </div>
            </div>
            <div v-if="message.bankrupt" class="mt-4 flex items-center">
              <div>
                <div class="mb-2 flex items-center">
                  Должник: {{ message.bankrupt }}
                </div>
              </div>
            </div>
            <div v-if="message.case_number" class="mt-4 flex items-center">
              <div>
                <div class="mb-2 flex items-center">
                  Дело: {{ message.case_number }}
                </div>
              </div>
            </div>
            <div v-if="message.act_type" class="mt-4 flex items-center">
              <div>
                <div class="mb-2 flex items-center">
                  Судебный акт: {{ message.act_type }}
                </div>
              </div>
            </div>
            <template v-if="hasData(message)">
              <template v-if="message.is_show">
                <div v-if="!!message.registration_name" class="mt-4">
                  <div class="text-gray-400 mt-4"><small>Вид регистрации</small></div>
                  <div>{{ message.registration_name }} ({{ message.registration_id }})</div>
                </div>
                <div v-if="!!message.registrator_name" class="mt-4">
                  <div class="text-gray-400 mt-4"><small>Регистрирующий орган</small></div>
                  <div>{{ message.registrator_name }} ({{ message.registrator_id }})</div>
                </div>
                <div v-if="!!message.registration_number" class="mt-4">
                  <div class="text-gray-400 mt-4"><small>Государственный регистрационный номер записи</small></div>
                  <div>{{ message.registration_number }} от {{ message.registration_date | dateFormat }}</div>
                </div>
                <div v-if="!!message.record_id" class="mt-4">
                  <div class="text-gray-400 mt-4"><small>Регистрационный номер записи в базе данных</small></div>
                  <div>{{ message.record_id }} от {{ message.record_date | dateFormat }}</div>
                </div>
                <div v-if="message.docs.length" class="mt-4">
                  <div class="text-gray-400 mt-4 text-xs">Документы</div>
                  <a v-for="document in message.docs"
                     :key="document.guid"
                     :class="{'btn-outline-danger':document.isDangerous}"
                     :href="downloadFederalMessageDocument(message.id, document.guid)"
                     class="btn btn-sm btn-outline-secondary btn- mr-2 mt-2"
                     target="_blank"
                  >
                    {{ document.name }}
                  </a>
                </div>
                <div v-if="!!message.publisher && !!message.publisher.inn" class="mt-4">
                  <div class="text-gray-400 mt-4 text-xs">Публикатор</div>
                  <div v-if="!!message.publisher.fio" class="mt-2 text-xs">
                    {{ (message.publisher.fio.lastName ?? '') }}
                    {{ (message.publisher.fio.firstName ?? '') }}
                    {{ (message.publisher.fio.middleName ?? '') }}
                  </div>
                  <div v-if="!!message.publisher.fullName" class="mt-2 text-xs">
                    {{ (message.publisher.fullName ?? '') }}
                  </div>
                  <div class="flex flex-col sm:flex-row items-center gap-2">
                    <div v-if="!!message.publisher.inn" class="mt-2 text-xs">
                      ИНН: {{ message.publisher.inn }}
                    </div>
                    <div v-if="!!message.publisher.snils" class="mt-2 text-xs">
                      СНИЛС: {{ message.publisher.snils }}
                    </div>
                    <div v-if="!!message.publisher.ogrn" class="mt-2 text-xs">
                      ОГРН: {{ message.publisher.ogrn }}
                    </div>
                  </div>
                  <div v-if="!!message.publisher.correspondenceAddress" class="mt-2 text-xs">
                    Адрес для корреспонденции: {{ message.publisher.correspondenceAddress }}
                  </div>
                  <div v-if="!!message.publisher.egrulAddress" class="mt-2 text-xs">
                    Юридический адрес: {{ message.publisher.egrulAddress }}
                  </div>
                  <div v-if="!!message.publisher.email" class="mt-2 text-xs">
                    Email: <a :href="`mailto:${message.publisher.email}`" target="_blank">{{
                      message.publisher.email
                    }}</a>
                  </div>
                  <template v-if="!!message.publisher.sro">
                    <div class="text-gray-400 mt-4 text-xs">Данные СРО АУ</div>
                    <div v-if="!!message.publisher.sro.name" class="mt-2 text-xs">
                      {{ message.publisher.sro.name }}
                    </div>
                    <div class="flex flex-col sm:flex-row items-center gap-2">
                      <div v-if="!!message.publisher.sro.inn" class="mt-2 text-xs">
                        ИНН: {{ message.publisher.sro.inn }}
                      </div>
                      <div v-if="!!message.publisher.sro.ogrn" class="mt-2 text-xs">
                        ОГРН: {{ message.publisher.sro.ogrn }}
                      </div>
                    </div>
                    <div v-if="!!message.publisher.sro.address" class="mt-2 text-xs">
                      Адрес: {{ message.publisher.sro.address }}
                    </div>
                  </template>
                </div>
                <div v-if="!!message.text" class="mt-4">
                  <div class="text-gray-400 mt-4 text-xs">Текст сообщения</div>
                  <div class="mt-4 text-xs">
                    {{ message.text }}
                  </div>
                </div>
                <div v-if="!!message.contract" class="mt-4">
                  <div class="text-gray-400 mt-4 text-xs">Договор</div>
                  <div class="mt-2 text-xs">
                    {{ message.contract.contract_number }}
                    <span v-if="!!message.contract.contract_date">
                    от {{ message.contract.contract_date | dateFormat }}
                  </span>
                  </div>
                  <div v-if="!!message.contract.start_date" class="mt-2 text-xs">
                    Срок финансовой аренды: c {{ message.contract.start_date | dateFormat }}
                    <span v-if="!!message.contract.end_date">
                    по {{ message.contract.end_date | dateFormat }}
                  </span>
                  </div>
                  <div v-if="!!message.contract.lessors && message.contract.lessors.length" class="mt-2 text-xs">
                    <div class="text-gray-400 mt-4 text-xs">Лизингодатели</div>
                    <template v-for="(lessor, i) in message.contract.lessors">
                      <div v-if="!!lessor.full_name" :key="i" class="mt-2">
                        - {{ lessor.full_name }}
                        <span v-if="!!lessor.inn">
                        (ИНН {{ lessor.inn }} ОГРН {{ lessor.ogrn ?? '-' }})
                      </span>
                      </div>
                    </template>
                  </div>
                  <div v-if="!!message.contract.lessees && message.contract.lessees.length" class="mt-2 text-xs">
                    <div class="text-gray-400 mt-4 text-xs">Лизингополучатели</div>
                    <template v-for="(lesse, i) in message.contract.lessees">
                      <div v-if="!!lesse.full_name" :key="i" class="mt-2">
                        - {{ lesse.full_name }}
                        <span v-if="!!lesse.inn">
                      (ИНН {{ lesse.inn }} ОГРН {{ lesse.ogrn ?? '-' }})
                    </span>
                      </div>
                    </template>
                  </div>
                  <template v-if="!!message.contract.subjects && message.contract.subjects.length">
                    <div class="text-gray-400 mt-4 text-xs">Предметы финансовой аренды:</div>
                    <template v-for="(subject, i) in message.contract.subjects">
                      <div :key="i" class="mt-2 text-xs">
                        <div class="mt-2">
                          {{ subject.description }}
                        </div>
                        <div v-if="!!subject.identifier" class="mt-2">
                          Идентификатор: {{ subject.identifier }}
                        </div>
                        <div v-if="!!subject.classifier_code" class="mt-2">
                          Классификатор: {{ subject.classifier_code }}, {{ subject.classifier_name }}
                        </div>
                      </div>
                    </template>
                  </template>
                </div>
              </template>
              <div class="mt-2 text-right">
                <button class="btn btn-primary btn-sm" @click="toggle(i)">
                  {{ message.is_show ? 'свернуть' : 'подробнее' }}
                </button>
              </div>
            </template>
          </div>
        </div>
      </template>
    </template>
  </div>
</template>

<script>
import {format, parseISO} from "date-fns";
import {priceFilter} from "@/js/api/filters/filters";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyFederalMessages',
  components: {LineLoader},
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  computed: {
    isEmpty() {
      return this.messages.length === 0;
    },
    messages() {
      return this.company.messages;
    },
  },
  methods: {
    tag(message) {
      if (message.is_annuled) {
        return '<div class="tag tag_bg-warning mb-2">Аннулировано</div>';
      }
      if (message.is_locked) {
        return '<div class="tag tag_bg-warning mb-2">Заблокировано</div>';
      }
      if (message.is_refuted) {
        return '<div class="tag tag_bg-warning mb-2">Отозвано</div>';
      }
      return '';
    },
    hasData(message) {
      return !!message.registration_name
        || !!message.registrator_name
        || !!message.registration_number
        || !!message.record_id
        || message.docs.length !== 0
        || !!message.publisher
        || !!message.message;
    },
    toggle(index) {
      let message = {...this.messages[index], is_show: !(this.messages[index].is_show ?? false)};
      this.messages.splice(index, 1, message);
    },
    downloadFederalMessageDocument(messageId, documentId) {
      return BrokerCompanyService.downloadFederalMessageDocument(this.$route.params.id, messageId, documentId);
    },
  },
  filters: {
    priceFilter,
    dateFormat(v) {
      if (!v) return '-'
      return format(parseISO(v), 'dd.MM.yyyy');
    },
  },
};
</script>

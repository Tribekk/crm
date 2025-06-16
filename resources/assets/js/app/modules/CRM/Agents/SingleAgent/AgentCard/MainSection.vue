<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <!-- Тип и Источник -->
      <div class="col-span-1 text-gray-400 flex items-center">Тип</div>
      <div class="col-span-2">
        <yo-select
          v-model="agent.type"
          :list="partnerType"
          option-key="title"
          value-key="id"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Источник</div>
      <div class="col-span-2">
        <yo-select
          v-model="agent.platform"
          :list="platformType"
          option-key="title"
          value-key="id"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Наименование</div>
      <div class="col-span-2">
        <input
          v-model="agent.name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>

      <!-- Контакт -->
      <div class="col-span-3 text-gray-400 my-2 font-bold">Основной контакт</div>

      <div class="col-span-1 text-gray-400 flex items-center">Фамилия *</div>
      <div class="col-span-2">
        <input
          v-model="agent.last_name"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
          @input="fioChange(agent.last_name)"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Имя *</div>
      <div class="col-span-2">
        <input
          v-model="agent.first_name"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Отчество</div>
      <div class="col-span-2">
        <input
          v-model="agent.middle_name"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Дата рождения</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="agent.birth_date"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Должность</div>
      <div class="col-span-2">
        <input
          v-model="agent.position"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Email</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_email"
          class="form-control"
          type="email"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="agent.contact_phone"
          :disabled="readonly"
        />
      </div>

      <div class="col-span-1 text-gray-400 flex items-center">Сайт</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_site"
          class="form-control"
          type="text"
          autocomplete="off"
          :disabled="readonly"
        />
      </div>

      <!-- Список МОП -->
      <template v-if="editableUsers && !isNewAgent">
        <div class="col-span-1 text-gray-400 flex items-center">Список МОП</div>
        <div class="col-span-2">
          <user-multi-select
            v-model="managerSelectedValue"
            :options="userMultiSelectOptions"
            :showAllButton="false"
            @input="managersChange"
          />
        </div>

        <div v-if="agent.managers.length > 0" class="col-span-3 text-sm text-gray-400">
          {{ managersList }}
        </div>

        <div v-else class="col-span-3 text-sm text-gray-400 mt-2">
          <div class="alert alert-warning">
            Агент не прикреплен ни к одному из менеджеров
          </div>
        </div>
      </template>

      <!-- Организация -->
      <template v-if="isOrg">
        <div class="col-span-3 text-gray-400 my-2 font-bold">Организация агента</div>

        <div class="col-span-1 text-gray-400 flex items-center">ИНН</div>
        <div class="col-span-2">
          <inn-search
            ref="innSearch"
            v-model="agent.entity.inn"
            @update="innUpdate"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.ogrn"
            class="form-control"
            type="text"
            autocomplete="off"
            :disabled="readonly"
          />
        </div>

        <div v-if="!isIP" class="col-span-1 text-gray-400 flex items-center">КПП</div>
        <div v-if="!isIP" class="col-span-2">
          <input
            v-model="agent.entity.kpp"
            class="form-control"
            type="text"
            autocomplete="off"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Наименование (сокращенное)</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.short_name"
            class="form-control"
            type="text"
            autocomplete="off"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Адрес</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.address"
            class="form-control"
            type="text"
            autocomplete="off"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">БИК банка</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_bik"
            @change="loadBankByBik"
            class="form-control"
            type="text"
            autocomplete="off"
            :disabled="readonly"
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Банк</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_name"
            class="form-control"
            type="text"
            disabled
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Корр. счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_correspondent_account"
            class="form-control"
            type="text"
            disabled
          />
        </div>

        <div class="col-span-1 text-gray-400 flex items-center">Расчетный счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_account_number"
            class="form-control"
            type="text"
            :disabled="readonly"
          />
        </div>
      </template>
    </div>
  </div>
</template>

<script>

import InnSearch from "@app/components/InnSearch.vue";
import {fioSplit, isIp} from "@app/util/helper";
import {PartnerType, PlatformType} from "@/js/api/Enums/EnumList";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import ApiUserService from "@/js/api/UserService";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";

export default {
  name: "MainSection",
  components: {UserMultiSelect, YoDatePicker, YoSelect, InnSearch},
  props: {
    agent: {
      type: Object,
      required: true
    },
  },
  data() {
    let platformType = Object.values(PlatformType).map(item => {
      return {
        id: item.id, title: item.title
      }
    });
    platformType.push({id: null, title: 'Не задано'})
    return {
      companies: [],
      sourceCompanyId: null,
      partnerType: Object.values(PartnerType),
      platformType,
      managerSelectedValue: {selected: [], type: 'list'},
      userMultiSelectOptions: [],
    };
  },
  async mounted() {
    await this.loadManagersOptions();
  },
  computed: {
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
    isIP() {
      return isIp(this.agent.entity.inn)
    },
    isOrg() {
      return this.agent.type === PartnerType.ORG.id
    },
    readonly() {
      return !this.$store.getters['user/hasPermission']('agent.write')
    },
    editableUsers() {
      return this.$store.getters['user/hasPermission']('agent.write.users')
    },
    managersList() {
      return this.agent.managers.map(item => item.fio).join(', ')
    },
  },
  methods: {
    fioChange(string) {
      let fio = fioSplit(string);
      if (!fio) return
      this.$emit('change', {
        ...this.agent,
        last_name: fio.lastName, first_name: fio.firstName, middle_name: fio.middleName
      })
    },
    managersChange(selectedManagers) {
      let managers = [];
      this.userMultiSelectOptions.forEach((department => {
          const users = department.users
            .filter(user => selectedManagers.selected.includes(user.id))
            .map(user => {
              return {id: user.id, fio: user.fio}
            })
        managers = managers.concat(users);
      }))
      this.agent.managers = managers
    },
    innUpdate(companies) {
      if (companies.length === 0) return;
      this.companies = companies.filter(item => item.source === 'CRM_COMPANY')
      if (this.companies.length === 0) {
        this.companies = companies;
      }
      const company = this.companies.find(item => item.source === 'CRM_COMPANY');
      this.sourceCompanyId = !!company ? company.id : this.companies[0].id;
      this.selectCompany();
    },
    selectCompany() {
      const company = this.companies.find(c => c.id === this.sourceCompanyId);
      const entity = {
        ...this.agent.entity,
        inn: company.inn,
        kpp: company.kpp,
        ogrn: company.ogrn,
        address: company.address,
        short_name: company.shortName,
      }
      this.$emit('change', {
        ...this.agent,
        last_name: company.director.lastName ?? null,
        first_name: company.director.firstName ?? null,
        middle_name: company.director.middleName ?? null,
        position: company.director.position ?? null,
        entity
      })
    },
    loadBankByBik() {
      this.$emit('change', {
        ...this.agent,
        entity: {
          ...this.agent.entity,
          bank_name: null,
          bank_correspondent_account: null,
        }
      })
      this.$loader.show()
      this.$server.get('/bank/search/' + this.agent.entity.bank_bik).then(response => {
        this.$emit('change', {
          ...this.agent,
          entity: {
            ...this.agent.entity,
            bank_name: response.data.data.name,
            bank_correspondent_account: response.data.data.ks,
          }
        })
      }).finally(() => this.$loader.hide());
    },
    async loadManagersOptions() {
      if (this.isNewAgent) return
      this.userMultiSelectOptions = await ApiUserService.getGroupByDepartment({managers: true})
      this.managerSelectedValue = {
        ...this.managerSelectedValue,
        selected: this.agent.managers.map(item => item.id),
      }
    },
  },
  watch: {},
}
</script>

<style scoped>
/* Общие поля */
input.form-control,
.phone-input input,
yo-input ::v-deep input,
inn-search ::v-deep input,
::v-deep(.datepicker__input),
::v-deep(.yo-input input),
::v-deep(.yo-date-picker input),
::v-deep(.inn-search input),
::v-deep(.phone-input input),
::v-deep(.form-select.form-control) {
  height: 2.25rem;
  padding: 0.25rem 0.75rem;
  font-size: 0.875rem;
  border-radius: 0.5rem;
  border: 1px solid #d1d5db;
  background-color: #fff;
  box-sizing: border-box;
}

/* Стили предупреждений */
.alert-warning {
  background-color: #FEF3C7;
  color: #92400E;
  border: 1px solid #FCD34D;
  border-radius: 0.5rem;
  padding: 0.75rem 1rem;
  font-size: 0.875rem;
}
</style>


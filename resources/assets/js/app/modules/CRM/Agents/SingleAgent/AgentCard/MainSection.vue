<template>
  <div>
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="col-span-1 text-gray-400">Тип</div>
      <div class="col-span-2">
        <yo-select
          v-model="agent.type"
          :list="partnerType"
          option-key="title"
          value-key="id"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Источник</div>
      <div class="col-span-2">
        <yo-select
          v-model="agent.platform"
          :list="platformType"
          option-key="title"
          value-key="id"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Наименование</div>
      <div class="col-span-2">
        <input
          v-model="agent.name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-3 text-gray-400 my-2 font-bold">Основной контакт</div>
      <div class="col-span-1 text-gray-400">Фамилия *</div>
      <div class="col-span-2">
        <input
          v-model="agent.last_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
          @input="fioChange(agent.last_name)"
        >
      </div>
      <div class="col-span-1 text-gray-400">Имя *</div>
      <div class="col-span-2">
        <input
          v-model="agent.first_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Отчество</div>
      <div class="col-span-2">
        <input
          v-model="agent.middle_name"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Дата рождения</div>
      <div class="col-span-2">
        <yo-date-picker
          v-model="agent.birth_date"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          position="right"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Должность</div>
      <div class="col-span-2">
        <input
          v-model="agent.position"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_email"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <div class="col-span-1 text-gray-400">Телефон</div>
      <div class="col-span-2">
        <phone-input
          v-model="agent.contact_phone"
          :disabled="readonly"
        />
      </div>
      <div class="col-span-1 text-gray-400">Сайт</div>
      <div class="col-span-2">
        <input
          v-model="agent.contact_site"
          autocomplete="off"
          class="form-control"
          type="text"
          :disabled="readonly"
        >
      </div>
      <template v-if="editableUsers && !isNewAgent">
        <div class="col-span-1 text-gray-400 mt-1">Список МОП</div>
        <div class="col-span-2">
          <user-multi-select
            v-model="managerSelectedValue"
            :options="userMultiSelectOptions"
            :showAllButton="false"
            @input="managersChange"
          />
        </div>
        <div v-if="agent.managers.length > 0" class="col-span-1 text-gray-400"></div>
        <div v-if="agent.managers.length > 0" class="col-span-2 text-sm text-gray-400">
          {{ managersList }}
        </div>
        <div v-else class="col-span-3 text-sm text-gray-400 mt-2">
          <div class="alert alert-warning">
            Агент не прикреплен ни к одному из менеджеров
          </div>
        </div>
      </template>
      <template v-if="isOrg">
        <div class="col-span-3 text-gray-400 my-2 font-bold">Организация агента</div>
        <div class="col-span-1 text-gray-400">ИНН</div>
        <div class="col-span-2">
          <inn-search
            ref="innSearch"
            v-model="agent.entity.inn"
            @update="innUpdate"
            :disabled="readonly"
          />
        </div>
        <div class="col-span-1 text-gray-400">{{ isIP ? 'ОГРНИП' : 'ОГРН' }}</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.ogrn"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div v-if="!isIP" class="col-span-1 text-gray-400">КПП</div>
        <div v-if="!isIP" class="col-span-2">
          <input
            v-model="agent.entity.kpp"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Наименование (сокращенное)</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.short_name"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Адрес</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.address"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">БИК банка</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_bik"
            @change="loadBankByBik"
            autocomplete="off"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
        </div>
        <div class="col-span-1 text-gray-400">Банк</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_name"
            class="form-control"
            type="text"
            disabled
          >
        </div>
        <div class="col-span-1 text-gray-400">Корреспондентский счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_correspondent_account"
            class="form-control"
            type="text"
            disabled
          >
        </div>
        <div class="col-span-1 text-gray-400">Расчетный счет</div>
        <div class="col-span-2">
          <input
            v-model="agent.entity.bank_account_number"
            class="form-control"
            type="text"
            :disabled="readonly"
          >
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
        address: company.address?.str ?? null,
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

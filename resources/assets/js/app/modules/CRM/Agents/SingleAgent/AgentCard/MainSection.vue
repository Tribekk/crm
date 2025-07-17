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
          @change="agentTypeChange"
        />
      </div>

      <template v-if="isFL">
        <div class="col-span-1 text-gray-400 flex items-center">Категория</div>
        <div class="col-span-2">
          <yo-select
            v-model="agent.category"
            :list="agentCategory"
            option-key="title"
            value-key="id"
            :disabled="readonly"
          />
        </div>
      </template>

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

      <template v-if="isOrg">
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
      </template>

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

      <!-- Список МОП -->
      <template v-if="editableUsers && !isNewAgent">
        <div class="col-span-1 text-gray-400 flex items-center">Список МОП</div>
        <div class="col-span-2">
          <user-multi-select
            v-model="managerSelectedValue"
            :options="userGroupByDepartment"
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
    </div>

    <!-- Организация -->
    <template v-if="isOrg">
      <div class="p-4 grid grid-cols-3 gap-2">
        <div class="col-span-3 text-gray-400 my-2 font-bold">
          <div class="flex items-center justify-space-between">
            Организации агента
            <button
              v-if="!readonly"
              @click="addEntity"
              class="btn-link ml-2 cursor-pointer"
              v-tooltip="'Добавить организацию'"
            >
              <i class="pi pi-plus-circle text-lg mr-2"/>
            </button>
          </div>
        </div>
        <div class="col-span-3 text-gray-400 my-2">
          <button
            v-for="(entity, i) in agentEntities"
            :key="entity.id"
            class="btn btn-sm mb-1 mr-1"
            :class="{
              'btn-primary': currentEntityIndex === i
            }"
            @click="currentEntityIndex = i"
          >
            {{ entity.short_name ?? entity.inn ?? 'Новая' }}
          </button>
        </div>
      </div>
      <main-entity-section
        v-if="currentEntityIndex !== null"
        v-model="agent.entities[currentEntityIndex]"
        @change="entityChange"
        @remove="entityRemove"
      />
    </template>

  </div>
</template>

<script>

import InnSearch from "@app/components/InnSearch/CompanySearch.vue";
import {fioSplit} from "@app/util/helper";
import {AgentCategory, PartnerType, PlatformType} from "@/js/api/Enums/EnumList";
import YoSelect from "@/js/api/components/YoSelect.vue";
import YoDatePicker from "@app/components/_ui/YoDatePicker/YoDatePicker.vue";
import UserMultiSelect from "@/js/api/components/UserMultiSelect.vue";
import {mapGetters} from "vuex";
import MainEntitySection from "@app/modules/CRM/Agents/SingleAgent/AgentCard/MainEntitySection.vue";

export default {
  name: "MainSection",
  components: {MainEntitySection, UserMultiSelect, YoDatePicker, YoSelect, InnSearch},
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
      agentCategory: Object.values(AgentCategory),
      platformType,
      managerSelectedValue: {selected: [], type: 'list'},
      currentEntityIndex: null
    };
  },
  async mounted() {
    if (this.isNewAgent) return
    this.managerSelectedValue = {
      ...this.managerSelectedValue,
      selected: this.agent.managers.map(item => item.id),
    }
    this.currentEntityIndex = this.agentEntities.length !== 0 ? 0 : null
  },
  computed: {
    ...mapGetters({
      userGroupByDepartment: 'list/userGroupByDepartment',
    }),
    agentEntities() {
      return this.agent.entities.filter(entity => !entity.removable)
    },
    agentId() {
      return this.$route.params.id
    },
    isNewAgent() {
      return !this.agentId
    },
    isFL() {
      return this.agent.type === PartnerType.FL.id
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
      this.userGroupByDepartment.forEach((department => {
        const users = department.users
          .filter(user => selectedManagers.selected.includes(user.id))
          .map(user => {
            return {id: user.id, fio: user.fio}
          })
        managers = managers.concat(users);
      }))
      this.agent.managers = managers
    },
    agentTypeChange() {
      if (this.isOrg && this.agent.entities.length === 0) {
        this.addEntity();
      }
    },
    addEntity() {
      this.agent.entities.push({
        id: null,
        inn: null,
      })
      this.currentEntityIndex = this.agent.entities.length - 1
      console.log(this.agent.entities)
    },
    entityChange(entity) {
      let agent = {...this.agent};
      agent.entities.splice(this.currentEntityIndex, 1, entity);
      if (agent.entities.length > 0) {
        agent = {
          ...agent,
          first_name: agent.entities[0].director?.person?.firstName ?? null,
          last_name: agent.entities[0].director?.person?.lastName ?? null,
          middle_name: agent.entities[0].director?.person?.middleName ?? null,
          name: agent.entities[0].shortName ?? null
        };
      }
      this.$emit('change', agent);
    },
    entityRemove() {
      this.agent.entities.splice(this.currentEntityIndex, 1, {
        ...this.agent.entities[this.currentEntityIndex],
        removable: true
      })
      this.currentEntityIndex = this.agentEntities.length !== 0 ? 0 : null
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


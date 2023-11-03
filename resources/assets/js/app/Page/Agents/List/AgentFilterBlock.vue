<template>
  <div class="list-filter mt-3">
    <div class="flex flex-wrap gap-3">
      <v-dropdown>
        <div
          class="filter-button filter-tag"
          :class="{'_active-filter':filter.id||filter.inn || filter.fio || filter.name || filter.email}"
        >
          Агент
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="grid grid-cols-12 gap-2">
                <div class="intro-y col-span-12 md:col-span-6">
                  <div class="form-group">
                    <label>ID агента</label>
                    <input
                      v-model="filter.id"
                      class="form-control"
                      pattern="\d*"
                      type="number"
                      autocomplete="off"
                      placeholder="ID"
                    >
                  </div>
                </div>
                <div class="intro-y col-span-12 md:col-span-6">
                  <div class="form-group">
                    <label>ИНН</label>
                    <input
                      v-model="filter.inn"
                      class="form-control"
                      pattern="\d*"
                      type="number"
                      autocomplete="off"
                      placeholder="ИНН"
                    >
                  </div>
                </div>
                <div class="intro-y col-span-12 md:col-span-6">
                  <div class="form-group">
                    <label>Наименование</label>
                    <input
                      v-model="filter.name"
                      class="form-control"
                      type="text"
                      autocomplete="off"
                      placeholder="Наименование"
                    >
                  </div>
                </div>
                <div class="intro-y col-span-12 md:col-span-6">
                  <div class="form-group">
                    <label>ФИО</label>
                    <input
                      v-model="filter.fio"
                      class="form-control"
                      type="text"
                      autocomplete="off"
                      placeholder="ФИО"
                    >
                  </div>
                </div>
              </div>

              <div class="form-group">
                <label>Email</label>
                <input
                  v-model="filter.email"
                  class="form-control"
                  type="text"
                  autocomplete="off"
                  placeholder="Email"
                >
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <v-dropdown>
        <div class="filter-button filter-tag" :class="{'_active-filter':filter.statuses.length > 0}">
          Статус
          <svg-arrow-down width="20"/>
        </div>

        <template #popper>
          <div class="dropdown-menu">
            <div class="dropdown-content">
              <div class="property-list">
                <div class="form-group">
                  <div>
                    <input :checked="selectedAllStatuses" @change="selectAllStatuses" type="checkbox"
                           id="statusAllStatuses">
                    <label for="statusAllStatuses">Выбрать все</label>
                  </div>
                </div>
                <div v-for="status in statusList" :key="'status'+status.id" class="form-group mt-2">
                  <input v-model="filter.statuses" :id="'status'+status.id" type="checkbox" :value="status.id">
                  <label :for="'status'+status.id">{{ status.title }}</label>
                </div>
              </div>
            </div>
          </div>
        </template>
      </v-dropdown>

      <div class="cbox-tag">
        <input v-model="filter.hideBlock" type="checkbox" id="checkboxOne">
        <label for="checkboxOne">Скрыть заблокированных</label>
      </div>

      <div v-if="issetFilter" @click="resetFilter" class="filter-button filter-button-reset">
        <svg-trash class="lucide w-4 h-4 mr-2"/>
        Сбросить
      </div>
    </div>
  </div>
</template>

<script>

import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

import AgentStatusesEnum from "@/js/api/Enums/AgentStatusesEnum";
import AgentTagsEnum from "@/js/api/Enums/AgentTagsEnum";
import SvgTrash from "@app/components/svg/SvgTrash.vue";

export default {
  name: "AgentFilterBlock",
  components: {SvgTrash, SvgArrowDown},
  props: {
    filter: {
      required: true,
      type: Object
    }
  },
  computed: {
    issetFilter() {
      return this.filter.status ||
        this.filter.id ||
        this.filter.inn ||
        this.filter.fio ||
        this.filter.name ||
        this.filter.statuses.length > 0 ||
        this.filter.activities.length > 0 ||
        this.filter.tags.length > 0 ||
        this.filter.hideBlock ||
        this.filter.email ||
        this.filter.curator ||
        this.filter.noCurator ||
        this.filter.activeAgentDateStart ||
        this.filter.activeAgentDateEnd ||
        this.filter.premium ||
        this.filter.myAgents;
    },

    /** Список статусов */
    statusList() {
      return Object.values(AgentStatusesEnum)
    },
    selectedAllStatuses() {
      return this.filter.statuses.length === this.statusList.length
    },

    /** Список Признаков */
    tagsList() {
      return Object.values(AgentTagsEnum)
    },
    selectedAllTags() {
      return this.filter.tags.length === this.tagsList.length
    },
  },
  methods: {
    resetFilter() {
      this.filter.status = null;
      this.filter.id = null;
      this.filter.inn = null;
      this.filter.fio = null;
      this.filter.name = null;
      this.filter.email = null;
      this.filter.curator = null;
      this.filter.statuses = [];
      this.filter.activities = [];
      this.filter.tags = [];
      this.filter.hideBlock = false;
      this.filter.noCurator = false;
      this.filter.activeAgentDateEnd = null;
      this.filter.activeAgentDateStart = null;
      this.filter.releasedAgentDateEnd = null;
      this.filter.releasedAgentDateStart = null;
      this.filter.released = false;
      this.filter.myAgents = false;
      this.filter.premium = false;
    },
    selectAllStatuses() {
      let isSelectedAll = this.filter.statuses.length === this.statusList.length;
      if (!isSelectedAll) {
        this.filter.statuses = this.statusList.map(item => item.id);
        return
      }
      this.filter.statuses = [];
    },
  }
}
</script>

<style lang="scss" scoped>

</style>

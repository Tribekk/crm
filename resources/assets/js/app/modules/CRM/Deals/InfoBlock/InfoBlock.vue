<template>
  <div class="lead-box flex flex-col">
    <div class="flex-grow-1">
      <div class="p-4 bg-primary">
        <div class="text-xl">{{ deal.title }}</div>
        <div>#{{ deal.id }}</div>
        <div class="mt-2">
          {{ deal.board.title }}
        </div>
        <div>
          <yo-select
            v-model="deal.state"
            @change="onStateChange"
            :list="states"
          />
        </div>
      </div>

      <div class="p-4 mt-2 grid grid-cols-2 gap-2">
        <template v-if="hasResponsibleUser">
          <div class="text-gray-400">Ответственный</div>
          <div class="col-span-1">{{ deal.responsibleUser.fio }}</div>
        </template>
        <template v-else>
          <yo-select
            :list="possibleResponsibleUsersList"
            :value="deal.responsibleUser.id"
            class="col-span-2"
            placeholder="Выберите ответственного"
          />
        </template>
        <div class="text-gray-400">Бюджет</div>
        <div class="col-span-1">{{ deal.sum | priceFilter }}</div>
      </div>

      <hr>

      <div
        v-if="hasCompany"
        class="p-4 mt-2 grid grid-cols-2 gap-2"
      >
        <div class="text-gray-400">Компания</div>
        <div class="col-span-1">{{ deal.company.entity.fullName }}</div>
        <div class="text-gray-400">ИНН</div>
        <div class="col-span-1">{{ deal.company.entity.inn }}</div>
        <div class="text-gray-400">ОГРН</div>
        <div class="col-span-1">{{ deal.company.entity.ogrn }}</div>
      </div>
      <div
        v-else
        class="p-4 mt-2"
      >
        <yo-input
          v-model="deal.company.entity.fullName"
          placeholder="Добавить компанию"
        />
      </div>
    </div>
    <div class="p-4">
      <yo-button label="Сохранить"/>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import {priceFilter} from "@app/util/filters";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "InfoBlock",
  components: {YoSelect},
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      deal: 'crm/currentDeal',
      currentBoard: 'crm/currentBoard',
      isCurrentDealHasCompany: 'crm/isCurrentDealHasCompany',
      possibleResponsibleUsers: 'crm/possibleResponsibleUsers',
    }),
    states() {
      return this.currentBoard.states.map(item => ({label: item.title, value: item.id}));
    },
    hasResponsibleUser() {
      return this.deal.responsibleUser.id !== undefined;
    },
    hasCompany() {
      return this.deal.company.entity.id !== undefined;
    },
    possibleResponsibleUsersList() {
      return this.possibleResponsibleUsers.map(item => ({label: item.fio, value: item.id}));
    },
  },
  created() {
    this.loadPossibleResponsibleUsers();
  },
  methods: {
    ...mapActions({
      loadDeals: 'crm/loadDeals',
      loadPossibleResponsibleUsers: 'crm/loadPossibleResponsibleUsers',
    }),
    onStateChange() {
      return CrmService.changeDealState(
        this.deal.id, {boardId: this.currentBoard.id, state: this.deal.state}
      ).then(() => this.loadDeals(this.currentBoard.id))
    }
  }
}
</script>
<style scoped lang="scss">
.lead-box {
  flex-basis: 350px;
  min-width: 350px;
  height: 100%;
}

@media (max-width: 480px) {
  .lead-box {
    height: auto;
  }
}
</style>

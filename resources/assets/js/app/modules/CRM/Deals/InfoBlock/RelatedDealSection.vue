<template>
  <div>
    <div class="p-4 mt-2">
      <div v-if="!dealRelated.length" class="alert alert-secondary">
        Других сделок с данным клиентом не обнаружено
      </div>
      <template v-else>
        <div class="text-right text-gray-400 text-sm">
          {{ dealCount }} сделок на
          <span v-tooltip="{content: getPriceFilter(dealsSum), trigger: 'hover'}">
            {{ dealsSum | humanPriceStringFilter }}
          </span>
        </div>
        <div v-for="deal in dealRelated" class="flex gap-3 flex-col mt-4">
          <div class="flex flex-col border p-2 comment-block">
            <div class="flex justify-space-between gap-3">
              <router-link :to="{name:'crm-deal', params: {id: deal.id}}" class="flex gap-4 text-black text-decoration-none">
                <b>{{ deal.title }}</b>
                <div class="text-gray-400" v-tooltip="'Бюджет по сделке'">₽ {{ deal.budgetCompany | priceFilter }}</div>
              </router-link>
              <div class="text-gray-400" v-tooltip="'Дата создания'">{{ deal.createdAt | dateFormat }}</div>
            </div>
            <div class="mt-2 text-sm text-gray-400 flex items-center">
              <i class="pi pi-user mr-2" v-tooltip="'Ответственный по сделке'"/>
              <span v-tooltip="'Ответственный по сделке'">{{ deal.responsibleUser.fio }}</span>
            </div>
            <div class="flex items-center mt-4 gap-2">
              <router-link :to="{name:'crm-deals', query: {board: deal.board.id}}" class="badge text-white">
                {{ deal.board.title }}
              </router-link>
              <div :style="{'background-color':deal.state.color}" class="badge">
                {{ deal.state.title }}
              </div>
              <div v-if="deal.paidFor" v-tooltip="'Дата выдачи'" class="text-sm text-gray-400">
                {{ deal.paidFor | dateFormat }}
              </div>
            </div>
            <div class="mt-4 text-sm text-gray-400 flex items-center justify-space-between">
              <div>{{ deal.hasTasks ? 'Есть задачи по сделке' : 'Задач по сделке нет' }}</div>
            </div>
          </div>
        </div>
      </template>
      <div v-if="isEditable" class="text-right mt-2">
        <yo-button
          class="btn btn-sm btn-primary"
          label="Добавить сделку"
          @click="showAddDealModal"
        />
      </div>
    </div>
  </div>
</template>
<script>
import {mapActions, mapGetters} from "vuex";
import {dateFormat, humanPriceStringFilter, moreTextFilter, priceFilter} from "@/js/api/filters/filters";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "RelatedDealSection",
  filters: {
    priceFilter,
    humanPriceStringFilter,
    dateFormat,
  },
  data() {
    return {
      states: [],
    }
  },
  computed: {
    ...mapGetters({
      deal: 'deal/deal',
      dealRelated: 'deal/dealRelated',
    }),
    isEditable() {
      return this.$store.getters['user/hasPermission']('deal.write');
    },
    isNewDeal() {
      return this.$route.name === 'crm-deal-create'
    },
    dealCount() {
      return this.dealRelated.length
    },
    dealsSum() {
      return this.dealRelated.reduce((partialSum, a) => partialSum + a.sum, 0);
    },
  },
  async created() {
    await this.loadBoards();
    await this.loadDealRelated();
  },
  methods: {
    ...mapActions({
      loadDealRelated: 'deal/loadDealRelated',
    }),
    async loadBoards() {
      await CrmService.getBoardsVerbose().then((response) => {
        response.forEach(board => {
          this.states = this.states.concat(board.states);
        });
      });
    },
    moreTextFilter(v) {
      return moreTextFilter(v, 100);
    },
    showAddDealModal() {
      this.$router.push({
        name: 'crm-deal-create',
        params: { company: this.deal.company }
      })
    },
    getPriceFilter(v) {
      return priceFilter(v)
    }
  },
}
</script>

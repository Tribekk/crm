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
              <div class="text-gray-400">{{ deal.createdAt | dateFormat }}</div>
            </div>
            <div class="mt-2 text-sm text-gray-400 flex items-center">
              <i class="pi pi-user mr-2" v-tooltip="'Ответственный по сделке'"/>
              <span v-tooltip="'Ответственный по сделке'">{{ deal.responsibleUser.fio }}</span>
            </div>
            <div class="flex mt-4">
              <router-link :to="{name:'crm-deal-board', params: {id: deal.board.id}}" class="badge badge-secondary text-white">
                {{ deal.board.title }}
              </router-link>
              <div :class="getStateStyle(deal)" class="badge badge-secondary ml-1">
                {{ getStateTitle(deal) }}
              </div>
            </div>
            <div class="mt-4 text-sm text-gray-400 flex items-center">
              {{ deal.hasTasks ? 'Есть задачи по сделке' : 'Задач по сделке нет' }}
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
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import CrmService from "@/js/api/CRM/CrmService";

export default {
  name: "RelatedDealSection",
  components: {
    ContactValues,
  },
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
      return this.$route.name === 'crm-new-deal'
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
    getStateTitle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return !!state ? state.title : deal.state;
    },
    getStateStyle(deal) {
      const state = this.states.find(s => s.id === deal.state);
      return 'deal-badge__' + (!!state ? state.color : 'blue');
    },
    showAddDealModal() {
      this.$router.push({
        name: 'crm-new-deal',
        query: { boardId: String(this.deal.board.id) },
        params: { company: this.deal.company }
      })
    },
    getPriceFilter(v) {
      return priceFilter(v)
    }
  },
}
</script>

<style lang="scss" scoped>

.deal-badge {
  &__blue {
    background: #00b2ff;
  }

  &__green {
    background: green;
  }

  &__red {
    background: #ff0c0c;
  }

  &__yellow {
    background: #ffd91b;
  }

  &__yellow-light {
    background: rgba(255, 217, 27, 0.4);
  }

  &__pink {
    background: #f5dcd8;
  }

  &__purple {
    background: #e3b9ec;
  }

  &__purple-light {
    background: #d6d4f0;
  }

  &__orange {
    background: #f0b0b0;
  }

  &__gray {
    background: #bfbfbf;
  }
}
</style>

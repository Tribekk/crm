<template>
  <div class="content">
    <div class="overflow-x-auto -mx-2 px-3 mt-6">
      <div v-if="idDealsLoaded">
        <div
          v-for="(deal) in deals"
          :key="deals.id"
          class="box p-5 mb-6 relative"
        >
          <div class="flex justify-space-between items-center">
            <div class="text-lg text-inherit">
              {{ deal.title }}
            </div>
            <div class="flex">
              <div v-for="(tag, i) in deal.tags" :key="i" class="badge badge-info">
                {{ tag }}
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-building mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.company.entity.fullName }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.fullName"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
            </div>
            <div>
              <div class="mt-1">
                <small class="text-gray-400">ИНН</small>
                <small class="ml-1">
                  {{ deal.company.entity.inn }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.inn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
                <small class="ml-2 text-gray-400">ОГРН</small>
                <small class="ml-1">
                  {{ deal.company.entity.ogrn }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.company.entity.ogrn"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-user mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.responsibleUser.fio }}
                  <i
                    class="pi pi-copy text-gray-400 cursor-pointer"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.responsibleUser.fio"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
              </span>
            </div>
            <div>
              <div class="mt-1">
                <small class="ml-1">
                  <i class="pi pi-at text-gray-400 inline-block vertical-align-middle" />
                  <a :href="`mailto:${deal.responsibleUser.email}`" class="text-black text-underline inline-block vertical-align-middle">
                    <span class="ml-1">{{ deal.responsibleUser.email }}</span>
                  </a>
                  <i
                    class="ml-1 pi pi-copy text-gray-400 cursor-pointer inline-block vertical-align-middle"
                    v-tooltip="{content: 'Копировать'}"
                    v-clipboard="() => deal.responsibleUser.email"
                    v-clipboard:success="()=>{ $toast.success('Помещено в буфер') }"
                  />
                </small>
              </div>
            </div>
          </div>
          <div class="mt-4 flex justify-space-between">
            <div>
              <i class="pi pi-money-bill mr-1 inline-block vertical-align-middle" />
              <span>
                {{ deal.sum | priceFilter }}
              </span>
            </div>
          </div>
        </div>
      </div>
      <line-loader v-if="!idDealsLoaded"/>
    </div>
  </div>
</template>
<script>
import {priceFilter} from "@app/util/filters";
import {mapActions, mapGetters, mapMutations} from "vuex";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: "Deals",
  components: {LineLoader},
  filters: {
    priceFilter,
  },
  computed: {
    ...mapGetters({
      currentBoard: 'crm/currentBoard',
      idDealsLoaded: 'crm/idDealsLoaded',
      isCurrentBoardLoaded: 'crm/isCurrentBoardLoaded',
      boards: 'crm/boards',
      deals: 'crm/deals',
    }),
  },
  mounted() {
    this.loadBoards().then(() => {
      if (!this.isCurrentBoardLoaded && this.boards.length !== 0) {
        this.fillCurrentBoardId(this.boards[0].id);
      }
      this.loadDeals(this.currentBoard.id);
    });
  },
  methods: {
    ...mapActions({
      loadBoards: 'crm/loadBoards',
      loadDeals: 'crm/loadDeals',
    }),
    ...mapMutations({
      fillCurrentBoardId: 'crm/fillCurrentBoardId',
    }),
  },
}
</script>

<style scoped lang="scss">

</style>

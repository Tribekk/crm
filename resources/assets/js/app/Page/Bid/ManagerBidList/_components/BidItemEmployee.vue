<template>
  <div class="border-t-2 flex gap-4 mt-4 pt-4">
    <div>
      <label class="text-gray-500">
        Менеджер
      </label>
      <template>
        <button
          class="flex btn btn-sm btn-light mt-1"
          v-tooltip="{content: bid.managerFio ? 'Изменить менеджера' : 'Назначить менеджера'}"
          @click="selectManager()"
        >
          {{ bid.managerFio ?? 'Отсутствует' }}
        </button>
        <div v-else class="flex">
          {{ bid.managerFio ?? 'Отсутствует' }}
        </div>
      </template>
    </div>
    <div>
      <label class="text-gray-500">
        Агент
      </label>
      <template>
        <button
          class="flex btn btn-sm btn-light mt-1"
          v-tooltip="{content:'Изменить агента'}"
          @click="selectAgent()"
        >
          {{ bid.userFio ?? 'Отсутствует' }}
        </button>
        <div v-else class="flex">
          {{ bid.userFio ?? 'Отсутствует' }}
        </div>
      </template>
    </div>
  </div>
</template>

<script>
import ListModal from "@app/components/_ui/Modals/ListModal";
import ApiManagerService from "@/js/api/Admin/ManagerService";

export default {
  name: 'BidItemEmployee',
  props: {
    bid: {
      type: Object,
      required: true,
      default: () => {
        return {
          managerFio: null,
          userFio: null,
        }
      },
    },
  },
  data() {
    return {
      showModal: false,
    };
  },
  methods: {
    selectManager() {
      ListModal.show({
        title: 'Выбор менеджера',
        message: 'Выберите менеджера заявки',
        confirmText: 'Сохранить',
        declineText: 'Отменить',
        options: [],
        value: this.bid.manager_id,
        confirmHandler: (managerId) => {
          ApiManagerService.changeBidManager(this.bid.id, managerId);
          this.$toast.success('Успешно');
          ListModal.hide();
          this.$store.commit('bid/fillBid', {
            ...this.$store.getters['bid/bid'],
            manager_id: managerId,
            managerFio: managerId,
          });
        },
      });
    },
    selectAgent() {
      ListModal.show({
        title: 'Изменение агента',
        message: 'Выберите агента заявки',
        confirmText: 'Сохранить',
        declineText: 'Отменить',
        options: [],
        value: this.bid.user_id,
        confirmHandler: (agentId) => {
          ApiManagerService.changeBidAgent(this.bid.id, agentId);
          this.$toast.success('Успешно');
          ListModal.hide();
          this.$store.commit('bid/fillBid', {
            ...this.$store.getters['bid/bid'],
            user_id: agentId,
            userFio: agentId,
          });
        },
      });
    },
  },
}
</script>

<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
      <div class="full-width__inner">
        <div class="create-bid-dashboard">
          <div class="create-bid-dashboard-content">
            <return-route route="directories" title="Список справочников" />
          </div>
        </div>
      </div>
    </div>

    <div v-if="!loading" class="content-wrapper">
      <table v-if="hasPositions" class="table table-report table-bid-logs max-md:table-adaptive">
        <thead>
          <tr>
            <th>Наименование</th>
            <th>Флаги</th>
            <th></th>
          </tr>
        </thead>
        <tbody>
          <tr v-for="position in positions" :key="position.id">
            <td>{{ position.title }}</td>
            <td>
              <span v-if="position.is_manager">Руководитель </span>
              <span v-if="position.is_analyst">Аналитик </span>
              <span v-if="position.is_curator">Куратор </span>
              <span v-if="position.is_analyst_bo">Аналитик BO </span>
              <span v-if="position.is_curator_bo">Куратор BO </span>
            </td>
            <td class="text-right">
              <div v-if="$store.getters['user/hasPermission']('directory.write')" class="inline-flex gap-2 justify-end">
                <button class="btn btn-sm" @click="showEditPositionModal(position)">
                  Изменить
                </button>
                <button class="btn btn-sm" @click="showConfirmRemoval(position)">
                  Удалить
                </button>
              </div>
            </td>
          </tr>
        </tbody>
      </table>

      <div v-else class="alert alert-secondary mt-4">
        Справочник должностей пуст.
        <span v-if="$store.getters['user/hasPermission']('directory.write')" class="text-underline cursor-pointer"
          @click="showAddPositionModal">
          Добавить должность
        </span>
      </div>

      <div v-if="$store.getters['user/hasPermission']('directory.write')" class="text-right">
        <button class="btn btn-sm btn-primary" @click="showAddPositionModal">
          Добавить должность
        </button>
      </div>
    </div>

    <single-position ref="singlePosition" :position="singlePosition" @update="loadPositions" />
  </div>
</template>

<script>
import ApiPositionService from "@/js/api/Directories/PositionService";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import ReturnRoute from "@app/components/ReturnRoute.vue";
import SinglePosition from "@app/Page/Directories/Positions/SinglePosition.vue";

export default {
  name: "Positions",
  components: { SinglePosition, ReturnRoute },
  data() {
    return {
      loading: false,
      positions: [],
      singlePosition: {
        id: null,
        title: null,
        is_manager: false,
        is_analyst: false,
        is_curator: false,
        is_analyst_bo: false,
        is_curator_bo: false,
      },
    }
  },
  computed: {
    hasPositions() {
      return this.positions.length > 0;
    },
  },
  created() {
    this.loadPositions();
  },
  methods: {
    async loadPositions() {
      this.loading = true;
      await this.$store.dispatch('list/loadPositions')
      this.positions = this.$store.getters['list/positions'].map(position => ({
        ...position,
        is_manager: position.isManager,
        is_analyst: position.isAnalyst,
        is_curator: position.isCurator,
        is_analyst_bo: position.isAnalystBo,
        is_curator_bo: position.isCuratorBo,
      }));
      this.loading = false;
    },
    showEditPositionModal(position) {
      this.singlePosition = { ...position };
      this.$refs.singlePosition.show();
    },
    showAddPositionModal() {
      this.singlePosition = {
        id: null,
        title: null,
        is_manager: false,
        is_analyst: false,
        is_curator: false,
        is_analyst_bo: false,
        is_curator_bo: false,
      };
      this.$refs.singlePosition.show();
    },
    showConfirmRemoval(position) {
      return ConfirmModal.show({
        title: 'Удаление должности',
        message: `Вы уверены, что хотите удалить должность "${position.title}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          await this.deletePosition(position);
          ConfirmModal.hide();
        },
      });
    },
    async deletePosition(position) {
      await ApiPositionService.deletePosition(position.id);
      this.loadPositions();
    },
  }
}
</script>

<template>
  <div class="section">
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title text-center">
            Скоринг
          </div>
        </div>
      </div>
      <div class="card-content">

        <template v-if="history_exist">
          <div
            v-for="(row, index) in history"
            :key="index"
            class="card-row __b-top"
          >
            <div
              @click="toggleFolding(row.id)"
              :class="getPrescoringHeaderClass(row)"
            >
              {{ getHistoryType(row.type) }} {{ row.created_at }}
              <span v-if="row.misc && getContractType(row.misc.contract_type)">
                (для продукта: "{{ getContractType(row.misc.contract_type).title }}")
              </span>
            </div>

            <div v-if="!foldedRow(row.id)" class="card-content">
              <template v-for="(factor_id, index) in row.check_list">
                <div
                  :key="index"
                  v-if="showFactor(factor_id)"
                  class="factor-row">
                  <div class="index-column">
                    {{ index + 1 }}.
                  </div>
                  <div class="col-10">
                    {{ getFactorTitleById(factor_id) }}
                  </div>
                  <div class="col-1 text-right">
                    <svg-success v-if="!isFailedFactor(row.id, factor_id)" height="16" width="16" class="mr-2"/>
                    <svg-error v-else height="16" width="16" class="mr-2"/>
                  </div>
                </div>
              </template>
            </div>
          </div>

        </template>
        <template v-else>
          <div>Нет данных</div>
        </template>

      </div>
    </div>
  </div>
</template>

<script>
import SvgSuccess from "@app/components/svg/SvgSuccess.vue";
import SvgError from "@app/components/svg/SvgError.vue";
import {CONTRACT_TYPES_LIST} from "@app/util/constants";

export default {

  name: 'SectionScoring',
  components: {SvgError, SvgSuccess},
  props: {
    factors_list: {
      required: true,
    },
    history: {
      required: true
    }
  },

  computed: {

    failed_factors() {
      let result = {};
      for (const row of this.history) {
        if (result === undefined) result = {};
        if (result[row.id] === undefined) result[row.id] = {};

        result[row.id] = row['failed_factors'] || [];
      }
      return result;
    },

    history_exist() {
      return Object.keys(this.history).length > 0;
    },

  },

  data() {
    return {
      // факторы, которые не нужно отображать
      excluded: [],
      data_loaded: false,
      fold_states: {},
    };
  },
  methods: {
    foldedRow(id) {
      if (this.fold_states[id] === undefined) {
        this.$set(this.fold_states, id, false);
      }
      return this.fold_states[id];
    },

    toggleFolding(id) {
      if (this.fold_states[id] === undefined) {
        this.$set(this.fold_states, id, false);
      }
      this.fold_states[id] = !this.fold_states[id];
    },

    getFactorTitleById(id) {
      let title = this.factors_list[id];
      return title ? title : `Стоп фактор не определен (№${id})`;
    },

    isFailedFactor(row_id, factor_id) {
      try {
        return this.failed_factors[row_id].includes(factor_id);
      } catch (e) {
        console.warn(e);
        return false;
      }
    },

    showFactor(factor_id) {
      return !this.excluded.includes(factor_id);
    },

    getPrescoringHeaderClass(row) {
      console.log(row)
      if (!row.failed_factors || !row.failed_factors.length) {
        return 'bg-success';
      }
      return 'bg-danger';
    },

    getHistoryType(type = 'PRESCORE') {
      type = String(type).toLowerCase();
      const typeTitles = {
        prescore: 'Прескоринг',
        postscore: 'Постскоринг',
      };
      return typeTitles[type];
    },

    /**
     * Получить тип продукта
     *
     * @param typeId
     * @returns {{id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string} | {id: number, shortTitle: string, title: string}}
     */
    getContractType(typeId) {
      return Object.values(CONTRACT_TYPES_LIST).find(item => {
        return typeId === item.id;
      });
    },

  },
};
</script>
<style scoped>

.card .factor-row {
  padding: 15px 0;
  display: flex;
  border-bottom: 1px solid #80808054;
}

.card {
  height: 100vh;
  overflow: auto;
}

.card-content {
  margin-bottom: 10px;
}

.card .card-content .factor-row:last-child {
  border-bottom: none;
}

.index-column {
  width: 2%;
  white-space: nowrap;
}

.bg-success {
  background-color: #ffc107 !important;
}

.bg-danger {
  background-color: #dc3545 !important;
}

</style>

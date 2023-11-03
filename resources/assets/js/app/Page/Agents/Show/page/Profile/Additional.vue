<template>
  <div class="box p-4 mt-5">
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label>Банки, с которыми работаете</label>
          <input
            v-model="agent.banks"
            :disabled="!isEditable"
            id="banks"
            type="text" 
            class="form-control"
            placeholder="Список банков через запятую"
          >
        </div>
      </div>
    </div>
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label>Продукты, с которыми работаете</label>
          <input
            v-model="agent.products"
            :disabled="!isEditable"
            type="text" 
            id="products"
            class="form-control"
            placeholder="Список продуктов через запятую"
          >
        </div>
      </div>
    </div>
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label>Средний объем выдач в месяц</label>
          <input
            v-model="agent.monthSum"
            :disabled="!isEditable"
            id="summ"
            type="text"
            class="form-control"
            placeholder="Средний объем в рублях"
          >
        </div>
      </div>
    </div>
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label>Адрес сайта, соцсети</label>
          <input
            v-model="agent.site"
            :disabled="!isEditable"
            id="social"
            type="text"
            class="form-control"
            placeholder="URL сайта"
          >
        </div>
      </div>
    </div>
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label>Дата регистрации/начала работы в данной сфере</label>
          <yo-date-picker
            v-model="agent.registrationDate"
            :disabled="!isEditable"
            format="DD.MM.YYYY"
            name="registration_date"
            placeholder="дд.мм.гггг"
          />
        </div>
      </div>
    </div>
    <div class="mt-3">
      <div class="col-12 form-col">
        <div class="form-group">
          <label for="comment">Комментарий</label>
          <input
            v-model="agent.comment"
            :disabled="!isEditable"
            id="comment"
            type="text"
            class="form-control"
            autocomplete="off"
          >
        </div>
      </div>
    </div>

    <div class="card-content mt-3" v-if="!$store.getters['user/isAgent']">
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          name="active_out"
          id="active_out"
          type="checkbox"
          value="active_out"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('active_out') !== -1"
        >
        <label for="active_out">Активно выдающие</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="active_in"
          type="checkbox"
          value="active_in"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('active_in') !== -1"
        >
        <label for="active_in">Активно заводят</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="big"
          type="checkbox"
          value="big"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('big') !== -1"
        >
        <label for="big">Крупные заявки</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="declined"
          type="checkbox"
          value="declined"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('declined') !== -1"
        >
        <label for="declined">Отказные заявки</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="small"
          type="checkbox"
          value="small"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('small') !== -1"
        >
        <label for="small">Мелкие заявки</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="up"
          type="checkbox"
          value="up"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('up') !== -1"
        >
        <label for="up">С превышением</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="sale"
          type="checkbox"
          value="sale"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('sale') !== -1"
        >
        <label for="sale">Со скидками</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="tariff"
          type="checkbox"
          value="tariff"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('tariff') !== -1"
        >
        <label for="tariff">По базовым тарифам</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="agent"
          type="checkbox"
          value="top_agents"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('top_agents') !== -1"
        >
        <label for="agent">Топ агенты</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="integrator"
          type="checkbox"
          value="integrator"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('integrator') !== -1"
        >
        <label for="integrator">Интеграторы - платформы</label>
      </div>
      <div class="mt-3">
        <input
          :disabled="!isEditable"
          id="mfo"
          type="checkbox"
          value="banks"
          v-model="agent.tags"
          :checked="agent.tags.indexOf('banks') !== -1"
        >
        <label for="mfo">Банки / МФО</label>
      </div>
    </div>
    <button
      v-if="isEditable"
      @click="saveAgent"
      class="btn btn-primary mt-4"
    >
      Сохранить
    </button>
  </div>
</template>

<script>


import ApiAgentService from "@/api/AgentService";
import YoDatePicker from "@/components/_ui/YoDatePicker/YoDatePicker";
import mixin from "@/modules/Admin/Agents/Show/mixin";

export default {
  name: "Additional",
  mixins: [mixin],
  components: {YoDatePicker},
  data() {
    return {
      tags: [],
    }
  },
  props: {
    agent: {
      required: true
    },
  },
  methods: {
    async saveAgent() {
      this.$loader.show()
      try {
        await ApiAgentService.update(this.agent.id, this.agent);
        this.$toast.success('Изменения сохранены');
      } catch (e) {
        console.error(e);
        this.$toast.error('Произошла ошибка');
      }
      this.$loader.hide();
    },
  },
}
</script>

<style lang="scss" scoped>
</style>

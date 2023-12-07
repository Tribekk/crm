<template>
  <div>
    <div v-if="agent.manager">
      <div class="text-base">
        {{ agent.manager.fio }}
      </div>
      <div class="mt-3">
        <a :href="'tel:' + agent.manager.phone" class="text-slate-700 dark:text-gray-200 flex items-center">
          <svg-phone class="lucide w-4 h-4 mr-3"/>
          {{ agent.manager.phone | phoneFormat }}
        </a>
      </div>
      <div class="mt-2">
        <a :href="'mailto:' + agent.manager.email" class="text-slate-700 dark:text-gray-200 flex items-center">
          <svg-mail class="lucide w-4 h-4 mr-3"/>
          {{ agent.manager.email }}
        </a>
      </div>
    </div>

    <template v-if="$store.getters['user/hasPermission'](['agents.change-manager'])">
      <div
        v-if="managers.length > 0"
        class="mt-3"
      >
        <select v-model="manager" @change="updateManager" class="form-select">
          <option disabled>Выбрать</option>
          <option
            v-for="item in managers"
            :key="item.id"
            :value="item.id"
          >
            {{ item.fio }}
          </option>
        </select>
      </div>
    </template>
    <template v-else>
      Не назначен
    </template>
  </div>
</template>

<script>
import { phoneFilter } from "@app/util/filters";
import ApiManagerService from "@/js/api/Admin/ManagerService";
import SvgPhone from "@app/components/svg/SvgPhone.vue";
import SvgMail from "@app/components/svg/SvgMail.vue";

export default {
  name: "Manager",
  components: {SvgMail, SvgPhone},
  props: {
    agent: {
      required: true
    },
  },
  data() {
    return {
      manager: null,
      managers: [],
    }
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
  },
  async created() {
    await this.loadManagers()
    this.manager = this.agent.manager ? this.agent.manager.id : null
  },

  methods: {
    async loadManagers() {
      const data = await ApiManagerService.getAll();
      if (data) {
        this.managers = data;
      }
    },
    async updateManager() {
      const data = await ApiManagerService.changeCuratorByAgent(this.agent.id, this.manager);
      if (data) {
        this.agent.manager = Object.values(this.managers).find(item => item.id === parseInt(this.manager));
      }
    }
  }
}
</script>

<style lang="scss" scoped>

</style>

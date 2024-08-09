<template>
  <div>
    <div v-if="agent.curator" >
      <div class="text-base">
        {{ agent.curator.fio }}
      </div>
      <div class="mt-3">
        <a :href="'tel:' + agent.curator.phone" class="text-slate-700 dark:text-gray-200 flex items-center">
          <svg-phone class="lucide w-4 h-4 mr-3"/>
          {{ agent.curator.phone | phoneFormat }}
        </a>
      </div>
      <div class="mt-2">
        <a :href="'mailto:' + agent.curator.email" class="text-slate-700 dark:text-gray-200 flex items-center">
          <svg-mail class="lucide w-4 h-4 mr-3"/>
          {{ agent.curator.email }}
        </a>
      </div>
    </div>
    <div
      v-if="$store.getters['user/hasPermission'](['agents.change-curator']) && curators.length > 0"
      class="mt-3"
    >
      <select v-model="curator" @change="updateCurator" class="form-select">
        <option disabled>Выбрать</option>
        <option
          v-for="item in curators"
          :key="item.id"
          :value="item.id"
        >
          {{ item.fio }}
        </option>
      </select>
    </div>
  </div>
</template>

<script>
import { phoneFilter } from "@app/util/filters";
import mixin from "@/modules/Admin/Agents/Show/mixin";
import ApiCuratorService from "@/api/Admin/CuratorService";
import SvgPhone from "@/components/svg/SvgPhone";
import SvgMail from "@/components/svg/SvgMail";

export default {
  name: "Curator",
  components: {SvgMail, SvgPhone},
  props: {
    agent: {
      required: true
    },
  },
  mixins: [mixin],
  data() {
    return {
      curator: null,
      curators: [],
    }
  },
  filters: {
    phoneFormat(v) {
      return phoneFilter(v)
    },
  },
  created() {
    this.loadCurators()
    this.curator = this.agent.curator ? this.agent.curator.id : null
  },

  methods: {
    async loadCurators() {
      const data = await ApiCuratorService.getAllCurators();
      if (data) {
        this.curators = data;
      }
    },
    async updateCurator() {
      const data = await ApiCuratorService.changeCuratorByAgent(this.agent.id, this.curator);
      if (data) {
        this.agent.curator = Object.values(this.curators).find(item => item.id === parseInt(this.curator));
      }
    }
  }
}
</script>

<style lang="scss" scoped>

</style>

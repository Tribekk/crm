<template>
  <component
    :is="currentComponent"
    v-if="currentComponent"
  />
</template>

<script>

import {mapGetters} from "vuex";

const ClientEntity = () => import('./ClientEntity.vue');
const AgentEntity = () => import('./AgentEntity.vue');
export default {
  name: "EntitySettingsFactory",
  computed: {
    ...mapGetters({
      isAgent: 'user/isAgent',
      isClient: 'user/isClient',
    }),
    currentComponent() {
      if (this.isAgent) {
        return AgentEntity;
      }
      if (this.isClient) {
        return ClientEntity;
      }
      throw new Error('Нет компонента настроек для такого пользователя');
    }
  },
}
</script>

<style lang="scss" scoped>

</style>

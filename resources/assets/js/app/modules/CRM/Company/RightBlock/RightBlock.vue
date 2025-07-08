<template>
  <div id="companyRightSection" class="p-4 pt-4 flex flex-col w-full border border-gray-300 right-block gap-2 overflow-y-auto">
    <right-block-menu @change="selectSection" />
    <template v-if="currentSection === 'history'">
      <history />
      <controls />
    </template>
    <tasks v-if="currentSection === 'tasks'" />
  </div>
</template>
<script>
import Controls from "@app/modules/CRM/Company/RightBlock/Controls.vue";
import History from "@app/modules/CRM/Company/RightBlock/History.vue";
import RightBlockMenu from "@app/modules/CRM/Company/RightBlock/RightBlockMenu.vue";
import Tasks from "@app/modules/CRM/Company/RightBlock/Tasks.vue";

export default {
  name: "RightBlock",
  components: {
    Tasks,
    RightBlockMenu,
    History,
    Controls,
  },
  data() {
    return {
      currentSection: 'history',
    }
  },
  methods: {
    selectSection(section) {
      this.currentSection = section;
    },
  }
}
</script>

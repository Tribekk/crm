<template>
  <modal
    @hide="onHide"
    :clickOutside="false"
    :leftClose="true"
    ref="taskModal"
    position="right"
    size="full"
    class="no-padding"
  >
    <template v-slot:body>
      <div class="h-full">
        <div
          v-if="isTaskLoaded"
          class="flex h-full"
        >
          <left-block @change="onChange"/>
          <right-block ref="rightBlock"/>
        </div>
      </div>
    </template>
  </modal>

</template>

<script>
import LeftBlock from "@app/modules/CRM/Tasks/Task/LeftBlock";
import RightBlock from "@app/modules/CRM/Tasks/Task/RightBlock";
import {mapActions, mapGetters, mapMutations} from "vuex";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";

export default {
  name: "Task",
  components: {Modal, RightBlock, LeftBlock},
  computed: {
    ...mapGetters({
      isTaskLoaded: "task/isTaskLoaded",
      hasPreviousPage: 'hasPreviousPage',
    }),
    taskId() {
      return this.$route.params.id
    },
  },
  async created() {
    await this.loadTask(this.taskId)
    await (() => {
      this.loadTaskTarget(this.taskId)
      this.loadTaskHistory(this.taskId)
      this.loadAssignableUsers()
    })()
  },
  mounted() {
    this.$refs.taskModal.show()
  },
  methods: {
    ...mapMutations({
      resetStore: 'task/reset',
    }),
    ...mapActions({
      loadTask: "task/loadTask",
      loadTaskTarget: "task/loadTaskTarget",
      loadTaskHistory: "task/loadTaskHistory",
      loadAssignableUsers: 'tasks/loadAssignableUsers',
    }),
    show() {
      this.$refs.taskModal.show()
    },
    hide() {
      this.$refs.taskModal.hide()
    },
    onHide() {
      if (this.hasPreviousPage) {
        this.$router.go(-1)
      } else {
        this.$router.push({name: 'tasks'})
      }
    },
    onChange() {
      this.$refs.rightBlock.reload();
    }
  },
  beforeDestroy() {
    this.resetStore()
  },
}
</script>

<style scoped lang="scss">
@import "@app/modules/CRM/_styles/overlay-modal";
</style>

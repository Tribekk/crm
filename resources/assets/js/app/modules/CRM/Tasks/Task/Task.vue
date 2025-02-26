<template>
  <modal
    ref="taskModal"
    :clickOutside="false"
    :scrollable="false"
    class="no-padding"
    position="right"
    size="full"
    @hide="onHide"
  >
    <template v-slot:body>
      <div class="h-full">
        <div
          v-if="isTaskLoaded"
          class="flex h-full"
        >
          <button @click.prevent="hide" v-tooltip="'Закрыть окно'" class="close-modal">
            <i class="pi pi-times"/>
          </button>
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

<style lang="scss" scoped>
@import "@app/modules/CRM/_styles/overlay-modal";
</style>

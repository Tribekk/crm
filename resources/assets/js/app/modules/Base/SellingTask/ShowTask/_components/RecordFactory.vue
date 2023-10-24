<template>
  <component
    :is="currentComponent"
    v-bind="record"
  />
</template>

<script>
const BidStatusRecord = () => import('./BidStatusRecord');
const TaskRecord = () => import('./TaskRecord');

export default {
  name: "RecordFactory",
  props: {
    record: {
      required: true,
      type: Object,
    },
  },
  computed: {
    currentComponent() {
      if (this.record.responsible) {
        return TaskRecord;
      }
      return BidStatusRecord;
    },
  }
}
</script>

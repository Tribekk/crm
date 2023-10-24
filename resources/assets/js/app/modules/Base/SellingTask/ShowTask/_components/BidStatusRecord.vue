<template>
  <div class="text-gray-600 mt-4">
    <span>
      {{ dateTime}}
    </span>
    <span>
      {{ statusText}}
    </span>
  </div>

</template>

<script>
export default {
  name: "BidStatusRecord",
  props: {
    dateTime: {
      required: true,
      type: String,
    },
    statusText: {
      required: true,
      type: String,
    },
  }
}
</script>

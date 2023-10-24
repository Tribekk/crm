<template>
  <div class="yo-control yo-dropdown">
  </div>
</template>

<script>
import {slot as slotMixin, props as propsMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoDropdown",
  mixins: [propsMixin, slotMixin],
}
</script>

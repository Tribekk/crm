<template>
  <div class="yo-control yo-dropdown">
  </div>
</template>

<script>
import {props as propsMixin, slot as slotMixin} from '@app/components/_ui/mixins/common'

export default {
  name: "YoDropdown",
  mixins: [propsMixin, slotMixin],
}
</script>

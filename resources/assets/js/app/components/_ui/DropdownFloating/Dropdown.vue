<template>
  <floating-dropdown
    v-bind="$attrs"
    :positioning-disabled="isMobile"
    @apply-show="isMobile && onShow()"
    @apply-hide="isMobile && onHide()"
    ref="dropdown"
    @hide="$emit('hide')"
    @auto-hide="$emit('auto-hide')"
    :shown="shown"
  >
    <slot/>
    <template #popper>
      <slot name="popper"/>
    </template>
  </floating-dropdown>
</template>

<script>
import { Dropdown } from 'floating-vue'
import { isMobile } from 'mobile-device-detect';

let count = 0
export default {
  name: "DropdownFloating",
  components: {'floating-dropdown': Dropdown},
  computed: {
    isMobile() {
      return isMobile;
    },
  },
  props: {
    shown: {
      type: Boolean
    }
  },
  methods: {
    onShow () {
      if (count === 0) {
        document.body.classList.add('no-scroll')
      }
      count++
    },

    onHide () {
      count--
      if (count === 0) {
        document.body.classList.remove('no-scroll')
      }
    },
    hide(){
      this.$refs.dropdown.hide()
    }
  },
}
</script>

<style>

</style>

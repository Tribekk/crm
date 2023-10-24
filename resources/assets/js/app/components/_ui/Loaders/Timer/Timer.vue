<template>
  <span 
    :class="customClass"
  >
    {{ formattedTime }}
  </span>
</template>

<script>

export default {
  name: 'Timer',
  props: {
    time: {
      default: '',
    },
    customClass: {
      default: 'text-4xl font-medium text-primary',
    },
  },
  data() {
    return {
      timerInterval: null,
      timePassed: null,
      timeLeft: null,
    }
  },
  created() {
    this.timePassed = 0;
    this.timeLeft = this.time;
    this.timerInterval = null;
  },
  mounted() {
    this.startTimer();
  },
  computed: {
    formattedTime() {
      return this.formatTime(this.timeLeft);
    },
  },
  methods: {

    startTimer() {
      this.timerInterval = setInterval(() => {
        this.timePassed = this.timePassed += 1;
        this.timeLeft = this.time - this.timePassed;
        
        if (this.timeLeft === 0) {
          clearInterval(this.timerInterval);
          this.$emit('timeUp')
        }
      }, 1000);
    },

    formatTime(time) {
      const minutes = Math.floor(time / 60);
      let seconds = time % 60;

      if (seconds < 10) {
        seconds = `0${ seconds }`;
      }

      return `${ minutes }:${ seconds }`;
    },
  }
}
;
</script>

<style lang="scss" scoped>

</style>

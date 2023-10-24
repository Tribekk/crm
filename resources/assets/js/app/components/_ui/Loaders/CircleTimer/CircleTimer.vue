<template>
  <div class="base-timer">
    <svg class="base-timer__svg" viewBox="0 0 100 100" xmlns="http://www.w3.org/2000/svg">
      <g class="base-timer__circle">
        <circle class="base-timer__path-elapsed" cx="50" cy="50" r="45"></circle>
        <path :class="getRemainingPathColor" id="base-timer-path-remaining"
              :stroke-dasharray="getCircleDasharray"
              class="base-timer__path-remaining" d="M 50, 50 m -45, 0 a 45,45 0 1,0 90,0 a 45,45 0 1,0 -90,0"
        ></path>
      </g>
    </svg>
    <span id="base-timer-label" class="base-timer__label">
      {{ formattedTime }}
    </span>
  </div>
</template>

<script>
const FULL_DASH_ARRAY = 283;

const COLOR_CODES = {
  info: {
    color: "green"
  },
  warning: {
    color: "yellow",
    threshold: 30
  },
  alert: {
    color: "orange",
    threshold: 10
  },
  gray: {
    color: "gray"
  }
};

export default {
  name: 'CircleTimer',
  props: {
    time: {
      default: '',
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
    getRemainingPathColor() {
      const {alert, warning, info, gray} = COLOR_CODES;
      if (this.timeLeft <= alert.threshold) {
        return alert.color;
      } else if (this.timeLeft === 0) {
        return gray.color
      } else if (this.timeLeft <= warning.threshold) {
        return warning.color
      }
      return info.color
    },
    getCircleDasharray() {
      return `${ (
        this.calculateTimeFraction() * FULL_DASH_ARRAY
      ).toFixed(0) } 283`;
    }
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

    calculateTimeFraction() {
      const rawTimeFraction = this.timeLeft / this.time;
      return rawTimeFraction - (1 / this.time) * (1 - rawTimeFraction);
    },
  }
}
;
</script>

<style lang="scss" scoped>

.base-timer {
  position: relative;
  width: 100px;
  height: 100px;
}

.base-timer__svg {
  transform: scaleX(-1);
}

.base-timer__circle {
  fill: none;
  stroke: none;
}

.base-timer__path-elapsed {
  stroke-width: 7px;
  stroke: grey;
}

.base-timer__path-remaining {
  stroke-width: 7px;
  stroke-linecap: round;
  transform: rotate(90deg);
  transform-origin: center;
  transition: 1s linear all;
  fill-rule: nonzero;
  stroke: currentColor;
}

.base-timer__path-remaining.green {
  color: rgb(65, 184, 131);
}

.base-timer__path-remaining.yellow {
  color: #ffcf11;
}

.base-timer__path-remaining.orange {
  color: #ffa400;
}

.base-timer__path-remaining.gray {
  color: grey;
}

.base-timer__label {
  position: absolute;
  width: 100px;
  height: 100px;
  top: 0;
  display: flex;
  align-items: center;
  justify-content: center;
  font-size: 32px;
}

</style>

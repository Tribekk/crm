<template>
  <div class="grid grid-cols-12 gap-6 mt-5">
    <div class="col-span-6 sm:col-span-6 md:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <!--              -->
            <svg-round-success class="lucide report-box__icon text-success"/>
            <div class="ml-auto">
              <div class="report-box__indicator bg-success cursor-pointer">
                -%
                <svg-arrow-up class="lucide w-4 h-4 ml-0.5"/>
              </div>
            </div>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ pagination.total }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Всего
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-dollar class="lucide report-box__icon text-primary"/>
            <div class="ml-auto">
              <div class="report-box__indicator bg-success cursor-pointer">
                -%
                <svg-arrow-up class="lucide w-4 h-4 ml-0.5"/>
              </div>
            </div>
          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistics.effective || 0 }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Эффективные
          </div>
        </div>
      </div>
    </div>
    <div class="col-span-6 sm:col-span-6 md:col-span-3 intro-y">
      <div class="report-box zoom-in">
        <div class="box p-5">
          <div class="flex">
            <svg-percent class="lucide report-box__icon text-primary"/>

            <div class="report-box__indicator bg-success cursor-pointer ml-auto">
              -%
              <svg-arrow-up class="lucide w-4 h-4 ml-0.5"/>
            </div>

          </div>
          <div class="text-3xl font-medium leading-8 mt-6">
            {{ statistics.NEW || 0 }}
          </div>
          <div class="text-base text-slate-500 mt-1">
            Новые
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>
import _ from 'lodash'
import SvgRoundSuccess from "@app/components/svg/SvgRoundSuccess.vue";
import SvgArrowUp from "@app/components/svg/SvgArrowUp.vue";
import SvgDollar from "@app/components/svg/SvgDollar.vue";
import SvgPercent from "@app/components/svg/SvgPercent.vue";

export default {
  name: "Widgets",

  props: ['pagination', 'statistics'],

  components: {SvgPercent, SvgDollar, SvgArrowUp, SvgRoundSuccess},

  computed: {
  },

  methods: {
  }
}
</script>

<style lang="scss" scoped>


</style>

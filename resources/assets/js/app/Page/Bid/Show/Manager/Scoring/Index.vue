<template>
  <div class="content pb-8">

    <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
      <tbody>
      <tr v-for="(item, key) in scoring" :key="key">
        <td>
          {{ item.title }}
        </td>
        <td>
          <div v-if="item.status === 'OK'" class="tag tag_bg-success w-min text-white">
            Ок
          </div>
          <div v-if="item.status === 'BAD'" class="tag tag_bg-danger w-min text-white">
            Стоп
          </div>
          <div v-if="item.status === 'WARNING'" class="tag tag_bg-warning w-min text-white">
            Внимание
          </div>
        </td>

        <td>
          <div>
            {{ item.info }}
          </div>

          <template
            v-if="item.payload &&item.payload.type && item.payload.type === 'founderList' && item.payload.list.length > 0"
          >
            <hr class="my-2"/>
            <ul>
              <li v-for="(el, payloadKey) in item.payload.list" :key="payloadKey">
                <div>
                  <div v-if="el.type === 'PERSON'">
                    <div class="font-medium">
                      {{ el.fio }}
                      <span v-if="el.position" class="font-light text-gray-500">
                            ( {{ el.position }} )
                          </span>
                      <span v-if="el.country" class="font-medium text-warning"> - {{ el.country }} </span>
                      <span v-if="el.sharePercent" class="font-medium text-gray-500"> ( Доля {{
                          el.sharePercent
                        }}% )</span>
                    </div>

                  </div>
                  <div v-else>
                    <div class="font-medium">
                      {{ el.fullName }}
                      <span v-if="el.country" class="font-medium text-warning"> - {{ el.country }} </span>
                      <span v-if="el.sharePercent" class="font-medium text-gray-500"> ( Доля {{
                          el.sharePercent
                        }}% )</span>
                    </div>

                  </div>
                </div>
              </li>
            </ul>
          </template>

          <div v-if="item.payload &&item.payload.text">
            <hr class="my-2"/>
            {{ item.payload.text }}
          </div>

          <div v-if="item.payload &&item.payload.link">
            <hr class="my-2"/>
            <a :href="item.payload.link" class="text-green-500 flex items-center">
              Источник
              <svg-link class="ml-3"/>
            </a>
          </div>
        </td>
      </tr>

      </tbody>
    </table>

  </div>
</template>

<script>
import SvgXCircle from "@app/components/svg/SvgXCircle.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import ApiBidService from "@/js/api/BidService";
import { mapGetters } from "vuex";

export default {
  name: "Index",
  components: {SvgLink, SvgXCircle},
  data() {
    return {
      scoring: [],
    }
  },
  computed: {
    ...mapGetters({
      bid: 'bid/bid',
    }),
  },

  created() {
    this.score()
  },

  methods: {
    score() {
      ApiBidService.getScore(this.bid.id)
        .then(response => {
          this.scoring = response.scoring
        })
        .finally(() => {
        })
    },
  },

}
</script>

<style scoped>
</style>

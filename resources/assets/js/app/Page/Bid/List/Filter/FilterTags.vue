<template>
  <v-dropdown>
    <div
      :class="{'_active-filter':propModel.length>0}"
      class="filter-button filter-tag"
    >
      Теги
      <svg-arrow-down width="20"/>
    </div>

    <template #popper>
      <div class="dropdown-menu">
        <div class="dropdown-content">
          <div class="property-list">
            <div class="form-group">
              <div>
                <input
                  :checked="selectedAllTypes"
                  @change="selectAllTagTypes"
                  type="checkbox"
                  id="tagTypeAll"
                >
                <label for="tagTypeAll">Выбрать все</label>
              </div>
            </div>
            <div
              v-for="type in tagList" :key="'tagType-' + type"
              class="form-group flex justify-space-between mt-4"
            >
              <div>
                <input
                  v-model="propModel"
                  :id="'tag-'+type"
                  type="checkbox"
                  :value="type"
                >
                <label :for="'tag-'+type" class="mr-2">
                  {{ getBidTagTitle(type) }}
                </label>
              </div>
            </div>
          </div>
        </div>
      </div>
    </template>
  </v-dropdown>
</template>

<script>

import {  BidTags } from "@/js/api/Enums/EnumList";
import SvgArrowDown from "@app/components/svg/SvgArrowDown.vue";

export default {
  name: "FilterTags",
  components: {SvgArrowDown,},
  props: {
    value: {
      required: true,
      default: []
    }
  },
  computed: {
    tagList() {
      return Object.keys(BidTags)
    },
    selectedAllTypes() {
      return this.propModel.length === this.tagList.length
    },
    propModel: {
      get() {
        return this.value
      },
      set(value) {
        this.$emit('input', value)
      },
    },

  },
  methods: {
    selectAllTagTypes() {
      let isSelectedAll = this.propModel.length === this.tagList.length;
      if (!isSelectedAll) {
        this.propModel = this.tagList
        return
      }
      this.propModel = []
    },

    getBidTagTitle(value){
      return BidTags.from(value).title
    }
  }
}
</script>

<style lang="scss" scoped>

</style>

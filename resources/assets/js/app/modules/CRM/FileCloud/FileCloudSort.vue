<template>
  <div>
    <v-dropdown ref="dropdown">
      <div class="filter-button filter-tag">
        <button class="ml-4 btn btn-sm cursor-pointer">
          <i v-if="sort.direction === 'asc'" class="pi pi-sort-amount-down-alt mr-2"/>
          <i v-else class="pi pi-sort-amount-down mr-2"/>
          {{ sortByList[sort.sortBy].title }}
          <i class="pi pi-angle-down ml-2"/>
        </button>
      </div>

      <template #popper>
        <div class="dropdown-menu">
          <div class="dropdown-content">
            <div v-for="sortBy in sortByList" class="dropdown-item" @click="sortByChange(sortBy.value)">
              <i v-if="sortBy.value === sort.sortBy" class="pi pi-chevron-down mr-2"/>
              {{ sortBy.title }}
            </div>
            <hr class="my-2"/>
            <div v-for="sortDirection in sortDirectionList" class="dropdown-item"
                 @click="directionChange(sortDirection.value)">
              <i v-if="sortDirection.value === sort.direction" class="pi pi-chevron-down mr-2"/>
              {{ sortDirection.title }}
            </div>
          </div>
        </div>
      </template>
    </v-dropdown>
  </div>
</template>
<script>

import {mapGetters, mapMutations} from "vuex";
import SvgUserX from "@app/components/svg/SvgUserX.vue";

export default {
  name: "FileCloudSort",
  components: {SvgUserX},
  methods: {
    ...mapMutations({
      setSortBy: 'fileCloud/setSortBy',
      setSortDirection: 'fileCloud/setSortDirection',
    }),
    sortByChange(sortBy) {
      this.setSortBy(sortBy);
      this.sortChange();
    },
    directionChange(direction) {
      this.setSortDirection(direction);
      this.sortChange();
    },
    sortChange() {
      localStorage.setItem('file-cloud.sort', JSON.stringify(this.sort));
      this.$emit('change');
      this.$refs.dropdown.hide()
    },
  },
  computed: {
    ...mapGetters({
      sort: 'fileCloud/sort',
    }),
  },
  data() {
    return {
      sortByList: {
        name: {
          value: 'name',
          title: 'По названию',
        },
        createdAt: {
          value: 'createdAt',
          title: 'По дате создания',
        },
      },
      sortDirectionList: {
        asc: {
          value: 'asc',
          title: 'По возрастанию',
        },
        desc: {
          value: 'desc',
          title: 'По убыванию',
        },
      },
    };
  },
  mounted() {
    if (localStorage.getItem('file-cloud.sort')) {
      const sort = JSON.parse(localStorage.getItem('file-cloud.sort'));
      this.setSortBy(sort.sortBy);
      this.setSortDirection(sort.direction);
      this.$emit('change');
    }
  },
}
</script>

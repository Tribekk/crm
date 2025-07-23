<template>
  <div id="tableAnalytics" class="table-analytics mt-4">
    <table class="table">
      <thead class="break-spaces">
      <tr>
        <th-sort
          :sort="sort"
          @sort="onSort"
          name="issued_channel"
          label="Банк"
        />
        <th-sort
          :sort="sort"
          @sort="onSort"
          name="commission"
          label="Сумма КВ"
        />
      </tr>
      </thead>
      <tbody>
      <tr class="bg-green-row cursor-pointer">
        <td>ВСЕГО ПО КОМПАНИИ:</td>
        <td>{{ data.commission | priceFilter }}</td>
      </tr>
      <template v-for="(organization, i) in data.items">
        <tr :key="i" :class="['cursor-pointer', i % 2 === 0 ? 'bg-orange-row' : 'bg-blue-row']">
          <td>
            <div class="flex items-center gap-2">
              <i v-if="isShow(organization)" class="pi pi-minus-circle cursor-pointer no-print"
                 @click="hideOrganization(organization)"/>
              <i v-else class="pi pi-plus-circle cursor-pointer no-print" @click="showOrganization(organization)"/>
              {{ organization.title }}
            </div>
          </td>
          <td>{{ organization.commission | priceFilter }}</td>
        </tr>
        <tr
          v-for="(channel, j) in organization.items"
          v-show="isShow(organization)"
          :class="{
            'bg-orange-row-1': j % 2 === 0,
            'bg-blue-row-1': j % 2 !== 0
          }"
          class="interactive"
        >
          <td>{{ DealIssuedChannel.from(channel.issued_channel) }}</td>
          <td>{{ channel.commission | priceFilter }}</td>
        </tr>
      </template>
      </tbody>
    </table>
  </div>
</template>

<script>
import {priceFilter} from "@/js/api/filters/filters";
import ThSort from "@/js/analytics/components/Table/ThSort.vue";
import {DealIssuedChannel} from "@app/modules/CRM/Enum/EnumList";

export default {
  name: "ConsolidatedBanksTable",
  components: {ThSort},
  props: {
    data: {
      type: Object,
      required: true
    },
    from: {
      type: String,
      required: true
    },
    to: {
      type: String,
      required: true
    },
    sort: {
      type: Object,
      required: true
    },
  },
  filters: {
    priceFilter
  },
  data() {
    return {
      show: [],
      DealIssuedChannel,
    };
  },
  methods: {
    isShow(organization) {
      return this.show.includes(organization.title);
    },
    showOrganization(organization) {
      if (this.isShow(organization)) {
        return;
      }
      this.show.push(organization.title);
    },
    hideOrganization(organization) {
      if (!this.isShow(organization)) {
        return;
      }
      const i = this.show.indexOf(organization.title);
      this.show.splice(i, 1);
    },
    onSort(column, direction) {
      this.$emit('sort', column, direction);
    },
  }
}
</script>



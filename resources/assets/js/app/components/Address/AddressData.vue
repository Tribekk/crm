<template>
  <div>
    <template v-if="view === 'row'">
      <div class="row form-group">
        <div class="col-2 mt-4">
          <input
            type="text"
            v-model="address.region"
            placeholder="Регион"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-1 mt-4">
          <input
            type="text"
            v-model="address.postcode"
            placeholder="Индекс"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-2 mt-4">
          <input
            type="text"
            v-model="address.district"
            placeholder="Район"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-2 mt-4">
          <input
            type="text"
            v-model="address.city"
            placeholder="Город"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-2 mt-4">
          <input
            type="text"
            v-model="address.street"
            placeholder="Улица"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-1 mt-4">
          <input
            type="text"
            v-model="address.building"
            placeholder="Дом"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-1 mt-4">
          <input
            type="text"
            v-model="address.frame"
            placeholder="Корпус"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-1 mt-4">
          <input
            type="text"
            v-model="address.room"
            placeholder="Помещение"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
      </div>
    </template>
    <template v-else>
      <div class="px-4 grid grid-cols-3 gap-2">
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.region"
            placeholder="Регион"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.postcode"
            placeholder="Индекс"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.district"
            placeholder="Район"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.city"
            placeholder="Город"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.street"
            placeholder="Улица"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.building"
            placeholder="Дом"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.frame"
            placeholder="Корпус"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
        <div class="col-span-1 text-gray-400 flex items-center"></div>
        <div class="col-span-2 relative">
          <input
            type="text"
            v-model="address.room"
            placeholder="Помещение"
            class="form-control form-control-sm"
            @change="onChange"
          />
        </div>
      </div>
    </template>
  </div>
</template>

<script>

export default {
  name: "AddressData",
  data() {
    return {
      skeletonAddress: {
        region: null,
        postcode: null,
        district: null,
        street: null,
        building: null,
        frame: null,
        room: null,
      },
      address: {},
    };
  },
  props: {
    value: {
      type: [Object, null],
      default: () => {}
    },
    view: {
      type: String,
      default: 'row'
    }
  },
  created() {
    this.address = !this.value ? { ...this.skeletonAddress } : { ...this.value }
  },
  methods: {
    onChange() {
      this.$emit('change', this.address)
    }
  },
  watch: {
    value: {
      deep: true,
      handler: function () {
        this.address = !this.value ? { ...this.skeletonAddress } : { ...this.value }
      }
    }
  }
}
</script>


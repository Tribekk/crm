<template>
  <modal ref="changesModal">
    <template v-slot:title>
      Измененные данные
    </template>
    <template v-slot:body>

      <table v-if="changes" class="table table-report">
        <thead>
        <tr>
          <th>Поле</th>
          <th>Было</th>
          <th>Стало</th>
        </tr>
        </thead>
        <tbody>

        <template
          v-for="(field,key) in changes"
        >
          <tr :key="key" class="cursor-pointer">
            <td>
              {{ field.title }}
            </td>
            <td>
              <div>
                {{ field.oldValue || '-' }}
              </div>
            </td>
            <td>
              <div>
                {{ field.newValue || '-' }}
              </div>
            </td>

          </tr>
        </template>
        </tbody>
      </table>

    </template>
  </modal>
</template>

<script>
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";

export default {
  name: "ChangeModal",
  components: {Modal},
  props: ['changes'],
  methods: {
    show() {
      this.$refs.changesModal.show()
    },
  },
  watch: {}
}
</script>

<style lang="scss" scoped>

</style>

<template>
  <div class="row form-group items-top my-4">
    <div class="col-12 col-md-7">
      <div class="flex justify-space-between items-center">
        <input
          v-model="filter.search"
          :disabled="disabled"
          autocomplete="off"
          class="form-control w-full box _md_small mr-2"
          placeholder="Быстрый поиск по тексту, заголовку задачи или по названию сделки"
          type="text"
          @input="onChange"
        >
        <yo-button
          :disabled="disabled || !filter.search"
          class="btn btn-sm mr-4"
          label="Очистить"
          @click="searchClear"
        />
      </div>
      <div class="flex items-center mt-2">
        <div v-if="showStatus" class="btn-group w-auto mr-4">
          <yo-button
            :class="{'btn-primary': filter.isActive}"
            :disabled="disabled"
            class="btn btn-sm"
            label="Активные"
            @click="onChangeIsActiveFilter"
          />
          <yo-button
            v-if="position.isCurator"
            :class="{'btn-primary': filter.isCheck}"
            :disabled="disabled"
            class="btn btn-sm"
            label="На проверке"
            @click="onChangeIsCheckFilter"
            :badge="checkTaskCount"
          />
          <yo-button
            :class="{'btn-primary': filter.isClosed}"
            :disabled="disabled"
            class="btn btn-sm"
            label="Закрытые"
            @click="onChangeIsClosedFilter"
          />
        </div>
        <div
          v-if="!$store.getters['user/hasPermission']('task.accessOnlyMy')"
          class="btn-group w-auto mr-4"
        >
          <yo-button
            :class="{'btn-primary': filter.iAmResponsible}"
            :disabled="disabled"
            class="btn btn-sm"
            label="Я исполнитель"
            @click="onChangeIAmResponsible"
          />
          <yo-button
            :class="{'btn-primary': filter.iAmAuthor}"
            :disabled="disabled"
            class="btn btn-sm"
            label="Я автор"
            @click="onChangeIAmAuthor"
          />
        </div>
      </div>
    </div>
    <div class="col-12 col-md-5">
      <div class="flex justify-end items-center">
        <date-range
          v-if="filter.isClosed"
          labelFrom="закрыты с"
          v-model="filter.finishDate"
          :disabled="disabled"
          position-from="right"
          position-to="right"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          @input="onChange"
        />
        <date-range
          v-else
          v-model="filter.createdAt"
          labelFrom="созданы с"
          :disabled="disabled"
          position-from="right"
          position-to="right"
          format="DD.MM.YYYY"
          placeholder="дд.мм.гггг"
          @input="onChange"
        />
      </div>
    </div>
  </div>
</template>
<script>


import DateRange from "@app/components/_ui/DateRange.vue";
import {mapGetters} from "vuex";
import TaskService from "@/js/api/Tasks/TaskService";
import {hasStorage, objectStorage, remember} from "@/js/api/utils/storage";

export default {
  name: "TaskFilter",
  components: {DateRange},
  props: {
    disabled: {
      type: Boolean,
      default: false
    },
    showStatus: {
      type: Boolean,
      default: true
    },
  },
  data() {
    return {
      filter: {
        search: null,
        iAmResponsible: false,
        iAmAuthor: false,
        isActive: false,
        isCheck: false,
        isClosed: false,
        createdAt: {
          from: null,
          to: null,
        },
        finishDate: {
          from: null,
          to: null,
        },
      },
      checkTaskCount: 0,
    }
  },
  computed: {
    ...mapGetters({
      position: 'user/position',
    }),
  },
  mounted() {
    if (hasStorage('crm.tasks.task-filter')) {
      this.filter = {
        ...this.filter,
        ...objectStorage('crm.tasks.task-filter', {})
      }
      if (!this.filter.isClosed) {
        this.filter = {
          ...this.filter,
          finishDate: {from: null, to: null}
        }
      } else {
        this.filter = {
          ...this.filter,
          createdAt: {from: null, to: null}
        }
      }
      this.onChange();
    }
    this.getCheckTaskCount()
  },
  methods: {
    getCheckTaskCount() {
      TaskService.getCheckTaskCount().then(response => this.checkTaskCount = response)
    },
    onChange() {
      remember('crm.tasks.task-filter', this.filter)
      if (!this.showStatus) {
        this.filter = { ...this.filter, isActive: false, isCheck: false, isClosed: false}
      }
      this.$emit('change', this.filter)
    },
    searchClear() {
      this.filter = {...this.filter, search: null}
      this.onChange()
    },
    onChangeIsActiveFilter() {
      this.filter = {...this.filter, isActive: !this.filter.isActive, finishDate: {from: null, to: null}}
      if (this.filter.isActive) {
        this.filter = {...this.filter, isCheck: false, isClosed: false}
      }
      this.onChange()
    },
    onChangeIsCheckFilter() {
      this.filter = {...this.filter, isCheck: !this.filter.isCheck, finishDate: {from: null, to: null}}
      if (this.filter.isCheck) {
        this.filter = {...this.filter, isActive: false, isClosed: false}
      }
      this.onChange()
    },
    onChangeIsClosedFilter() {
      if (this.filter.isClosed) {
        this.filter = {...this.filter, createdAt: {from: null, to: null}}
      } else {
        this.filter = {...this.filter, finishDate: {from: null, to: null}}
      }
      this.filter = {...this.filter, isClosed: !this.filter.isClosed}
      if (this.filter.isClosed) {
        this.filter = {...this.filter, isActive: false, isCheck: false}
      }
      this.onChange()
    },
    onChangeIAmResponsible() {
      this.filter = {...this.filter, iAmResponsible: !this.filter.iAmResponsible}
      this.onChange()
    },
    onChangeIAmAuthor() {
      this.filter = {...this.filter, iAmAuthor: !this.filter.iAmAuthor}
      this.onChange()
    },
    clearFilter() {
      this.filter = {
        search: null,
        iAmResponsible: false,
        iAmAuthor: false,
        isActive: false,
        isCheck: false,
        isClosed: false,
        createdAt: {
          from: null,
          to: null,
        },
        finishDate: {
          from: null,
          to: null,
        },
      }
      this.onChange()
    },
    queryFilter(query) {
      if (!!query.search) {
        this.filter = {...this.filter, search: query.search}
      }
      if (!!query.from || !!query.to) {
        this.filter = {...this.filter, createdAt: {
            from: query.from ?? null,
            to: query.to ?? null,
          }}
      }
      if (!!query.finishDate) {
        const options = query.finishDate.split(';');
        this.filter = {...this.filter, finishDate: {
          from: options[0] ?? null,
          to: options[1] ?? null,
        }}
      }
      if (!!query.statuses) {
        this.filter = {...this.filter, isActive: false, isClosed: false, isCheck: false}
        if (!query.finishDate) {
          this.filter = {...this.filter, finishDate: {from: null, to: null}}
        }
        if (!query.from && !query.to) {
          this.filter = {...this.filter, createdAt: {from: null, to: null}}
        }
      }
      if (!!query.responsible) {
        this.filter = {...this.filter, iAmResponsible: false, iAmAuthor: false}
      }
      this.onChange()
    },
  },
}
</script>


import TaskService from "../../../api/Tasks/TaskService"
import ApiUserService from "@/js/api/UserService";
import _ from 'lodash'

const getDefaultState = () => {
  return {
    tasks: [],
    pagination: {
      total: 0,
      lastPage: 1,
      page: 1,
      itemsPerPage: 10,
    },
    stat: {
      estimateInMinutes: 0,
    },
    sort: {
      direction: 'asc',
      column: 'responsible_date',
    },
    filter: {},
    isTaskListLoading: false,
    viewType: 'table',
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state: state,
  getters: {
    tasks: state => state.tasks,
    stat: state => state.stat,
    pagination: state => state.pagination,
    filter: state => state.filter,
    isTaskListLoading: state => state.isTaskListLoading,
    viewType: state => state.viewType,
  },
  mutations: {
    fillTasks: (state, payload) => {
      state.tasks = payload
    },
    fillStat: (state, payload) => {
      state.stat = payload
    },
    fillPagination: (state, {total, lastPage}) => {
      state.pagination.total = total
      state.pagination.lastPage = lastPage
    },
    fillItemsPerPage: (state, payload) => state.pagination.itemsPerPage = payload,
    fillFilter: (state, payload) => state.filter = payload,
    fillPage: (state, payload) => state.pagination.page = payload,
    fillIsTaskListLoading: (state, payload) => state.isTaskListLoading = payload,
    fillViewType: (state, payload) => state.viewType = payload,
    prepareCriteriaForCalendarView: state => {
      delete state.filter.createdAt
      delete state.filter.finishDate
      state.sort.direction = 'asc'
      state.pagination.itemsPerPage = 10
    },
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadTasks({commit, getters}, silent = false) {
      if (getters.viewType === 'calendar') {
        commit('prepareCriteriaForCalendarView')
      }
      if (!silent) commit('fillIsTaskListLoading', true)
      return TaskService.getTasks(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
        commit('fillStat', response.stat ?? {})
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
  }
}

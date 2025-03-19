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
    sort: {
      direction: 'asc',
      column: 'responsible_date',
    },
    filter: {},
    isTaskListLoading: false,
    types: [],
    typesById: {},
    assignableUsers: [],
    viewType: 'table',
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state: state,
  getters: {
    tasks: state => state.tasks,
    pagination: state => state.pagination,
    filter: state => state.filter,
    isTaskListLoading: state => state.isTaskListLoading,
    types: state => state.types,
    typesForSelect: state => state.types.map(item => ({label: item.title, value: item.id})),
    isTypesLoaded: state => state.types.length > 0,
    titleById: state => id => state.typesById[id].title,
    assignableUsers: state => state.assignableUsers,
    viewType: state => state.viewType,
  },
  mutations: {
    fillTasks: (state, payload) => {
      state.tasks = payload
    },
    fillTypes: (state, payload) => {
      state.types = payload
      state.typesById = _.keyBy(payload, 'id')
    },
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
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
    loadTypes({commit}) {
      return TaskService.getTypes().then(list => commit('fillTypes', list))
    },
    loadAssignableUsers({commit}) {
      return ApiUserService.getAssignableUsers().then(users => commit('fillAssignableUsers', users))
    },
    loadTasks({commit, getters}) {
      if (getters.viewType === 'calendar') {
        commit('prepareCriteriaForCalendarView')
      }
      commit('fillIsTaskListLoading', true)
      return TaskService.getTasks(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
    loadTasksGroupByStatus({commit, getters}) {
      return TaskService.getTasks(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
  }
}

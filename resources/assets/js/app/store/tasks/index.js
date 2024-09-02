import TaskService from "../../../api/Tasks/TaskService"
import _ from 'lodash'
import {startOfMonth, endOfMonth, format} from "date-fns";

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
      direction: 'desc',
      column: 'plannedDate',
    },
    filter: {},
    isTaskListLoading: false,
    types: [],
    typesById: {},
    assignableUsers: [],
    viewType: 'list',
    listType: 'all',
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
    listType: state => state.listType,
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
    fillListType: (state, payload) => state.listType = payload,
    prepareCriteriaForCalendarView: (state, date) => {
      delete state.filter.createdAt
      delete state.filter.finishDate

      state.filter.plannedDate = {
        from: format(startOfMonth(date), 'yyyy-MM-dd'),
        to: format(endOfMonth(date), 'yyyy-MM-dd'),
      }

      state.sort.direction = 'asc'

      state.pagination.itemsPerPage = null
    },
    prepareCriteriaForListView: state => {
      state.sort.direction = 'desc'
      state.pagination.itemsPerPage = 10
    },
    prepareCriteriaForListType: (state, type) => {
      if (type === 'asResponsible') {
        delete state.filter.responsibleFio
      } else if (type === 'asAuthor') {
        delete state.filter.authorFio
      }
    },
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadTypes({commit}) {
      return TaskService.getTypes().then(list => commit('fillTypes', list))
    },
    loadAssignableUsers({commit}) {
      return TaskService.getAssignableUsers().then(users => commit('fillAssignableUsers', users))
    },
    loadTasks({commit, getters, dispatch}) {
      commit('prepareCriteriaForListType', getters.listType)

      if (getters.viewType === 'calendar-month') {
        commit('prepareCriteriaForCalendarView', new Date())
      } else {
        commit('prepareCriteriaForListType')
      }

      if (getters.listType === 'asResponsible') {
        dispatch('loadTasksAsResponsible')
      } else if (getters.listType === 'asAuthor') {
        dispatch('loadTasksAsAuthor')
      } else {
        dispatch('loadAllTasks')
      }
    },
    loadAllTasks({commit, state}) {
      commit('fillIsTaskListLoading', true)
      return TaskService.getTasks(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
    loadTasksAsResponsible({commit, state}) {
      commit('fillIsTaskListLoading', true)
      return TaskService.getTasksAsResponsible(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
    loadTasksAsAuthor({commit, state}) {
      commit('fillIsTaskListLoading', true)
      return TaskService.getTasksAsAuthor(state.filter, state.pagination.page, state.pagination.itemsPerPage, state.sort).then(response => {
        commit('fillTasks', response.items)
        commit('fillPagination', response)
      }).finally(() => commit('fillIsTaskListLoading', false))
    },
  }
}

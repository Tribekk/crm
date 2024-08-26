import TaskService from "../../../api/Tasks/TaskService"
import _ from 'lodash'

const getDefaultState = () => {
  return {
    task: {},
    history: [],
  }
}

const state = getDefaultState()

export default {
  namespaced: true,
  state: state,
  getters: {
    task: state => state.task,
    history: state => state.history,
    isTaskLoaded: state => state.task.id !== undefined,
  },
  mutations: {
    fillTypes: (state, payload) => {
      state.types = payload
      state.typesById = _.keyBy(payload, 'id')
    },
    fillTask: (state, payload) => state.task = payload,
    fillTaskTarget: (state, payload) => state.task.target = payload,
    fillTaskHistory: (state, payload) => state.history = payload,
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadTask({commit}, id) {
      return TaskService.getTask(id).then(data => commit('fillTask', data))
    },
    loadTaskTarget({commit}, id) {
      return TaskService.getTaskTarget(id).then(data => commit('fillTaskTarget', data))
    },
    loadTaskHistory({commit}, id) {
      return TaskService.getTaskHistory(id).then(data => commit('fillTaskHistory', data))
    },
  }
}

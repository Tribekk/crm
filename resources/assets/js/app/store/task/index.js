import TaskService from "../../../api/Tasks/TaskService"
import _ from 'lodash'
import ApiUserService from "@/js/api/UserService";
import ApiHistoryService from "@/js/api/CRM/HistoryService";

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
    fillTask: (state, payload) => state.task = payload,
    fillTaskHistory: (state, payload) => state.history = payload,
    reset: state => Object.assign(state, getDefaultState()),
  },
  actions: {
    loadTask({commit}, id) {
      return TaskService.getTask(id).then(data => commit('fillTask', data))
    },
    recalculateTimes({commit}, id) {
      return TaskService.recalculateTimes(id).then(data => commit('fillTask', data))
    },
    loadTaskHistory({commit}, id) {
      return ApiHistoryService.getTaskHistory(id).then(data => commit('fillTaskHistory', data))
    },
  }
}

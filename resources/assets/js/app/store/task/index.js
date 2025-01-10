import TaskService from "../../../api/Tasks/TaskService"
import _ from 'lodash'
import ApiUserService from "@/js/api/UserService";

const getDefaultState = () => {
  return {
    task: {},
    history: [],
    assignableUsers: [],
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
    assignableUsers: state => state.assignableUsers,
  },
  mutations: {
    fillTypes: (state, payload) => {
      state.types = payload
      state.typesById = _.keyBy(payload, 'id')
    },
    fillTask: (state, payload) => state.task = payload,
    fillTaskTarget: (state, payload) => state.task.target = payload,
    fillTaskHistory: (state, payload) => state.history = payload,
    fillAssignableUsers: (state, payload) => state.assignableUsers = payload,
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
    loadAssignableUsers({commit}) {
      return ApiUserService.getAssignableUsers()
        .then(users => commit('fillAssignableUsers', users));
    },
  }
}

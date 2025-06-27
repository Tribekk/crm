import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export let list = {
  namespaced: true,
  state: {
    boards: [], // http://localhost:89/api/crm/v1/boards
    boardStates: [], // http://localhost:89/api/crm/v1/boards/states
    boardVerbose: [], // http://localhost:89/api/crm/v1/boards/verbose
    departments: [], // http://localhost:89/api/departments
    taskTypes: [], // http://localhost:89/api/task-types
    userEmployees: [], // http://localhost:89/api/users/employees
    userCurators: [], // http://localhost:89/api/users/curators
    userGroupByDepartment: [], // http://localhost:89/api/users/get-group-by-department
    // 'tasks/loadTypes',
  },
  getters,
  mutations,
  actions,
};

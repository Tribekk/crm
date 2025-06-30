import getters from './getters'
import mutations from './mutations'
import actions from './actions'

export let list = {
  namespaced: true,
  state: {
    boards: [], // api/crm/v1/boards
    boardStates: [], // api/crm/v1/boards/states
    boardVerbose: [], // api/crm/v1/boards/verbose
    departments: [], // api/departments
    taskTypes: [], // api/task-types
    userEmployees: [], // api/users/employees
    userCurators: [], // api/users/curators
    userGroupByDepartment: [], // api/users/get-group-by-department
    roles: [], // api/roles
    positions: [], // api/positions
    agents: [], // api/agents
  },
  getters,
  mutations,
  actions,
};

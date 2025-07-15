export default {
  fillBoards(state, payload) {
    state.boards = payload
  },
  fillBoardStates(state, payload) {
    state.boardStates = payload
  },
  fillBoardVerbose(state, payload) {
    state.boardVerbose = payload
  },
  fillDepartments(state, payload) {
    state.departments = payload
  },
  fillTaskTypes(state, payload) {
    state.taskTypes = payload
  },
  fillUserEmployees(state, payload) {
    state.userEmployees = payload
  },
  fillUserCurators(state, payload) {
    state.userCurators = payload
  },
  fillUserGroupByDepartment(state, payload) {
    state.userGroupByDepartment = payload
  },
  fillRoles(state, payload) {
    state.roles = payload
  },
  fillPositions(state, payload) {
    state.positions = payload
  },
}

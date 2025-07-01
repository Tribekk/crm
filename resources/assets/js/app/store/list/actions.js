import CrmService from "@/js/api/CRM/CrmService";
import ApiDepartmentService from "@/js/api/Directories/DepartmentService";
import ApiTaskTypeService from "@/js/api/Directories/TaskTypeService";
import ApiUserService from "@/js/api/UserService";
import ApiPermissionService from "@/js/api/PermissionService";
import ApiPositionService from "@/js/api/Directories/PositionService";

export default {
  loadBoards({commit, state}) {
    if (state.boards?.length > 0) return Promise.resolve(state.boards)
    return CrmService.getBoards().then(response => {
      commit('fillBoards', response ?? []);
      return response;
    });
  },
  loadBoardStates({commit, state}) {
    if (state.boardStates?.length > 0) return Promise.resolve(state.boardStates)
    return CrmService.getAllStates().then(response => {
      commit('fillBoardStates', response ?? []);
      return response;
    });
  },
  loadBoardVerbose({commit, state}) {
    if (state.boardVerbose?.length > 0) return Promise.resolve(state.boardVerbose)
    return CrmService.getBoardsVerbose().then(response => {
      commit('fillBoardVerbose', response ?? []);
      return response;
    });
  },
  loadDepartments({commit, state}, forcedly = false) {
    if (state.departments?.length > 0 && !forcedly) return Promise.resolve(state.departments)
    return ApiDepartmentService.getDepartments().then(response => {
      commit('fillDepartments', response ?? []);
      return response;
    });
  },
  loadTaskTypes({commit, state}, forcedly = false) {
    if (state.taskTypes?.length > 0 && !forcedly) return Promise.resolve(state.taskTypes)
    return ApiTaskTypeService.getTaskTypes().then(response => {
      commit('fillTaskTypes', response ?? []);
      return response;
    });
  },
  loadUserEmployees({commit, state}) {
    if (state.userEmployees?.length > 0) return Promise.resolve(state.userEmployees)
    return ApiUserService.getEmployees().then(response => {
      commit('fillUserEmployees', response ?? []);
      return response;
    });
  },
  loadUserCurators({commit, state}) {
    if (state.userCurators?.length > 0) return Promise.resolve(state.userCurators)
    return ApiUserService.getCuratorUsers().then(response => {
      commit('fillUserCurators', response ?? []);
      return response;
    });
  },
  loadUserGroupByDepartment({commit, state}) {
    if (state.userGroupByDepartment?.length > 0) return Promise.resolve(state.userGroupByDepartment)
    return ApiUserService.getGroupByDepartment().then(response => {
      commit('fillUserGroupByDepartment', response ?? []);
      return response;
    });
  },
  loadRoles({commit, state}, forcedly = false) {
    if (state.roles?.length > 0 && !forcedly) return Promise.resolve(state.roles)
    return ApiPermissionService.getRoleList().then(response => {
      commit('fillRoles', response ?? []);
      return response;
    });
  },
  loadPositions({commit, state}, forcedly = false) {
    if (state.positions?.length > 0 && !forcedly) return Promise.resolve(state.positions)
    return ApiPositionService.getPositions().then(response => {
      commit('fillPositions', response ?? []);
      return response;
    });
  },
}

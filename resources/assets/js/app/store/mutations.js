export default {
  setMobileProject: (state, value) => state.mobileMode = value,
  setShowMenu: (state, value) => state.showMenu = value,
  setPurchaseData: (state, value) => state.purchaseData = value,
  setBanksConfigs: (state, value) => state.banksConfigs = value,
  /** Справочники */
  setDirectories: (state, value) => state.directories = value,
  setCrmBoards: (state, value) => state.crmBoards = value,
  setDepartments: (state, value) => state.departments = value,
  setPreviousPage: (state, value) => state.previousPage = value,
};

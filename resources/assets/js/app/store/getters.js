export default {
  mobileMode: state => state.mobileMode,
  showMenu: state => state.showMenu,
  banksConfigs: state => state.banksConfigs,
  /** Справочник менеджеров */
  managersDirectory: state => state.directories.managers,
  /** Справочник агентов */
  agentsDirectory: state => state.directories.agents,
  crmBoards: state => state.crmBoards,
  departments: state => state.departments,
  previousPage: state => state.previousPage,
  hasPreviousPage: state => !!state.previousPage?.name,
};

export default {
  mobileMode: state => state.mobileMode,
  showMenu: state => state.showMenu,
  banksConfigs: state => state.banksConfigs,
  crmBoards: state => state.crmBoards,
  departments: state => state.departments,
  previousPage: state => state.previousPage,
  hasPreviousPage: state => !!state.previousPage?.name,
};

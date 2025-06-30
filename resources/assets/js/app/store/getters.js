export default {
  showMenu: state => state.showMenu,
  banksConfigs: state => state.banksConfigs,
  crmBoards: state => state.crmBoards,
  previousPage: state => state.previousPage,
  hasPreviousPage: state => !!state.previousPage?.name,
  sipuni: state => state.sipuni,
};

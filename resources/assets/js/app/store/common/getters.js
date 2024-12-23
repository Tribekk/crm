export default {
  /** Количество заявок, направленных менеджеру */
  bidPassedCount: state => state.bidPassedCount,
  nonViewedTasks: state => state.nonViewedTasks,
  nonViewedTasksCount: state => state.nonViewedTasks.length,
  isTaskNonViewed: state => taskId => state.nonViewedTasks.includes(taskId),
  dealYears: state => state.dealYears,
}

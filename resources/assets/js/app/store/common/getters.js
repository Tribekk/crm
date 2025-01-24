export default {
  nonViewedTasksCount: state => state.nonViewedTasks.length,
  isTaskNonViewed: state => taskId => state.nonViewedTasks.includes(taskId),
  dealYears: state => state.dealYears,
}

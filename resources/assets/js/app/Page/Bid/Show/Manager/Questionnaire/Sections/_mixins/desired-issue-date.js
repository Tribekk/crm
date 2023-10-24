export default {
  computed: {
    minDesiredIssueDate() {
      const date = new Date();
      const resultDate = new Date(date.setDate(date.getDate() + 1))
      return resultDate.getUTCFullYear() + '-' + (resultDate.getUTCMonth() + 1) + '-' + resultDate.getUTCDate();
    }
  }
}

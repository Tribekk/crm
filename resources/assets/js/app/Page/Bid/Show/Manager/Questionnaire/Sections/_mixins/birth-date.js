export default {

  computed: {
    maxDateForBirthDateField() {
      const year = new Date().getFullYear() - 20;
      return `${year}-12-31`;
    },
  }

}

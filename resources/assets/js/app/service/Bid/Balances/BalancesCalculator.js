class BalancesCalculator {

  static finance_rules = {
    code_1100: ['code_1110', 'code_1120', 'code_1130', 'code_1140', 'code_1150', 'code_1160', 'code_1170', 'code_1180', 'code_1190'],
    code_1200: ['code_1210', 'code_1220', 'code_1230', 'code_1240', 'code_1250', 'code_1260'],
    code_1300: ['code_1310', 'code_1320', 'code_1340', 'code_1350', 'code_1360', 'code_1370'],
    code_1400: ['code_1410', 'code_1420', 'code_1430', 'code_1450'],
    code_1500: ['code_1510', 'code_1520', 'code_1530', 'code_1540', 'code_1550'],
    code_1600: ['code_1100', 'code_1200'],
    code_1700: ['code_1300', 'code_1400', 'code_1500'],
    code_2100: ['code_2110', 'code_2120'],
    code_2200: ['code_2210', 'code_2220', 'code_2100'],
    code_2300: ['code_2310', 'code_2320', 'code_2330', 'code_2340', 'code_2350', 'code_2200'],
    code_2400: ['code_2410', 'code_2430', 'code_2450', 'code_2460', 'code_2300'],
  }

  /**
   * Балансы за определенный период
   * Данные изменяются по ссылке в переданном объекте балансов
   * 
   * @param balances
   * @returns {Object}
   */
  static calculateBalances(balances) {
    for (const resultField in this.finance_rules) {
      const fieldsToSum = this.finance_rules[resultField];
      let result = 0;
      for (const fieldCode of fieldsToSum) {
        result += parseFloat(balances[fieldCode]) || 0;
      }
      balances[resultField] = result;
    }
    return balances;
  }

}

export default BalancesCalculator;

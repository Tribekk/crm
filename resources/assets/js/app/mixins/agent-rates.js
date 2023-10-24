import _ from "lodash";

export default {
  methods: {
    fillEmptyRatesFromDefault() {
      const defaultRates = this.rates.DEFAULT;

      // Проходимся по всем банкам и заполняем из значений по умолчанию если их нет
      for (const rate of defaultRates) {
        for (const bankSlug in this.rates) {
          if (bankSlug === 'DEFAULT') {
            continue;
          }
          const bankRates = this.rates[bankSlug];
          const productRates = bankRates.find(item => item.typeProduct === rate.typeProduct);
          if (!productRates) {
            const clone = _.cloneDeep(rate);
            clone.bankSlug = bankSlug;
            this.rates[bankSlug].push(clone);
          }
        }
      }
    }
  }
}

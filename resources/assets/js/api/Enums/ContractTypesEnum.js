/** Типы продукта */
export const ContractTypesEnum = {
  PUBLIC: {
    id: 0,
    shortTitle: 'БГ',
    fullTitle: 'Банковская гарантия'
  },
  CREDIT_BANK: {
    id: 7,
    shortTitle: 'КИК',
    fullTitle: 'Кредит на исполнение контракта'
  },
  KG: {
    id: 13,
    shortTitle: 'КГ',
    fullTitle: 'Коммерческая гарантия'
  },
  CREDIT_FOR_FUNDS_REFILL: {
    id: 11,
    shortTitle: 'КОС',
    fullTitle: 'Кредит на пополнение оборотных средств'
  },
  CORPORATE: {
    id: 17,
    shortTitle: 'КорпБГ',
    fullTitle: 'Корпоративная банковская гарантия'
  },
  CORPORATE_CREDIT: {
    id: 18,
    shortTitle: 'КорпКредит',
    fullTitle: 'Корпоративный кредит'
  },
  LEASING: {
    id: 19,
    shortTitle: 'Лизинг',
    fullTitle: 'Лизинг'
  },
  CRAUD_CREDIT: {
    id: 21,
    shortTitle: 'КраудКредит',
    fullTitle: 'Крауд Кредит'
  }
}

/**
 * Вывести наименование продукта
 */
export const getContractTypeName = (type) => {
  const bgType = Object.values(ContractTypesEnum).find(item => item.id === parseInt(type, 10));
  return bgType === undefined ? 'Не определен' : bgType.shortTitle;
}

/**
 * Вывести наименование продукта
 */
export const getContractTypeFullName = (type) => {
  const bgType = Object.values(ContractTypesEnum).find(item => item.id === parseInt(type, 10));
  return bgType === undefined ? 'Не определен' : bgType.fullTitle;
}

/** Федеральные законы */
export const FZ_LAWS = [
  {
    id: 0,
    value: 44,
    name: '44-ФЗ',
    contract_type: [0],
  },
  {
    id: 1,
    value: 223,
    name: '223-ФЗ',
    contract_type: [0],
  },
  {
    id: 2,
    value: 185,
    name: '185-ФЗ',
    contract_type: [0],
  }
]

export const CONTRACT_TYPES_LIST = {
  PUBLIC: {
    id: 0,
    title: 'Банковская гарантия',
    shortTitle: 'БГ',
  },
  CREDIT_BANK: {
    id: 7,
    title: 'Кредит на исполнение контракта',
    shortTitle: 'КИК',
  },
  CREDIT_ONCE: {
    id: 8,
    title: 'Разовый кредит',
    shortTitle: 'РК',
  },
  CREDIT_NON_RENEWABLE: {
    id: 9,
    title: 'Невозобновляемая Кредитная Линия',
    shortTitle: 'НКЛ',
  },
  CREDIT_FOR_FUNDS_REFILL: {
    id: 11,
    title: 'Кредит на пополнение оборотных средств',
    shortTitle: 'КОС',
  },
  CONTRACT_TYPE_KG: {
    id: 13,
    title: 'Коммерческая гарантия',
    shortTitle: 'КГ',
  },
  CONTRACT_TYPE_CORPORATE: {
    id: 17,
    title: 'Корпоративная банковская гарантия',
    shortTitle: 'КорпБГ',
  },
  CONTRACT_TYPE_CORPORATE_CREDIT: {
    id: 18,
    title: 'Корпоративный Кредит',
    shortTitle: 'КорпКредит',
  },
  CONTRACT_TYPE_CRAUD_CREDIT: {
    id: 21,
    title: 'Крауд Кредит',
    shortTitle: 'КраудКредит',
  },
}

export const TAX_SYSTEMS = {
  OSN: 'ОСН',
  USN: 'УСН',
};


export const PROMO_POPUP_SHOWN="promo-popup-shown"
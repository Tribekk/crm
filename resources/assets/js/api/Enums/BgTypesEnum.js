/** Типы банковских гарантий */
export const BgTypesEnum = {
  CONTRACT: {
    id: 0,
    value: 0,
    name: 'Исполнение обязательств',
    shortName: 'Исполнение',
    contract_types: [0, 13, 17],
  },
  TENDER: {
    id: 1,
    value: 1,
    name: 'Тендерная гарантия',
    shortName: 'Тендерная',
    contract_types: [0, 13, 17],
  },
  AVANS: {
    id: 2,
    value: 2,
    name: 'Возврат аванса',
    shortName: 'Аванс',
    contract_types: [0, 13, 17],
  },
  PROVISION: {
    id: 3,
    value: 3,
    name: 'Гарантийные обязательства',
    shortName: 'ГО',
    contract_types: [0, 13, 17],
  },
  CREDIT_ONCE: {
    id: 8,
    value: 8,
    name: 'Разовый кредит',
    shortName: 'Разовый',
    contract_types: [7, 18],
  },
  CREDIT_NON_RENEWABLE: {
    id: 9,
    value: 9,
    name: 'Невозобновляемая Кредитная Линия',
    shortName: 'НКЛ',
    contract_types: [7, 18],
  },
  CREDIT_RENEWABLE: {
    id: 10,
    value: 10,
    name: 'Возобновляемая Кредитная Линия',
    shortName: 'ВКЛ',
    contract_types: [18],
  },
  CREDIT_FOR_CONTRACT: {
    id: 11,
    value: 11,
    name: 'Кредит на исполнение контракта',
    shortName: 'КИК',
    contract_types: [18],
  },
}

/**
 * Вывести наименование типа БГ
 */
export const getBgTypeName = (type) => {
  const bgType = Object.values(BgTypesEnum).find(item => item.id === parseInt(type, 10));
  return bgType === undefined ? 'Не определен' : bgType.name;
}

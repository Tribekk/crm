export const BidStatusesEnum = {
  STATUS_PRESCORE_DECLINED: {id: 12, title: 'Не допущена'},
  NOT_COMPLETED: {id: 1, title: 'Выбор банка'},
  STATUS_DRAFT: {id: 2, title: 'Черновик'},
  STATUS_PASSED_TO_BANK: {id: 3, title: 'Направлена'},
  STATUS_REVIEW: {id: 20, title: 'Рассмотрение'},
  STATUS_RETURNED_TO_REWORK: {id: 13, title: 'Доработка'},
  STATUS_PROPOSAL_PREPARATION: {id: 4, title: 'Подготовка условий'},
  STATUS_PROPOSAL_SENT: {id: 5, title: 'Одобрено'},
  STATUS_MATCHING: {id: 19, title: 'Предложен проект'},
  STATUS_PROPOSAL_ACCEPTED: {id: 6, title: 'Принята'},
  STATUS_WAITING_SIGNING: {id: 15, title: 'Ожидает подписания'},
  STATUS_RELEASED: {id: 7, title: 'Выдана'},
  STATUS_CLIENT_DECLINED: {id: 10, title: 'Неактуальна'},
  STATUS_BANK_DECLINED: {id: 11, title: 'Отказ'},
  STATUS_CLOSED: {id: 16, title: 'Истекла'},
  STATUS_REMOVED: {id: 18, title: 'Удалена'},
  STATUS_VERIFY: {id: 17, title: 'Проверка корректности'},
}

export const BidStatusesForFilterEnum = {
  STATUS_PRESCORE_DECLINED: {id: 12, title: 'Не допущена'},
  NOT_COMPLETED: {id: 1, title: 'Выбор банка'},
  STATUS_DRAFT: {id: 2, title: 'Черновик'},
  STATUS_PASSED_TO_BANK: {id: 3, title: 'Направлена'},
  STATUS_REVIEW: {id: 20, title: 'Рассмотрение'},
  STATUS_RETURNED_TO_REWORK: {id: 13, title: 'Доработка'},
  STATUS_PROPOSAL_PREPARATION: {id: 4, title: 'Подготовка условий'},
  STATUS_PROPOSAL_SENT: {id: 5, title: 'Одобрено'},
  STATUS_MATCHING: {id: 19, title: 'Предложен проект'},
  STATUS_PROPOSAL_ACCEPTED: {id: 6, title: 'Принята'},
  STATUS_WAITING_SIGNING: {id: 15, title: 'Ожидает подписания'},
  STATUS_RELEASED: {id: 7, title: 'Выдана'},
  STATUS_CLOSED: {id: 16, title: 'Истекла'},
  STATUS_CLIENT_DECLINED: {id: 10, title: 'Неактуальна'},
  STATUS_BANK_DECLINED: {id: 11, title: 'Отказ'},
}

export const BidStatusesForNotificationEnum = {
  STATUS_DRAFT: {id: 2, title: 'Черновик (создание заявки)'},
  STATUS_PASSED_TO_BANK: {id: 3, title: 'Направлена'},
  STATUS_REVIEW: {id: 20, title: 'Рассмотрение'},
  STATUS_PROPOSAL_PREPARATION: {id: 4, title: 'Подготовка условий'},
  STATUS_RETURNED_TO_REWORK: {id: 13, title: 'Доработка'},
  STATUS_PROPOSAL_SENT: {id: 5, title: 'Одобрено'},
  PROPOSAL_ACCEPTED: {id: 6, title: 'Предложение принято'},
  STATUS_RELEASED: {id: 7, title: 'Выдана'},
  STATUS_BANK_DECLINED: {id: 11, title: 'Отказ'},
  STATUS_CLIENT_DECLINED: {id: 10, title: 'Отказ клиента'},
  STATUS_MATCHING: {id: 19, title: 'Предложен проект'},
}

/**
 * Вывести наименование статуса
 */
export const getBidStatusesTitle = (statusId) => {
  const status = Object.values(BidStatusesEnum).find(item => item.id === parseInt(statusId, 10));
  return status === undefined ? 'Не допущена' : status.title;
}


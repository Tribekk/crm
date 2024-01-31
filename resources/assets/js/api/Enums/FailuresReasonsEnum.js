// import AbstractEnum from './AbstractEnum';

export default {
  LONG_TIME: { id: 0, title: 'Ушел в другой банк (долго)', is_required_comment: false },
  EXPENSIVE: { id: 1, title: 'Ушел в другой банк (дорого)', is_required_comment: false },
  BANK_REFUSAL: { id: 2, title: 'Отказ банка', is_required_comment: false },
  ANOTHER_BANK: { id: 3, title: 'Выпущена в другом банке', is_required_comment: true, comment_label: 'Укажите банк' },
  LOST: { id: 4, title: 'Проиграл в аукционе/решили не участвовать', is_required_comment: false },
}

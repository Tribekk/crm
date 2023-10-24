const list = {
  // 1 банк, 2 банка, 6 банков
  'bank': ['банк', 'банка', 'банков'],
  // 1 заявка, 2 заявки, 6 заявок
  'bid': ['заявка', 'заявки', 'заявок'],
  // chosen для числительных мужского рода
  'chosen_m': ['выбран', 'выбрано', 'выбрано'],
  // 1 партнеру, 2 партнерам, 6 партнерам
  'to_partner': ['партнеру', 'партнерам', 'партнерам'],
  // 1 день, 2 дня, 6 дней
  'day' : ['день', 'дня', 'дней'],
};

/**
 * @param {String} slug
 * @param {Number} amount - целочисленные значения
 * @returns {String}
 */
export const message = (slug, amount) => {
  const values = list[slug];
  
  if (!values) {
    throw new Error(`Unknown slug "${slug}"`);
  }

  const amountInString = String(amount);
  const lastDigits = parseInt(amountInString.slice(-2) || 0);

  if (lastDigits >= 5 && lastDigits < 21) {
    return values[2];
  }

  const lastDigit = parseInt(amountInString.slice(-1) || 0);

  if (lastDigit === 1) {
    return values[0];
  }

  if (lastDigit > 1 && lastDigit < 5) {
    return values[1];
  }

  return values[2];
}

import differenceInDays from 'date-fns/differenceInDays';
import differenceInYears from 'date-fns/differenceInYears';

/**
 * Пароль
 * @type {{params: string[], message: string, validate: (function(*, {min: *, max: *}): *)}}
 */
const passwordLength = {
  validate: (value, { min, max }) => {
    const length = value.length
    return length >= min && length <= max
  },
  params: ['min', 'max'],
  message: 'Пароль должен быть не менее {min} символов и не более {max}'
};
/**
 * Повтор пароль совпадает
 * @type {{params: string[], message: string, validate: (function(*, {password: *}): boolean)}}
 */
const passwordConfirmation = {
  validate: (value, { password }) => {
    return value === password
  },
  params: ['password'],
  message: 'Пароли не совпадают'
};
/**
 * Разрешённые для пароля символы
 * @type {{message: string, validate: (function(*): boolean)}}
 */
const passwordSymbols = {
  validate: (value) => {
    return /^[a-zA-Z0-9!@#$%^&*()\\[\]{}?=_+-]+$/.test(value)
  },
  message: 'Используйте цифры, прописные и строчные буквы, знаки пунктуации: !@#$%^&*()-_=+[]{}?'
};
const notTooOld = {
  validate: (value) => {
    const date = new Date(value);
    return differenceInDays(date, new Date('1900-01-01')) > 0
  },
};

const notFuture = {
  validate: (value) => {
    const date = new Date(value);
    return differenceInDays(date, new Date()) <= 0;
  },
};

const adult = {
  validate: (value) => {
    return differenceInYears(new Date(), new Date(value)) > 16;
  },
};

const validBik = {
  validate: value => {
    return String(value).length === 9;
  },
}

const validBankAccountNumber = {
  validate: value => {
    return String(value).length === 20;
  },
}

const notEmptyAddress = {
  validate: value => {
    if (typeof value === 'object') {
      const str = value.str || value.strOrigin;
      return !!str;
    }
    return !!value;
  }
}

/**
 * Адрес не введено вручную, а получен из доверенного источника
 */
const isVerifiedAddress = {
  validate: value => {
    if (typeof value === 'object') {
      return value.isVerified === true;
    }
    return false;
  }
}

const notEmptyShare = {
  validate: value => {
    return !!parseFloat(value); 
  }
}

/**
 * Динамическое правило, должно всегда возвращать false,
 * тк оно включается только при первышении суммы доли 
 * 
 * @type {{validate: (function(): boolean)}}
 */
const shareholdersShareSumValid = {
  validate: () => {
    return false;
  }
}

const validSnils = {
  validate: value => {
    return /\d{3}-\d{3}-\d{3}\s\d{2}/.test(String(value));
  }
}

const greaterThanZero = {
  validate: value => {
    return value > 0;
  }
}

/**
 * Разница между текущим значением, и значением целевого поля меньше указанной величины
 */
const validAssetsAndObligations = {
  params: ["targetValue"],
  validate: (value, {targetValue}) => {
    if (targetValue === undefined) {
      return true;
    }
    return Math.abs(value - targetValue) <= 2 ;
  },
}

/**
 * Телефон не имеет 6 повторящихся символов
 */
const phoneWithoutMultiRepetitions = {
  validate: value => {
    return !/(\S)(?: ?\1){6,}/.test(String(value));
  }
}

/**
 * Проверяем не состоит ли ИНН из повторяющихся символов
 * 
 * @type {{validate: ((function(*): (boolean|boolean))|*)}}
 */
const validInn = {
  validate: value => {
    value = String(value);
    if (value.length === 10 && /(.)\1{9}/.test(value)) {
      return false;
    }
    if (value.length === 12 && /(.)\1{11}/.test(value)) {
      return false;
    }
    return true;
  }
}

const validPhone = {
  validate: value => {
    return /\+7\s\(\d{3}\)\s\d{3}\s\d{2}\s\d{2}/.test(value);
  }
}

/**
 * 2 слова кириллицей
 * @type {{validate: (function(*): *)}}
 */
const validContactName = {
  validate: value => {
      value = String(value).trim();
      return /^[а-яё -]+$/i.test(value) && /\s/.test(value);
  }
}

/**
 * не пропускается латиницу
 * @type {{validate: (function(*): *)}}
 */
const onlyCyrillic = {
  validate: value => {
    value = String(value).trim();
    return /^[а-я\W\d]+$/i.test(value);
  }
}

/**
 * валидация ОКПД
 * @type {{validate: (function(*): boolean)}}
 */
const okpd = {
  validate: value => {
    value = String(value).trim();
    return /^(\d{2}\.){1,3}\d{1,3}$|^\d{2}$/.test(value);
  }
}

const okato = {
  validate: value => {
    value = String(value).trim();
    if (value.length <= 11 && /^[0-9]+$/.test(value)) {
      return true;
    }
    return false;
  }
}

export {
  passwordLength,
  passwordConfirmation,
  passwordSymbols,
  notFuture,
  notTooOld,
  adult,
  validBik,
  validBankAccountNumber,
  notEmptyAddress,
  isVerifiedAddress,
  validSnils,
  notEmptyShare,
  shareholdersShareSumValid,
  greaterThanZero,
  validAssetsAndObligations,
  phoneWithoutMultiRepetitions,
  validInn,
  validPhone,
  validContactName,
  onlyCyrillic,
  okpd,
  okato,
}



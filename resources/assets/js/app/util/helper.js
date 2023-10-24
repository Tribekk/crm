import { PROMO_POPUP_SHOWN } from "./constants";

export const localeMonthList = () => {

  const result = [];

  for (let i = 1; i <= 12; i++) {
    const objDate = new Date();
    objDate.setDate(1);
    objDate.setMonth(i - 1);

    const monthTitle = objDate.toLocaleString('ru', {month: "long"});
    result.push({
      id: i,
      // Делаем первую букву заглавной
      title: monthTitle.charAt(0).toUpperCase() + monthTitle.slice(1),
    })
  }

  return result;
}

export const localeSum = (value) => {
  const number = parseFloat(value) || 0;
  return number.toFixed(2).replace(/\d(?=(\d{3})+\.)/g, '$& ');
}

export const isIp = (inn) => {
  return String(inn).trim().length === 12;
}

export const isUl = (inn) => {
  return String(inn).trim().length === 10;
}

export const randomId = () => {
  return String(Date.now()).substr(-8) + Math.floor(Math.random() * 10000);
}

export const uuidv4 = () => {
  return ([1e7] + -1e3 + -4e3 + -8e3 + -1e11).replace(/[018]/g, c =>
    (c ^ crypto.getRandomValues(new Uint8Array(1))[0] & 15 >> c / 4).toString(16)
  );
}

export const getBackendValidationErrorsPlain = (errors) => {
  return Object.values(errors)
    .reduce((stack, error) => stack.concat(error), []);
}

export const handleRequestException = (exception, toast) => {
  if (exception?.response?.status === 403) {
    toast.error('Действие запрещено');
  } else if (exception?.response?.status === 400) {
    toast.error(getBackendValidationErrorsPlain(exception.response.data.errors).join('\n'));
  } else {
    console.error(exception);
    toast.error('Произошла ошибка');
  }
}

export const isUndefinedOrNull = (value) => {
  return value === undefined || value === null;
}

export const isEmptyString = (value) => {
  if (isUndefinedOrNull(value)) {
    return true;
  }
  return String(value).trim() === '';
}

export const isAddressObject = value => {
  if (isUndefinedOrNull(value)) {
    return false;
  }
  return value.strOrigin !== undefined;
}

export const isEmptyAddressObject = value => {
  if (!isAddressObject(value)) {
    return true;
  }
  return String(value.str).trim() === '';
}

export const isQuestionnaireFieldEmpty = value => {
  if (isUndefinedOrNull(value) || isEmptyString(value) || Number.isNaN(value)) {
    return true;
  }

  if (Array.isArray(value)) {
    return value.length === 0;
  }

  if (isAddressObject(value)) {
    return isEmptyAddressObject(value);
  }

  return false;
}

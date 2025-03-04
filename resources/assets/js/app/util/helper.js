export const isIp = (inn) => {
  return String(inn).trim().length === 12;
}

export const isUl = (inn) => {
  return String(inn).trim().length === 10;
}

export const fioSplit = (fio) => {
  let fioInArray = fio.trim().replace(/\s{2,}/g, ' ').split(' ').map(str => str.trim());
  if (fioInArray.length <= 1) {
    return null;
  }
  let result = {
    lastName: fioInArray[0],
    firstName: fioInArray[1],
    middleName: null,
  }
  if (fioInArray.length >= 3) {
    fioInArray.splice(0, 2);
    result = {...result, middleName: fioInArray.join(' ')};
  }
  return result;
}

export const getBackendValidationErrorsPlain = (errors, withFieldNames = false) => {
  const result = []

  for (const fieldName in errors) {
    const fieldErrors = errors[fieldName]
    if (withFieldNames) {
      result.push(`${fieldName}: ${fieldErrors.join(', ')}`)
    } else {
      result.push(fieldErrors.join(', '))
    }
  }

  return result
}

export const handleRequestException = (exception, toast, withFieldNames = false) => {
  if (exception?.response?.status === 403) {
    toast.error('Действие запрещено');
  } else if (exception?.response?.status === 422) {
    toast.error(getBackendValidationErrorsPlain(exception.response.data.errors, withFieldNames).join('\n'));
  } else {
    console.error(exception);
    toast.error('Произошла ошибка');
  }
}

export const getIntegerStorage = (key, defaultValue) => {
  return localStorage.getItem(key)
    ? parseInt(localStorage.getItem(key), 10)
    : defaultValue;
}

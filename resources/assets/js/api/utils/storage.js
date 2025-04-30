export const remember = (key, value) => {
  if (typeof value === 'object') {
    sessionStorage.setItem(key, JSON.stringify(value))
    localStorage.setItem(key, JSON.stringify(value))
    return
  }
  sessionStorage.setItem(key, value)
  localStorage.setItem(key, value)
}
export const forget = (key) => {
  sessionStorage.removeItem(key)
  localStorage.removeItem(key)
}
export const hasStorage = (key) => {
  return sessionStorage.getItem(key) || localStorage.getItem(key)
}
export const storage = (key, defaultValue) => {
  if (sessionStorage.getItem(key)) return sessionStorage.getItem(key)
  return localStorage.getItem(key)
    ? localStorage.getItem(key)
    : defaultValue;
}

export const integerStorage = (key, defaultValue) => {
  if (sessionStorage.getItem(key)) return parseInt(sessionStorage.getItem(key), 10)
  return localStorage.getItem(key)
    ? parseInt(localStorage.getItem(key), 10)
    : defaultValue;
}

export const booleanStorage = (key, defaultValue) => {
  if (sessionStorage.getItem(key)) return sessionStorage.getItem(key) === 'true'
  return localStorage.getItem(key)
    ? localStorage.getItem(key) === 'true'
    : defaultValue;
}

export const objectStorage = (key, defaultValue) => {
  if (sessionStorage.getItem(key)) return JSON.parse(sessionStorage.getItem(key))
  return localStorage.getItem(key)
    ? JSON.parse(localStorage.getItem(key))
    : (defaultValue ?? {});
}

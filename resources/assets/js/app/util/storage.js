export const getInteger = (key, defaultValue) => {
  return localStorage.getItem(key)
    ? parseInt(localStorage.getItem(key), 10)
    : defaultValue;
}

export const getObject = (key, defaultValue) => {
  return localStorage.getItem(key)
    ? JSON.parse(localStorage.getItem(key), 10)
    : defaultValue;
}

import Cookies from 'js-cookie';

export const THEME_DARK = 'dark';
export const THEME_LIGHT = 'light';

export function applyTheme() {
  document.documentElement.classList.remove('dark', 'light');
  document.documentElement.classList.add(retrieveTheme());
}

function persistTheme(theme) {
  Cookies.set('theme', theme);
  localStorage.setItem('theme', theme);
  applyTheme();
}

export function persistDarkTheme() {
  persistTheme(THEME_DARK);
}

export function persistLightTheme() {
  persistTheme(THEME_LIGHT);
}

export function turnTheme() {
  if (retrieveTheme() === THEME_LIGHT) {
    persistDarkTheme()
    return
  }
  persistLightTheme()
}

export function retrieveTheme() {
  return Cookies.get('theme') || localStorage.getItem('theme') || THEME_LIGHT;
}

export function removeTheme() {
  Cookies.remove('theme');
  localStorage.removeItem('theme');
}

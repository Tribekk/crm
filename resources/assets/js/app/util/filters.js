import moment from "moment/moment";

export function numberFilter(value) {
  if (!value) return '0'

  return String(value).replace(/\B(?=(\d{3})+(?!\d))/g, " ")
}

export function priceFilter(value, round = true) {
  if (!value) return '0,00'
  let val = (value / 1).toFixed(2).replace('.', ',')
  val = val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ")
  if (round) {
    return val.replace(',00', '')
  }
  return val
}

export function shortFio(value) {
  let array = value.split(' ');
  let fio = ''
  if (array[0]) {
    fio = array[0] + ' ';
  }
  if (array[1]) {
    fio += array[1][0] + '. ';
  }
  if (array[2]) {
    fio += array[2][0] + '. ';
  }
  return fio;
}

export function priceStringFilter(value) {
  if (!value) return '0,00'
  if (value >= 100000 && value < 1000000) {
    let val = (value / 1000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' тыс+'
  }
  if (value >= 1000000000) {
    let val = (value / 1000000000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' млрд+'
  }
  if (value >= 1000000) {
    let val = (value / 1000000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' млн+'
  }
  let val = (value / 1).toFixed(0).replace('.', ',')
  return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ")
}

export function humanPriceStringFilter(value) {
  if (!value) return '0,00'
  if (value >= 100000 && value < 1000000) {
    let val = (value / 1000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' тыс.'
  }
  if (value >= 1000000000) {
    let val = (value / 1000000000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' млрд'
  }
  if (value >= 1000000) {
    let val = (value / 1000000).toFixed(0)
    return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ") + ' млн'
  }
  let val = (value / 1).toFixed(0).replace('.', ',')
  return val.toString().replace(/\B(?=(\d{3})+(?!\d))/g, " ")
}

export function boolFilter(value) {
  return value ? 'Да' : 'Нет'
}

export function daysFilter(value) {
  const preLastDigit = value % 100 / 10;
  if (preLastDigit === 1) {
    return value + " дней";
  }
  switch (value % 10) {
    case 1:
      return value + " день";
    case 2:
    case 3:
    case 4:
      return value + " дня";
    default:
      return value + " дней";
  }
}

export function phoneFilter(phone) {
  if (!phone) return '';
  return phone.replace(/(\d)(\d\d\d)(\d\d\d)(\d\d)(\d\d)/, "$1 ($2) $3-$4-$5");
}

export function dateFormat(date) {
  if (!date) return '-';
  return moment(date).format('DD.MM.YYYY');
}

export function dateTimeFilter(date) {
  if (!date) return '-';
  return moment(date).format('DD.MM.YYYY HH:mm:ss');
}

export function dateTimeFilterAwesome(date) {
  if (!date) return '-';
  if (moment(new Date()).format('DD.MM.YYYY') === moment(date).format('DD.MM.YYYY')) {
    return 'сегодня в ' + moment(date).format('HH:mm')
  }
  if (moment(new Date()).add(-1, 'd').format('DD.MM.YYYY') === moment(date).format('DD.MM.YYYY')) {
    return 'вчера в ' + moment(date).format('HH:mm')
  }
  return moment(date).format('DD.MM.YYYY в HH:mm');
}

export function timeDeviation(seconds) {
  if (!seconds || seconds === 0) return '';

  const days = Math.floor(seconds / (24 * 60 * 60));
  const hours = Math.floor((seconds - (days * 24 * 60 * 60)) / (60 * 60));
  const minutes = Math.floor((seconds - (days * 24 * 60 * 60) - (hours * 60 * 60)) / (60));
  seconds = seconds - (days * 24 * 60 * 60) - (hours * 60 * 60) - (minutes * 60);

  const partials = [
    days ? `${days}д` : null,
    hours ? `${hours}ч` : null,
    minutes ? `${minutes}м` : null,
    seconds ? `${seconds}с` : null,
  ].filter(item => !!item);

  if (partials.length === 0) return '';

  return partials.join(' ');
}

export function stopwatch(seconds) {
  if (!seconds || seconds === 0) return '00:00';

  const days = Math.floor(seconds / (24 * 60 * 60));
  const hours = Math.floor((seconds - (days * 24 * 60 * 60)) / (60 * 60));
  const minutes = Math.floor((seconds - (days * 24 * 60 * 60) - (hours * 60 * 60)) / (60));
  seconds = seconds - (days * 24 * 60 * 60) - (hours * 60 * 60) - (minutes * 60);

  const partials = [
    days ? `${days}д ` : null,
    hours ? (`0${hours}`.slice(-2) + ':') : null,
    `0${minutes}`.slice(-2) + ':',
    `0${seconds}`.slice(-2)
  ].filter(item => !!item);

  return partials.join('');
}

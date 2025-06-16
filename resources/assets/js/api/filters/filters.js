import moment from "moment/moment";

export function moreTextFilter(value, length = 200) {
  if (!value) return ''
  if (value.length > length) return value.substring(0, length) + '...';
  return value
}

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

  const isNegative = seconds < 0;
  seconds = seconds < 0 ? seconds * -1 : seconds;

  const days = Math.floor(seconds / (24 * 60 * 60));
  const hours = Math.floor((seconds - (days * 24 * 60 * 60)) / (60 * 60));
  const minutes = Math.floor((seconds - (days * 24 * 60 * 60) - (hours * 60 * 60)) / (60));
  seconds = seconds - (days * 24 * 60 * 60) - (hours * 60 * 60) - (minutes * 60);

  const partials = [
    days ? `${days}д ` : null,
    `0${hours}`.slice(-2) + ':',
    `0${minutes}`.slice(-2) + ':',
    `0${seconds}`.slice(-2)
  ].filter(item => !!item);

  return (isNegative ? '-' : '') + partials.join('');
}

export function stopwatchInMinutes(minutes) {
  if (!minutes || minutes === 0) return '00:00';

  const isNegative = minutes < 0;
  minutes = minutes < 0 ? minutes * -1 : minutes;
  minutes = Math.round(minutes);

  const hours = Math.floor(minutes / 60);
  minutes = minutes - (hours * 60);

  const partials = [
    `${hours}` + ':',
    `0${minutes}`.slice(-2),
  ].filter(item => !!item);

  return (isNegative ? '-' : '') + partials.join('');
}

export function whatsapp(phone) {
  if (!phone) return null;
  phone = phone.replace(/[\(\)\s\+']+/g,'')
  return `https://wa.me/${phone}`
}

export function mailto(email) {
  if (!email) return null;
  return `mailto:${email}`
}

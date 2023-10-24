const eventsStack = {};

const getFrame = () => {
  return window.document.getElementById('bidFrame');
}

const fired = (event) => {
  // Пропускаем события с текущего домена
  if (event.origin === window.location.origin) {
    return;
  }
  const eventName = event.data.name;
  if (!eventName) {
    throw new Error('Не передано имя события');
  }

  if (!eventsStack[eventName]) {
    return;
  }

  eventsStack[eventName](event.data);
}

const on = (eventName, callback) => {
  if (eventsStack[eventName]) {
    return;
  }
  eventsStack[eventName] = callback;
}

const emit = (eventName, data) => {
  getFrame().contentWindow.postMessage({name: eventName, data}, '*')
}

window.addEventListener('message', fired);

export default {
  fired: fired,
  on: on,
  emit: emit,
}

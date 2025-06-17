self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  if (event.action === 'openDeal') {
    const dealId = event.notification.data?.dealId ?? null;
    console.log('Открываем ' + `/app/crm-deals/show/${dealId}`);
    // if (dealId) event.waitUntil(clients.openWindow(`/app/crm-deals/show/${dealId}`));
  } else if (event.action === 'close') {
    console.log('Уведомление закрыто');
  } else {
    console.log('КУДА ТЫЧЕШЬ');
    // const dealId = event.notification.data?.dealId ?? null;
    // if (dealId) event.waitUntil(clients.openWindow(`/app/crm-deals/show/${dealId}`));
  }
});

self.addEventListener('notificationclick', (event) => {
  event.notification.close();
  if (event.action === 'open') {
    const dealId = event.notification.data?.dealId ?? null;
    if (!dealId) return
    console.log('Открываем ' + `/app/crm-deals/show/${dealId}`);
    event.waitUntil(clients.openWindow(`/app/crm-deals/show/${dealId}`));
  } else if (event.action === 'close') {
    console.log('Уведомление закрыто');
  } else {
    const dealId = event.notification.data?.dealId ?? null;
    if (!dealId) return
    console.log('Открываем ' + `/app/crm-deals/show/${dealId}`);
    event.waitUntil(clients.openWindow(`/app/crm-deals/show/${dealId}`));
  }
});

import ApiBidService from "@/js/api/BidService";
import _ from 'lodash';

export default class BidAgentInfoService {

  cachedBidAgentInfo = {};

  getAgentFioTooltip(bid) {
    return {
      content: this.getBidAgentInfo(bid),
      html:true,
      loadingContent: 'Загрузка...',
    }
  }

  getBidAgentInfo(bid) {
    return () => {
      if (this.getCachedBidAgentInfo(bid)) {
        return Promise.resolve(this.getCachedBidAgentInfo(bid));
      }

      return new Promise(resolve => {
        this.fetchBidAgentInfo(bid)
          .then(data => {
            if (_.isEmpty(data)) {
              return resolve('Нет данных');
            }
            this.cachedBidAgentInfo[bid.id] = this.prepareAgentInfoTooltip(data);
            resolve(this.cachedBidAgentInfo[bid.id]);
          })
          .catch(e => {
            console.error(e);
            resolve('Не удалось получить данные');
          })
      });
    }
  }

  getCachedBidAgentInfo(bid) {
    if (!_.isEmpty(this.cachedBidAgentInfo[bid.id])) {
      return this.cachedBidAgentInfo[bid.id];
    }
    return null;
  }

  fetchBidAgentInfo(bid) {
    return ApiBidService.getBidAgentInfo(bid.id);
  }

  prepareAgentInfoTooltip(data) {
    if (data.curator === undefined || data.agent === undefined) {
      return 'Нет данных';
    }
    let tooltipText = 'Куратор:<br>' + (data.curator?.fio || 'Нет данных') + '<hr>' +
      'Сотрудник:<br>' + data.agent.fio + '<br>' + 'Часовой пояс: ' + (data.agent.timezone ? data.agent.timezone : 'не установлен') + '<br>' + data.agent.email + '<br>' + (data.agent.comment ? 'Комментарий: ' + data.agent.comment : '');

    if (!_.isEmpty(data.client)) {
      tooltipText += '<hr>Клиент:<br>' + data.client.fio + '<br>' + data.client.email + '<br>' + data.client.phone
    }

    return tooltipText;
  }

}

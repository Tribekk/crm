import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";
import {BankSlugsEnum} from "@/js/api/Enums/BankSlugEnum";
import SigningPageRules from "@app/service/Page/Specific/SigningPageRules";

class PageService {

  static pageStatuses = {
    'client-bid-new-offer': [
      BidStatusEnum.STATUS_PROPOSAL_SENT,
      BidStatusEnum.STATUS_PROPOSAL_ACCEPTED,
      BidStatusEnum.STATUS_RELEASED,
      BidStatusEnum.STATUS_CLOSED,
      BidStatusEnum.STATUS_MATCHING,
      BidStatusEnum.STATUS_WAITING_SIGNING,
    ],
    'client-bid-new-changes': [
      BidStatusEnum.STATUS_RELEASED,
    ],
    'client-bid-related-bids': null, // null обозначает, что страница доступна во всех статусах
    'bid-control-panel': null,
  }

  static pageSequence = [
    'client-bid-new',
    'client-bid-new-balances',
    'client-bid-new-documents',
    // 'client-bid-new-signing',
    // 'client-bid-new-offer',
    // 'client-bid-new-discussions',
  ];

  static adminPageSequence = [
    'manager-bid',
    'manager-bid-balances',
    'manager-bid-documents',
    // 'client-bid-new-signing',
    // 'client-bid-new-offer',
    // 'client-bid-new-discussions',
  ];

  /**
   * Страницы анкеты, которые нужно валидировать
   * Требуется располоагать последовательно в том же порядке, в котором по ним будет идти клиент
   * Тк. на базе этого массива проверяется заполнены ли предыдущие страницы
   *
   * @type {string[]}
   */
  static pagesToValidate = [
    'client-bid-new',
    'client-bid-new-balances',
    'client-bid-new-documents',
    'client-bid-new-signing'
  ]

  /**
   * глобальный vuex storage
   */
  store;

  signingPageRules;

  constructor(store) {
    this.store = store;

    this.signingPageRules = new SigningPageRules(this.store);
  }

  /**
   * Список страниц в зависимости от роли
   * @returns {string[]}
   */
  getPageSequence() {
    return this.store.getters['user/hasRole'](['super-admin'])
      ? PageService.adminPageSequence
      : PageService.pageSequence;
  }

  /**
   * @returns {object}
   */
  getBid() {
    return this.store.getters['bid/bid'];
  }

  /**
   * @returns {object}
   */
  getBalances() {
    return this.store.getters['bid/balancesFieldList']?.fields?.balances || {};
  }

  /**
   * @returns {object}
   */
  getSettings() {
    return this.store.getters['bid/integrationSettings'];
  }

  isMultiBankMasterBid() {
    return this.store.getters['bid/isMultiBankMasterBid'];
  }

  isMultiBanChildBid() {
    return this.store.getters['bid/isMultiBankChildBid'];
  }

  /**
   * Доступна ли указанная страница для просмотра на текщем этапе жизненного цикла заявки
   *
   * @param {string} page
   * @returns {boolean}
   */
  canViewPage(page) {
    const bid = this.getBid();
    const balances = this.getBalances();
    const settings = this.getSettings();

    if (
      page === 'client-bid-card'
      || page === 'client-bid-new'
      || page === 'client-bid-new-documents'
      || page === 'client-bid-new-discussions'
    ) {
      return true;
    }
    // Перевыпуск на еще не реализован
    if (page === 'client-bid-new-changes') {
      return false;
    }
    // Если метка changes_to_the_warranty = false в настройках банка, то скрываем вкладку
    if (page === 'client-bid-new-changes' && settings && settings.changes_to_the_warranty === false) {
      return false
    }
    // Есть ли балансы в списке полей, пришедших с банка
    if (page === 'client-bid-new-balances') {
      return Object.values(balances).some(item => item.isIncluded())
    }
    if (page === 'client-bid-new-signing') {
      return this.signingPageRules.canViewPage();
    }
    if (PageService.pageStatuses[page] === null) {
      return true;
    }
    if (PageService.pageStatuses[page] === undefined) {
      return false;
    }

    const status = BidStatusEnum.from(bid.status);
    return status.in(...PageService.pageStatuses[page]);
  }

  /**
   * Нужно ли отображать ссылку на страницу в меню заявки
   *
   * @param {string} pageName
   * @returns {boolean}
   */
  shouldDisplayPageLink(pageName) {
    if (pageName === 'client-bid-new-signing') {
      return this.signingPageRules.shouldDisplayPageLink();
    }
    return this.canViewPage(pageName)
  }

  /**
   * Возможно ли прыгнуть с одной страницы(sourcePageName) на другую(targetPageName)
   *
   * @param {string} sourcePageName
   * @param {string} targetPageName
   * @returns {*|boolean}
   */
  canJumpToPage(sourcePageName, targetPageName) {
    if (targetPageName === 'client-bid-new-signing') {
      return this.signingPageRules.canJumpToPageFrom(sourcePageName);
    }
    return this.canViewPage(targetPageName);
  }

  /**
   * @param {string} page
   * @param {object} router
   * @returns {Promise<void>}
   */
  async gotoPageIfAllowed(page, router) {
    if (this.canViewPage(page)) {
      await router.push({name: page})
    }
  }

  async gotoLastAllowedPage(router) {
    const list = this.getPageSequence().reverse();
    for(const page of list) {
      if (this.canViewPage(page)) {
        await router.push({name: page})
        return;
      }
    }
  }

  getNextPage(currentPage) {
    const currentPageIndex = this.getPageSequence().indexOf(currentPage);
    if (currentPageIndex === -1) {
      return null;
    }

    const nextPage = this.getPageSequence()[currentPageIndex + 1];
    if (!nextPage) {
      return null;
    }

    if (!this.canJumpToPage(currentPage, nextPage)) {
      // Идем вперед, пока не упремся в доступную страницу, либо пока не закончится весь список страниц
      return this.getNextPage(nextPage);
    }

    return nextPage;
  }

  /**
   * @param {object} to
   * @param {object} from
   * @returns {boolean}
   */
  shouldPersistAsync(to, from) {
    return ['client-bid-new', 'client-bid-new-balances'].includes(from.name);
  }

  /**
   * @param {object} to
   * @param {object} from
   * @returns {boolean}
   */
  shouldPersistSync(to, from) {
    const processingStatus = BidProcessingStatusEnum.from(this.getBid().processing_status);
    const allowedStatuses = [BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.REFILLING];
    if (!processingStatus.in(...allowedStatuses)) {
      return false;
    }

    return to.name === 'client-bid-new-signing' && from.name === 'client-bid-new-documents';
  }

  /**
   * Есть ли на предыдущих страницах ошибки валидации
   *
   * @param pageName
   * @returns {boolean}
   */
  isPageAvailableByValidation(pageName) {
    if (PageService.pageStatuses[pageName] === null || !this.isEditable()) {
      return true;
    }

    const hasValidationErrorsForPage = this.store.getters['bid/hasValidationErrorsForPage'];

    for (const page of PageService.pagesToValidate) {
      // Ссылка на текущую страницу должна быть активна
      if (pageName === page) {
        return true;
      }
      if (hasValidationErrorsForPage(page)) {
        return false;
      }
    }
    return true;
  }

  /**
   * Найти страницу, не прошедшую валидацию, до указаной страницы
   *
   * @param pageName
   * @returns {string|null}
   */
  getPreviousInvalidPage(pageName) {
    const hasValidationErrorsForPage = this.store.getters['bid/hasValidationErrorsForPage'];

    for (const page of PageService.pagesToValidate) {
      // Ссылка на текущую страницу должна быть активна
      if (pageName === page) {
        return null;
      }
      if (hasValidationErrorsForPage(page)) {
        return page;
      }
    }
    return null;
  }

  isEditable() {
    return this.store.getters['bid/isEditable'];
  }

}

export default PageService;

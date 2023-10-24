import getters from './getters'
import mutations from './mutations'
import actions from './actions'

const STORE_NAME = 'bid';

const store = {
  namespaced: true,
  state: {
    bid: {},
    originalBid: {},
    sectionsStates: {},
    integrationSettings: {},
    bankConfig: {},

    /**
     * Поля которые требуются для хранения промежуточно состояния только на фронте
     */
    misc: {
      bid: {
        principal: {
          has_site: undefined,
        }
      }
    },
    /**
     * Пакеты документов
     */
    packages: {
      questionnaire: [],
      // Список оставшихся документов анкеты, который предлагается для дозагрузки на этапе Согласования
      questionnaireRemainingList: [],
      additionalQuestionnaire: [],
      dynamicAdditionalQuestionnaire: [],
      offer: [],
      issue: [],
    },

    /**
     /**
     * Дефолтное значение null используется для определения статуса загрузки данных для списка
     * Если null, то данные еще не загружены
     * 
     * @param {FieldList} fieldList
     */
    fieldList: null,
    /**
     * Дефолтное значение null используется для определения статуса загрузки данных для списка
     * Если null, то данные еще не загружены
     */
    balancesFieldList: null,
    renderedQuestionnaireFields: {},
    revalidateTimeout: null,
    quarters: {},
    /** Включено ли редактирование заявки (в getters для черновика всегда возвращается true)*/
    isEditable: false,
    /** Скрывать заполненные поля анкеты */
    filledFieldsHidden: false,
    commission: {},
    wallet: {},
    /** Данные по доставке оригиналов документов */
    delivery: {},
    /** Список способов доставки оригиналов */
    deliveryTypes: [],
    /** Сообщения чата */
    discussion: [],
    discussionSignInfo: {
      /** Находится ли чат в процессе подписания документов */
      isSigning: false,
      /** id сообщения, файлы в котором будут подписаны */
      messageId: null,
      /** Список подписываемых документов(используется только для отображения на странице) */
      documents: [],
    },
    /** Ошибки валидации анкеты */
    validationErrors: {},
    /** Ошибки валидации анкеты с бэка */
    backendValidationErrors: {},
    /** Результат вызова setInterval. Для опроса бэка о статусах смежных заявок **/
    attachedBidsPollingInterval: null,
    /** Прогресс заполнения заявки по банкам */
    fillingProgress: {},
    loadBidTimeout: null,
    loadContractRegionCodeTimeout: null,
  },
  getters,
  actions,
  mutations,
}

const register = (rootStore) => {
  if (rootStore.state[STORE_NAME]) {
    rootStore.unregisterModule(STORE_NAME);
  }
  rootStore.registerModule(STORE_NAME, store);
};

export {
  register
}

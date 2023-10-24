import AbstractService from "@app/service/Bid/AbstractService";
import ValueConditions from "@app/service/Bid/Balances/ValueConditions";
import ComponentListener from "@app/service/Bid/Balances/ComponentListener";

class ConditionService extends AbstractService {


  /**
   * Описывается логика установки значений, меняющихся не напрямую, а  в зависимости от других значений
   *
   * @param {ValueConditions} valueConditions
   */
  valueConditions;

  /**
   * Для хранения слушателей событий компонентов, если нужно отреагировать на какое то событие
   *
   * @param {ComponentListener} componentListener
   */
  componentListener;

  /**
   * @param {object} store
   */
  constructor(store) {
    super(store);

    this.valueConditions = new ValueConditions(store);
    this.componentListener = new ComponentListener(store);
  }
}

export default ConditionService;

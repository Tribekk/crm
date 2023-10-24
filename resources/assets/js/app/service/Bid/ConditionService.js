import AbstractService from "@app/service/Bid/AbstractService";
import DisableConditions from "@app/service/Bid/DisableConditions";
import DisplayConditions from "@app/service/Bid/DisplayConditions";
import ValueConditions from "@app/service/Bid/ValueConditions";
import ComponentListener from "@app/service/Bid/ComponentListener";
import Watcher from "@app/service/Bid/Watcher";
import RulesService from "@app/service/Bid/RulesService";

class ConditionService extends AbstractService {

  /**
   * Условия перевода поля в статус disabled
   *
   * @param {DisableConditions} disableConditions
   */
  disableConditions;

  /**
   * Условия отображения полей (на случай, если поле есть в общем списке, но отображаться оно должно при определенных условиях)
   *
   * @param {DisplayConditions} disableConditions
   */
  displayConditions;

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
   * Для хранения watchers, если нужно отреагировать на какое либо изменение данных
   *
   * @param {Watcher} watcher
   */
  watcher;

  /**
   * Для динамических правил валидации
   *
   * @param {RulesService} rules
   */
  rules;

  /**
   * @param {object} store
   */
  constructor(store) {
    super(store);

    this.disableConditions = new DisableConditions(store);
    this.displayConditions = new DisplayConditions(store);
    this.valueConditions = new ValueConditions(store);
    this.componentListener = new ComponentListener(store);
    this.watcher = new Watcher(store);
    this.rules = new RulesService(store);

  }
}

export default ConditionService;

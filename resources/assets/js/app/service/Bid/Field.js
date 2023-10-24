class Field {

  /**
   * Наименование поля на русском
   *
   * @param {string|Function|null} title
   */
  title;

  /**
   * Path до источника данных поля. Ищет данные в vuex store в модуле bid
   *
   * e.g. bid.principal.inn
   *
   * @param {string} model
   */
  model;

  /**
   * Имя компонента для рендера
   *
   * @param {string} component
   */
  component;

  /**
   * @param {String|Object|Function} rules
   */
  rules;

  /**
   * @param {string} section
   */
  section;

  /**
   * @param {Function|Boolean} disabled
   */
  disabled;

  /**
   * Спрятано ли поле
   *
   * @param {Function|Boolean} hidden
   */
  hidden;

  /**
   * Спрятано ли поле, в случае его заполнения
   */
  hiddenIfFilled = false;

  /**
   * Включено ли поле в анкету на основе списка полей из банка
   *
   * @param {Boolean} included
   */
  included;

  /**
   * Если значение не null, либо если функция возвращает не null, то это значение будет использовано в анкете
   * Без возможности изменения
   *
   * Используется для полей, значения которых меняются автоматически в зависимости от других, либо чтобы захардкодить значение
   *
   * @param {Function|*} value
   */
  value;

  /**
   * Метод в котором инициализируются слушатели событий компонента
   *
   * @param {Function} listener
   */
  listener;

  /**
   * Метод в котором инициализируется наблюдатель (watcher) за изменением данных поля
   *
   * @param {Function} watcher
   */
  watcher;

  /**
   * Устанавливается при инициализации, в случае если this.model === undefined 
   *
   * @param {Function|*} value
   */
  initialValue;

  /**
   * Значение по-умолчанию. Выставляется в случае, если this.model === null
   * 
   * @param {Function|*} value
   */
  defaultValue;

  /**
   * @param {Array|String|Object} classes
   */
  classes;

  /**
   * @param {*}
   */
  description;

  /**
   * @param {Function|String}
   */
  name;

  /**
   * @param {Function|String}
   */
  placeholder;

  /**
   * Поле для передачи различной служебной информации, которая не входит в остальные параметры
   *
   * @param {Function|Object}
   */
  misc;

  /**
   * Отображать поле, независимо от того, пришло оно от банка или нет
   * !!! Если выставлено true, то для корректной работы в мультибанк заявке, требуется задать bankSlugs
   * 
   *
   * @param {Function|Object}
   */
  forceInclude;

  /**
   * Атрибуты для html
   *
   * @param {Function|object}
   */
  attributes;

  /**
   * Если нужно проскроллить до элемента
   *
   * @type {boolean}
   */
  shouldBeScrolledIntoView = false;

  /**
   * @type {Function|Object|string}
   */
  tooltip;

  /**
   * @type {Function|Array}
   */
  bankSlugs

  /**
   * Модель, к которой привязано текущее поле
   * Например:  Чекбокс 'Совпадает с юридическим адресом' связан с полем 'Фактический адрес – адрес местонахождения'
   * 
   * @type {string|null}
   */
  boundModel;

  /**
   * Имя инпута для списков будет формироваться на основе id из БД
   * Если указан false, то имя будет сформировано на основе индекса модели в списке
   * 
   * @type {boolean}
   */
  isInputNameById = true;

  /**
   * Выставляет флаг 'immediate' для watcher
   * 
   * @type {boolean}
   */
  isImmediateWatcher = false;

  constructor(
    {
      hidden,
      model,
      component,
      rules,
      section,
      disabled,
      classes,
      title,
      value,
      listener,
      initialValue,
      description,
      name,
      placeholder,
      misc,
      forceInclude,
      watcher,
      attributes,
      tooltip,
      bankSlugs,
      defaultValue,
      boundModel,
      isInputNameById,
      isImmediateWatcher = false,
    }
  ) {
    this.model = model;
    this.component = component;
    this.rules = rules;
    this.section = section;
    this.disabled = disabled;
    this.classes = classes;
    this.hidden = hidden;
    this.title = title;
    this.value = value;
    this.listener = listener;
    this.watcher = watcher;
    this.initialValue = initialValue;
    this.description = description;
    this.name = name;
    this.placeholder = placeholder;
    this.misc = misc;
    this.forceInclude = forceInclude;
    this.attributes = attributes;
    this.tooltip = tooltip;
    this.bankSlugs = bankSlugs || [];
    this.defaultValue = defaultValue === undefined ? null : defaultValue;
    this.boundModel = boundModel || null;
    this.isInputNameById = isInputNameById === undefined;
    this.isImmediateWatcher = isImmediateWatcher;
  }

  /**
   * @returns {boolean}
   */
  isDisabled(index = null) {
    if (typeof this.disabled === 'function') {
      return this.disabled(index);
    }
    return this.disabled || false;
  }

  /**
   * @returns {boolean}
   */
  isHidden(index = null) {
    if (typeof this.hidden === 'function') {
      return this.hidden(index);
    }
    return this.hidden || false;
  }

  /**
   * @returns {boolean}
   */
  isIncluded() {
    if (this.included === undefined) {
      return false;
    }
    return this.included;
  }

  /**
   * @returns {Object}
   */
  getRules(args) {
    if (typeof this.rules === 'function') {
      return this.rules(args);
    }
    return this.rules || {};
  }

  /**
   * @returns {String}
   */
  getTitle() {
    if (typeof this.title === 'function') {
      return this.title();
    }
    return this.title || null;
  }

  /**
   * @see ValueConditions
   *
   * @returns {null|*}
   */
  getConditionalValue(index) {
    if (typeof this.value === 'function') {
      return this.value(index);
    }
    return this.value || null;
  }

  /**
   * @returns {Function|null}
   */
  getListener() {
    return this.listener || null;
  }

  /**
   * @returns {Function|null}
   */
  getWatcher() {
    return this.watcher || null;
  }

  /**
   * Получить initial значение
   *
   * @returns {null|*}
   */
  getInitialValue() {
    if (typeof this.initialValue === 'function') {
      return this.initialValue();
    }

    return this.initialValue ?? null;
  }
  
  /**
   * Получить значение по-умолчанию
   *
   * @returns {null|*}
   */
  getDefaultValue() {
    if (typeof this.defaultValue === 'function') {
      return this.defaultValue();
    }

    return this.defaultValue ?? null;
  }

  /**
   * @returns {null|String}
   */
  getDescription() {
    if (typeof this.description === 'function') {
      return this.description();
    }

    return this.description ?? null;
  }

  /**
   * @returns {null|String}
   */
  getName() {
    if (typeof this.name === 'function') {
      return this.name();
    }

    return this.name ?? null;
  }

  getPlaceholder() {
    if (typeof this.placeholder === 'function') {
      return this.placeholder();
    }

    return this.placeholder ?? null;
  }

  /**
   * @returns {Object}
   */
  getMisc() {
    if (typeof this.misc === 'function') {
      return this.misc();
    }

    return this.misc ?? {};
  }

  setScrollIntoView(value) {
    this.shouldBeScrolledIntoView = value;
  }

  /**
   * Отображать поле, независимо от того, пришло оно от банка или нет (для служебного использования)
   *
   * @returns {boolean}
   */
  isForceIncluded() {
    if (typeof this.forceInclude === 'function') {
      return this.forceInclude();
    }

    return this.forceInclude ?? false;
  }

  /**
   * @returns {object}
   */
  getAttributes() {
    if (typeof this.attributes === 'function') {
      return this.attributes();
    }
    return this.attributes || {};
  }

  getTooltip() {
    if (typeof this.tooltip === 'function') {
      return this.tooltip();
    }
    return this.tooltip || null;
  }
  
  getBankSlugs(index = null) {
    if (typeof this.bankSlugs === 'function') {
      return this.bankSlugs(index);
    }
    return this.bankSlugs || [];
  }

  /**
   *  Смена статуса отображения поля в случае его заполнения
   *
   * @param {boolean} hidden 
   */
  toggleHiddenIfFilled(hidden) {
    this.hiddenIfFilled = hidden;
  }

}

export default Field;

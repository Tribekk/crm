const ERROR_UNKNOWN = 100;
const ERROR_PLUGIN_NOT_INSTALLED = 101;

export class Ecp {
  /**
   * Инициализация плагина
   *
   * @returns {*}
   */
  static init() {
    // Проверяем подключен ли плагин
    return window.cryptography.getState(1000).then(state => {
      const cryptography = state;
      try {
        if (cryptography.isInstalled && !cryptography.isLocked) {
          if (cryptography.cryptoProvider) {
            if (cryptography.cryptoProvider.version) {
              const cspVersion = new window.System.SemVer(
                cryptography.cryptoProvider.version,
              );
              if (!this.isValidPluginVersion(cspVersion)) {
                console.warning('Устаревшая верия криптопровайдера', cspVersion)
              }
            }
          }
          // Успешная проверка. Возвращаем список сертификатов
          return this.getCertificates();
        }

        if (!cryptography.isInstalled) {
          return Promise.reject(ERROR_PLUGIN_NOT_INSTALLED);
        }
      } catch (e) {
        console.error(e);
      }
      return Promise.reject(ERROR_UNKNOWN);
    });
  }

  /**
   * Получение списка возможных сертификатов
   *
   * @returns {*}
   */
  static getCertificates() {
    return window.cryptography
      .getCertificates()
      .then(certificates => {
        if (certificates) {
          return Promise.resolve(certificates);
        }
        return Promise.resolve([]);
      })
  }

  /**
   * Стандартная открепленная подпись. Подписывается base64 хеш файла
   *
   * @param thumbprint
   * @param base64
   * @returns {*}
   */
  static sign(thumbprint, base64) {
    return window.cryptography
      .sign(thumbprint, base64, false)
      .then(signature => {
        if (signature) {
          return Promise.resolve(signature);
        }
        return Promise.reject();
      });
  }

  /**
   * Наложенная подпись
   *
   * @param thumbprint
   * @param base64
   * @returns {*}
   */
  static coSign(thumbprint, base64) {
    return window.cryptography
      .coSign(thumbprint, base64)
      .then(signature => {
        if (signature) {
          return Promise.resolve(signature);
        }
        return Promise.reject();
      });
  }

  /**
   * Открепленная подпись
   *
   * @param thumbprint
   * @param hash
   * @returns {*}
   */
  static signHash(thumbprint, hash) {
    return window.cryptography
      .signHash(thumbprint, hash)
      .then(signature => {
        if (signature) {
          return Promise.resolve(signature);
        }
        return Promise.reject();
      });
  }

  static isValidPluginVersion({Major, Minor}) {
    return !(Major < 3 || (Major === 3 && Minor < 6));
  }
}

export const errors = {
  ERROR_UNKNOWN,
  ERROR_PLUGIN_NOT_INSTALLED
}



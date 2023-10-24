import _ from 'lodash';

class CertificateService {

  /**
   * Проверка соответсия подписанта только по инн
   * Подходящий инн может быть во всех перечисленных полях
   * @param {SignerDTO} signerDTO
   * @param {CertificateDTO} certificateDTO
   *
   * @returns {boolean}
   */
  static certificateIsMatchingSignerLight(signerDTO, certificateDTO) {

    if (signerDTO.isIp()) {
      if (signerDTO.companyInn === certificateDTO.subject.INN || signerDTO.companyInn === certificateDTO.subject["ИНН"]) {
        return true
      }
    }
    
    if (signerDTO.isUl()) {
      if (
        signerDTO.companyInn === certificateDTO.subject["ИНН ЮЛ"] 
        || signerDTO.companyInn === certificateDTO.subject.INNLE
        || signerDTO.companyInn === certificateDTO.subject["OID.1.2.643.100.4"]
      ) {
        return true
      }
    }
    
    return false
  }
  /**
   * Полная проверка соответствия подписанта
   * @param {SignerDTO} signerDTO
   * @param {CertificateDTO} certificateDTO
   *
   * @returns {boolean}
   */
  static certificateIsMatchingSigner(signerDTO, certificateDTO) {
    
    // O - Название организации; T - Должность; SN - Фамилия; G - Имя Отчество;
    if (_.isEmpty(certificateDTO.subject)) {
      throw new CertificateValidationError('Недостаточно данных для сверки данных сертификата с данными анкеты')
    }

    if (signerDTO.isIp()) {
      if (signerDTO.signerInn === certificateDTO.subject.INN) {
        return true;
      }
    }

    if (!certificateDTO.subject.SN) {
      throw new CertificateValidationError('Недостаточно данных для сверки данных сертификата с данными анкеты. Отсутствует параметр SN')
    }

    // Общая проверка
    if (!signerDTO.companyShortName && !signerDTO.companyFullName) {
      throw new CertificateValidationError('Не удалось получить наименование оргинизации из заявки');
    }

    const subjectOrganizationName = certificateDTO.subject.O || certificateDTO.subject.CN;

    if (signerDTO.isUl()) {
      if (!subjectOrganizationName) {
        throw new CertificateValidationError('Не удалось получить наименование оргинизации из сертификата');
      }
      if (!certificateDTO.subject.T) {
        throw new CertificateValidationError('Не удалось получить должность ЕИО из сертификата');
      }
    }

    if (subjectOrganizationName) {
      if (!hasAnyMatching([certificateDTO.subject.O, certificateDTO.subject.CN], [signerDTO.companyFullName, signerDTO.companyShortName])) {
        throw new CertificateValidationError('Наименование организации клиента в заявке не соответствует наименованию организации в сертификате');
      }
    } else if (signerDTO.isIp()) {
      const fio = certificateDTO.subject.SN + certificateDTO.subject.G;
      if (fio !== signerDTO.signerFio) {
        throw new CertificateValidationError('ФИО подписанта не соотвествует ФИО, указанному в сертификате');
      }
    }

    if (signerDTO.isUl()) {
      if (certificateDTO.subject.T !== signerDTO.signerPosition) {
        throw new CertificateValidationError('Должность ЕИО не соотвествует должности, указанной в сертификате');
      }
      const fio = certificateDTO.subject.SN + certificateDTO.subject.G;
      if (certificateDTO.subject.SN !== signerDTO.signerFio && fio !== signerDTO.signerFio) {
        throw new CertificateValidationError('ФИО подписанта не соотвествует ФИО, указанному в сертификате');
      }
    }

    return true;
  }

}

class SignerDTO {
  /**
   * @param {string} companyShortName
   */
  companyShortName;

  /**
   * @param {string} companyFullName
   */
  companyFullName;

  /**
   * @param {string} companyInn
   */
  companyInn;

  /**
   * @param {string} signerInn
   */
  signerInn;

  /**
   * @param {string} signerPosition
   */
  signerPosition;

  /**
   * @param {string} signerFio
   */
  signerFio;

  constructor(data) {
    this.companyInn = data.companyInn;
    this.companyFullName = prepareCompanyName(data.companyFullName);
    this.companyShortName = prepareCompanyName(data.companyShortName);
    this.signerInn = data.signerInn;
    this.signerFio = _.toString(data.signerFio).replace(getRegexpForName(), '').toLowerCase();
    this.signerPosition = _.toString(data.signerPosition).replace(getRegexpForName(), '').toLowerCase();
  }

  isIp() {
    return String(this.companyInn).length === 12;
  }

  isUl() {
    return !this.isIp();
  }

}

class CertificateDTO {

  /**
   * @param {object} subject
   */
  subject;

  constructor(certificate) {
    this.subject = this.prepareSubject(certificate?.subject || '');
  }

  /**
   * @param {string} subject
   */
  prepareSubject(subject) {
    const result = convertCertificateToObject(subject);
    if (result.O) {
      result.O = prepareCompanyName(result.O);
    }
    if (result.CN) {
      result.CN = prepareCompanyName(result.CN);
    }
    result.SN = _.toString(result.SN).replace(getRegexpForName(), '').toLowerCase();
    result.G = _.toString(result.G).replace(getRegexpForName(), '').toLowerCase();
    result.T = _.toString(result.T).replace(getRegexpForName(), '').toLowerCase();
    result.INN = _.toString(result.INN).replace(getRegexpForName(), '');

    return result;
  }
}

/**
 * Конвертировать в объект
 *
 * @param string
 * @returns {object}
 */
const convertCertificateToObject = (string) => {
  const properties = string.split(', ');
  const obj = {};
  properties.forEach(function (property) {
    const field = property.split('=');
    obj[field[0]] = (field[1] || '').replace(/['"«»]+/g, '');
  });
  return obj;
};

const getRegexpForName = () => {
  return /['"«»\s]+/g;
};

/**
 * @param {string} companyName
 * @returns {string}
 */
const prepareCompanyName = (companyName) => {
  return _.toString(companyName)
    .replace(/^ип\s/i, '')
    .replace(/^индивидуальный предприниматель\s/i, '')
    .replace(getRegexpForName(), '')
    .toLowerCase()
}

/**
 *
 * Проверяем, есть ли хотя бы одно совпадение между значениями одного массива и второго
 *
 * @param {array} list_01
 * @param {array} list_02
 */
const hasAnyMatching = (list_01, list_02) => {
  for (const value_01 of list_01) {
    if (_.isEmpty(value_01)) {
      continue;
    }
    for (const value_02 of list_02) {
      if (_.isEmpty(value_02)) {
        continue;
      }
      if (value_01 === value_02) {
        return true;
      }
    }
  }
  return false;
}

class CertificateValidationError extends Error {
  constructor(message) {
    super(message);
  }
}

export {
  SignerDTO,
  CertificateDTO,
  CertificateService,
  CertificateValidationError,
};

import AbstractService from "@app/service/Bid/AbstractService";
import WatcherEffects from "@app/service/Bid/WatcherEffects";
import _ from 'lodash';
import CountriesEnum from "@/js/api/Enums/ContriesEnum";
import {DocumentTypeEnum} from "@/js/api/Enums/EnumList";
import {isIp} from "@app/util/helper";

class Watcher extends AbstractService {

  /** @param {WatcherEffects} watcherEffects */
  watcherEffects;

  /**
   * @param {object} bid
   */
  constructor(bid) {
    super(bid);

    this.watcherEffects = new WatcherEffects(bid);
  }

  watchDirectorInput() {

    /** @param component - vue Field component */
    return component => {

      /** watcher */
      return value => {

        // Ищем бенефициара по ИНН
        const criteria = beneficiary => beneficiary.inn === this.bid.principal.director.inn;
        const beneficiaryIndex = this.bid.principal.beneficiaries.findIndex(criteria);

        if (beneficiaryIndex === -1) {
          return;
        }

        // Можем получить имя модели из Field компонента
        const modelPath = component.name;
        // Определяем имя поля бенефициара для редактирования
        const fieldName = _.last(modelPath.split('.'));

        this.bid.principal.beneficiaries[beneficiaryIndex][fieldName] = value;
      }
    }

  }

  watchDirectorFioInput() {
    return component => {
      return value => {
        // Find similar shareholder
        const shareholderCriteria = shareholder => shareholder.inn === this.bid.principal.director.inn;
        const shareholder = this.bid.principal.shareholders.find(shareholderCriteria);
        const director = this.bid.principal.director;
        if (shareholder) {
          shareholder.full_name = `${director.last_name} ${director.first_name} ${director.middle_name}`;
        }

        this.watchDirectorInput()(component)(value);
      }
    }
  }

  watchDirectorShareInput() {
    return component => {
      return value => {
        // Find similar shareholder
        const shareholderCriteria = shareholder => shareholder.inn === this.bid.principal.director.inn;
        const shareholder = this.bid.principal.shareholders.find(shareholderCriteria);
        if (shareholder) {
          if (!shareholder.share) {
            shareholder.share = {};
          }
          shareholder.share.percentagePlain = this.bid.principal.director.share;
        }

        this.watchDirectorInput()(component)(value);
      }
    }
  }


  /**
   * Следим за изменением ИНН директора,
   * Если нашли бенефициара с таким же инн, то копируем в него данные директора
   * Если нашли акционера с таким же инн, то берем долю из акционера
   */
  watchDirectorInn() {
    return () => {
      return inn => {
        if (String(inn).length !== 10 && String(inn).length !== 12) {
          return;
        }
        // Find similar beneficiary
        const beneficiaryCriteria = beneficiary => beneficiary.inn === this.bid.principal.director.inn;
        const beneficiaryIndex = this.bid.principal.beneficiaries.findIndex(beneficiaryCriteria);
        if (beneficiaryIndex !== -1) {
          this.watcherEffects.cloneDirectorIntoBeneficiary(beneficiaryIndex);
        }

        // Find similar shareholder
        const shareholderCriteria = shareholder => shareholder.inn === this.bid.principal.director.inn;
        const shareholder = this.bid.principal.shareholders.find(shareholderCriteria);
        if (shareholder) {
          this.bid.principal.director.share = shareholder.share?.percentagePlain;
        }
      }
    }
  }

  /**
   * Следим за изменением ИНН бен. владельца,
   * Если ИНН идентичен ИННу директора, то копируем в бенефициара данные директора
   */
  watchBeneficiaryInn(index) {
    return () => {
      return inn => {
        if (!this.bid.principal.director) {
          return;
        }
        if (String(inn).length !== 10 && String(inn).length !== 12) {
          return;
        }
        if (this.bid.principal.director.inn === this.bid.principal.beneficiaries[index].inn) {
          this.watcherEffects.cloneDirectorIntoBeneficiary(index);
        }
      }
    }
  }

  watchBeneficiaryCitizenship(index) {
    return () => {
      return citizenship => {
        if (citizenship === CountriesEnum.COUNTRY_RU.getTitle()) {
          this.bid.principal.beneficiaries[index].document_type = DocumentTypeEnum.PASSPORT.getId();
          return;
        }
        this.bid.principal.beneficiaries[index].document_type = DocumentTypeEnum.MIGRATION.getId()
      }
    }
  }

  watchBeneficiaryAddressInput(index) {
    return () => {
      return address => {
        if (isIp(this.bid.principal.inn)) {
          this.bid.principal.legal_address = _.clone(address);
        }

        const realAddressField = this.store.getters?.fieldList?.fields?.beneficiaries?.real_address;
        if (!realAddressField) {
          if (isIp(this.bid.principal.inn)) {
            this.bid.principal.real_address = _.clone(address);
          }
          this.bid.principal.beneficiaries[index].real_address = _.clone(address);
          return;
        }

        if (this.bid.principal.beneficiaries[index].is_real_address_equals_address) {
          this.bid.principal.beneficiaries[index].real_address = _.clone(address);
        }

      }
    }
  }

  watchBeneficiaryRealAddressInput() {
    return () => {
      return address => {
        if (isIp(this.bid.principal.inn)) {
          this.bid.principal.real_address = _.clone(address);
        }
      }
    }
  }

  watchBeneficiaryRealAddressEqualCheckbox(index) {
    return () => {
      return (isEqual) => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.beneficiaries[index].real_address = JSON.parse(JSON.stringify(this.bid.principal.beneficiaries[index].address));
      }
    }
  }

  watchDirectorCitizenship() {
    return component => {
      return citizenship => {
        if (citizenship === CountriesEnum.COUNTRY_RU.getTitle()) {
          this.bid.principal.director.document_type = DocumentTypeEnum.PASSPORT.getId();
        } else {
          this.bid.principal.director.document_type = DocumentTypeEnum.MIGRATION.getId()
        }

        this.watchDirectorInput()(component)(citizenship);
      }
    }
  }

  watchDirectorAddress() {
    return component => {
      return address => {
        if (this.bid.principal.director.is_real_address_equals_address) {
          this.bid.principal.director.real_address = _.clone(address);
          this.watchDirectorInput()(component)(address);
        }
      }
    }
  }

  watchSignerCitizenship() {
    return () => {
      return citizenship => {
        if (citizenship === CountriesEnum.COUNTRY_RU.getTitle()) {
          this.bid.principal.signer.document_type = DocumentTypeEnum.PASSPORT.getId();
          return;
        }
        this.bid.principal.signer.document_type = DocumentTypeEnum.MIGRATION.getId()
      }
    }
  }

  watchSignerAddress() {
    return () => {
      return address => {
        if (this.bid.principal.signer.is_real_address_equals_address) {
          this.bid.principal.signer.real_address = _.clone(address);
        }
      }
    }
  }

  watchEntityIsPostAddressEqualsReal() {
    return () => {
      return isEqual => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.post_address = JSON.parse(JSON.stringify(this.bid.principal.real_address));
      }
    }
  }

  watchEntityLegalAddress() {
    return () => {
      return address => {
        if (this.bid.principal.is_real_address_equals_legal) {
          this.bid.principal.real_address = _.clone(address);
        }
      }
    }
  }

  watchEntityRealAddress() {
    return () => {
      return realAddress => {
        if (this.bid.principal.is_post_address_equals_real) {
          this.bid.principal.post_address = JSON.parse(JSON.stringify(realAddress));
        }
      }
    }
  }

  watchEntityRealAddressEqualCheckbox() {
    return () => {
      return isEqual => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.real_address = JSON.parse(JSON.stringify(this.bid.principal.legal_address));
      }
    }
  }

  watchEntityHasSite() {
    return () => {
      return hasSite => {
        if (!hasSite) {
          this.bid.principal.contact_site = null;
        }
      }
    }
  }

  watchShareholderShare(index) {
    return () => {
      return percentagePlain => {
        const shareholder = this.bid.principal?.shareholders?.[index] || null;
        const director = this.bid.principal.director;
        if (!shareholder?.inn) {
          return;
        }
        if (shareholder.inn === director?.inn) {
           director.share = percentagePlain;
        }

        // Find similar beneficiary
        const beneficiaryCriteria = beneficiary => beneficiary.inn === shareholder.inn;
        const beneficiary = this.bid.principal.beneficiaries.find(beneficiaryCriteria);
        if (beneficiary) {
          beneficiary.share = shareholder.share?.percentagePlain;
        }
      }
    }
  }

  watchShareholderInn(index) {
    return () => {
      return inn => {
        const shareholder = this.bid.principal?.shareholders?.[index] || null;
        const director = this.bid.principal.director;
        if (inn === director?.inn) {
          director.share = shareholder.share?.percentagePlain;
        }

        // Find similar beneficiary
        const beneficiaryCriteria = beneficiary => beneficiary.inn === inn;
        const beneficiary = this.bid.principal.beneficiaries.find(beneficiaryCriteria);
        if (beneficiary) {
          beneficiary.share = shareholder.share?.percentagePlain;
        }
      }
    }
  }

  watchShareholderAddressInput(index) {
    return () => {
      return () => {
        if (this.bid.principal.shareholders[index].is_real_address_equals_address) {
          this.bid.principal.shareholders[index].real_address = JSON.parse(JSON.stringify(this.bid.principal.shareholders[index].address));
        }
      }
    }
  }

  watchShareholderRealAddressEqualCheckbox(index) {
    return () => {
      return (isEqual) => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.shareholders[index].real_address = JSON.parse(JSON.stringify(this.bid.principal.shareholders[index].address));
      }
    }
  }

  watchDirectorRealAddressEqualCheckbox() {
    return () => {
      return (isEqual) => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.director.real_address = JSON.parse(JSON.stringify(this.bid.principal.director.address));
      }
    }
  }

  watchSignerRealAddressEqualCheckbox() {
    return () => {
      return (isEqual) => {
        if (!isEqual) {
          return;
        }
        this.bid.principal.signer.real_address = JSON.parse(JSON.stringify(this.bid.principal.signer.address));
      }
    }
  }

  watchContractLocation() {
    return () => {
      return (addressString) => {
        this.store.dispatch('loadContractRegionCodeByAddressStringDebounced', addressString);
      }
    }
  }

  watchCustomerRealAddressEqualCheckbox() {
    return () => {
      return isEqual => {
        if (!isEqual) {
          return;
        }
        this.bid.customer.real_address = JSON.parse(JSON.stringify(this.bid.customer.legal_address));
      }
    }
  }

}

export default Watcher;

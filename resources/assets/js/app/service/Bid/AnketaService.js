import _ from 'lodash';
import {randomId} from "@app/util/helper";

class AnketaService {

  static addBeneficiaryIfNone(bid) {
    if (bid.principal.beneficiaries.length !== 0) {
      return;
    }
    if (!_.isEmpty(bid.principal.director) && bid.principal.director.share !== 0) {
      AnketaService.syncBeneficiaryAndDirector(bid);
    }
    if (bid.principal.beneficiaries.length === 0) {
      bid.principal.beneficiaries.push({id: -randomId()});
    }
  }

  static syncBeneficiaryAndDirector(bid) {
    if (_.isEmpty(bid.principal.director)) {
      return;
    }
    const criteria = beneficiary => beneficiary.inn === bid.principal.director.inn;
    const beneficiaryIndex = bid.principal.beneficiaries.findIndex(criteria);

    const directorClone = _.cloneDeep(bid.principal.director);

    delete directorClone.id;
    delete directorClone.created_at;
    delete directorClone.updated_at;

    if (beneficiaryIndex === -1) {
      directorClone.id = -randomId();
      bid.principal.beneficiaries.push(directorClone);
    } else {
      directorClone.id = bid.principal.beneficiaries[beneficiaryIndex].id;
      bid.principal.beneficiaries.splice(beneficiaryIndex, 1, directorClone);
    }

  }

}

export default AnketaService;

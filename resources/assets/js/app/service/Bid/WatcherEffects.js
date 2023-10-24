import AbstractService from "@app/service/Bid/AbstractService";
import _ from "lodash";

class WatcherEffects extends AbstractService {

  cloneDirectorIntoBeneficiary(beneficiaryIndex) {
    const directorClone = _.cloneDeep(this.bid.principal.director)

    directorClone.id = -Date.now();
    delete directorClone.created_at;
    delete directorClone.updated_at;

    this.bid.principal.beneficiaries.splice(beneficiaryIndex, 1, directorClone);
  }

}

export default WatcherEffects;

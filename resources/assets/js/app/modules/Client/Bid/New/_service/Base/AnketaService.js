import AbstractService from "@app/modules/Client/Bid/New/_service/AbstractService";

class AnketaService extends AbstractService {
  showConfidentialAlertBlock() {
    return false;
  }
}

export default AnketaService;

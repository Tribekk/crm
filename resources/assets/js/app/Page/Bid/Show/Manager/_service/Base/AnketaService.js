import AbstractService from "@app/Page/Bid/Show/Manager/_service/AbstractService";

class AnketaService extends AbstractService {
  showConfidentialAlertBlock() {
    return false;
  }
}

export default AnketaService;

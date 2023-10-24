import BaseAnketaService from '@app/modules/Client/Bid/New/_service/Base/AnketaService';

class AnketaService extends BaseAnketaService {
  showConfidentialAlertBlock() {
    return true;
  }
}

export default AnketaService;

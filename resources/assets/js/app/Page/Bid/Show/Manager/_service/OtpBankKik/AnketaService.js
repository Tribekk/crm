import BaseAnketaService from '@app/Page/Bid/Show/Manager/_service/Base/AnketaService';

class AnketaService extends BaseAnketaService {
  showConfidentialAlertBlock() {
    return true;
  }
}

export default AnketaService;

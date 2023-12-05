import BaseService from '@app/Page/Bid/Show/Manager/_service/Base/AnketaService';
import OtpBankBgService from '@app/Page/Bid/Show/Manager/_service/OtpBankBg/AnketaService';
import OtpBankKikService from '@app/Page/Bid/Show/Manager/_service/OtpBankKik/AnketaService';

export default (store) => {

  const bid = store.getters['bid/bid'];
  const bankSlug = bid.bank_slug;

  if (bankSlug === 'otpBankBg') {
    return new OtpBankBgService(store);
  }
  if (bankSlug === 'otpBankKik') {
    return new OtpBankKikService(store);
  }

  return new BaseService(store);
}

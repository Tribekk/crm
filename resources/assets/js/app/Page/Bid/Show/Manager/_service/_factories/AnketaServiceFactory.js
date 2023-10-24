import BaseService from '@app/modules/Client/Bid/New/_service/Base/AnketaService';
import OtpBankBgService from '@app/modules/Client/Bid/New/_service/OtpBankBg/AnketaService';
import OtpBankKikService from '@app/modules/Client/Bid/New/_service/OtpBankKik/AnketaService';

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

import { BankSlugsEnum } from "@/js/api/Enums/BankSlugEnum";
import BaseSignService from '@app/modules/Client/Bid/New/Offer/_service/Base/SignService';
import AlefbankSignService from '@app/modules/Client/Bid/New/Offer/_service/Alefbank/SignService';
import ModuleBankSignService from '@app/modules/Client/Bid/New/Offer/_service/ModuleBank/SignService';

export default (store, ecp) => {
  const bid = store.getters['bid/bid'];
  const bankSlug = bid.bank_slug;

  if (bankSlug === BankSlugsEnum.BANK_ALEF.slug) {
    return new AlefbankSignService(store, ecp);
  }

  if (bankSlug === BankSlugsEnum.BANK_MODULE.slug) {
    return new ModuleBankSignService(store, ecp);
  }

  return new BaseSignService(store, ecp);
}

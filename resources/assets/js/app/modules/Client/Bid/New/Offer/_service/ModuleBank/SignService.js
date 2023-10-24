import BaseSignService from '@app/modules/Client/Bid/New/Offer/_service/Base/SignService'

class SignService extends BaseSignService
{

    signOfferDocument() {
        return this.ecp.signHash(...arguments);
    }

}

export default SignService;

import BaseSignService from '@app/Page/Bid/Show/Manager/Offer/_service/Base/SignService'

class SignService extends BaseSignService
{

    signOfferDocument() {
        return this.ecp.signHash(...arguments);
    }

}

export default SignService;

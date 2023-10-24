const { default: AbstractService } = require("@app/service/Bid/AbstractService");

class SignService extends AbstractService
{

    /** @param Ecp */
    ecp;

    /**
     * @param object store - vuex global storage
     * @param Ecp ecp - @app/modules/Base/Ecp
     */
    constructor(store, ecp) {
        super(store);

        this.ecp = ecp;
    }

    signAnketaDocument() {
        return this.ecp.signHash(...arguments);
    }

    signOfferDocument() {
        return this.ecp.sign(...arguments);
    }
}

export default SignService;

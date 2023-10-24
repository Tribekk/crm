import {mapGetters} from 'vuex';
import {BidStatusEnum} from "@/js/api/Enums/EnumList";

export default {
  computed: {
    ...mapGetters(['bid/bid']),

    /**
     * Заявка в статусе черновик
     *
     * @return{boolean}
     * @function
     */
    statusIsDraft() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_DRAFT)
    },

    /**
     * Заявка в статусе Возвращена на доработку
     *
     * @return{boolean}
     * @function
     */
    statusIsReturnedToRework() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_RETURNED_TO_REWORK)
    },

    /**
     * Заявка в статусе Отказ
     *
     * @return{boolean}
     * @function
     */
    statusIsDeclined() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_BANK_DECLINED)
    },

    /**
     * Заявка в статусе Согласование
     *
     * @return{boolean}
     * @function
     */
    statusIsProposalSent() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_PROPOSAL_SENT)
    },
    /**
     * Заявка в статусе Выдана
     *
     * @return{boolean}
     * @function
     */
    statusIsReleased() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_RELEASED)
    },
    /**
     * Заявка в статусе Истекла
     *
     * @return{boolean}
     * @function
     */
    statusIsClosed() {
      return BidStatusEnum.from(this.bid.status).equals(BidStatusEnum.STATUS_CLOSED)
    },
  }
};

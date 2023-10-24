import BasicRules from "@app/service/Page/Specific/BasicRules";
import {BidProcessingStatusEnum, BidStatusEnum} from "@/js/api/Enums/EnumList";

export default class SigningPageRules extends BasicRules {
  shouldDisplayPageLink() {
    const currentBid = this.getBid();

    if (this.isMultiBankMasterBid()) {
      return currentBid.attachedBankSlugs.some(bid => {
        if (bid.isDetachedFromMultiBank) {
          return false;
        }
        if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
          return false;
        }
        return BidProcessingStatusEnum.from(bid.processingStatus)
          .in(
            BidProcessingStatusEnum.FILLING,
            BidProcessingStatusEnum.WAITING_FOR_BANK,
            BidProcessingStatusEnum.READY_FOR_SIGN,
          )
      });
    }

    let allowed = BidStatusEnum.from(this.getBid().status)
      .in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK);

    if (this.isMultiBanChildBid()) {
      allowed = allowed && this.getBid().is_detached_from_multi_bank;
    }
    return allowed;
  }

  canViewPage() {
    const currentBid = this.getBid();

    if (this.isMultiBankMasterBid()) {
      return currentBid.attachedBankSlugs.some(bid => {
        if (bid.isDetachedFromMultiBank) {
          return false;
        }
        if (!BidStatusEnum.from(bid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
          return false;
        }
        return BidProcessingStatusEnum.from(bid.processingStatus)
          .in(
            BidProcessingStatusEnum.WAITING_FOR_BANK,
            BidProcessingStatusEnum.READY_FOR_SIGN,
          )
      });
    }

    if (!BidStatusEnum.from(currentBid.status).in(BidStatusEnum.STATUS_DRAFT, BidStatusEnum.STATUS_RETURNED_TO_REWORK)) {
      return false;
    }

    let allowed = !BidProcessingStatusEnum.from(currentBid.processing_status).in(
      BidProcessingStatusEnum.FILLING, BidProcessingStatusEnum.REFILLING
    );

    if (this.isMultiBanChildBid()) {
      allowed = allowed && currentBid.is_detached_from_multi_bank;
    }

    return allowed;
  }

  canJumpToPageFrom(sourcePageName) {
    if (sourcePageName === 'client-bid-new-documents') {
      return true;
    }

    return this.canViewPage();
  }

}

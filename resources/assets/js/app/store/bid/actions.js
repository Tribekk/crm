import ApiAnketaSchemaService from "@/js/api/Bid/AnketaSchemaService";
import FieldListTrimmer from "@app/service/Bid/FieldListTrimmer";
import FieldList from "@app/service/Bid/FieldList";
import ConditionService from "@app/service/Bid/ConditionService";
import ApiBidService from "@/js/api/Bid/BidService";
import BalanceList from "@app/service/Bid/Balances/BalanceList";
import BalancesConditionService from '@app/service/Bid/Balances/CondisionService';
import ApiDocumentsService from "@/js/api/Bid/DocumentsService";
import ApiWalletService from "@/js/api/Bid/WalletService";
import ApiDeliveryService from "@/js/api/Bid/DeliveryService";
import ApiDiscussionService from "@/js/api/Bid/DiscussionService";
import ApiSectionsService from "@/js/api/Bid/SectionsService";
import ApiSettingsService from "@/js/api/Bid/SettingsService";
import ValidationService from "@app/service/Bid/Validation/ValidationService";
import _ from 'lodash';
import ApiAddressService from "@/js/api/AddressService";

export default {
  loadBid({commit, dispatch}, id) {
    return ApiBidService.getBid(id)
      .then(response => {
        console.log(response);
          commit('fillBid', response);
        console.log('2');
          commit('fillOriginalBid', JSON.parse(JSON.stringify(response)));

          dispatch('loadSectionsStatesList', id);
        console.log('3');
          try {
            //dispatch('loadSettings', id);
          } catch (e) {
            console.error(e);
          }
        }
      );
  },
  loadQuestionnaireFields(store, bidId) {
    return ApiAnketaSchemaService.getQuestionnaireFields(bidId)
      .then(({fields}) => {

          const fieldList = new FieldList(
            new ConditionService(store), new FieldListTrimmer(fields)
          );
          fieldList.applyTrimmer();

          store.commit('setFieldList', fieldList);

        }
      )
      .finally(() => {
        if (store.state.fieldList === null) {
          store.commit('setFieldList', {});
        }
      });
  },
  loadBalancesFields(store, bidId) {
    return ApiAnketaSchemaService.getBalancesFields(bidId)
      .then(({fields}) => {
          const fieldList = new BalanceList(
            new BalancesConditionService(store), new FieldListTrimmer(fields)
          );
          fieldList.applyTrimmer();
          store.commit('setBalancesFieldList', fieldList);
          store.commit('setQuarters', fields?.bid?.principal?.quarters || {});
        }
      )
      .finally(() => {
        if (store.state.balancesFieldList === null) {
          store.commit('setBalancesFieldList', {});
        }
      })
  },
  loadQuestionnairePackage(store, bidId) {
    return ApiDocumentsService.getQuestionnairePackage(bidId)
      .then(response => {
          store.commit('fillQuestionnairePackage', response.package);
          store.commit('fillAdditionalQuestionnairePackage', response.additional ?? []);
          store.commit('fillDynamicAdditionalQuestionnairePackage', response.additionalDynamicPackage ?? []);
        }
      );
  },
  loadOfferPackage(store, bidId) {
    return ApiDocumentsService.getOfferPackage(bidId)
      .then(response => {
          store.commit('fillOfferPackage', response.package);
          store.commit('fillQuestionnaireRemainingList', response.remainingList);
        }
      );
  },
  loadIssuePackage(store, bidId) {
    return ApiDocumentsService.getIssuePackage(bidId)
      .then(response => {
          store.commit('fillIssuePackage', response.package);
        }
      );
  },
  loadCommission(store, bidId) {
    return ApiBidService.getCommission(bidId)
      .then(response => {
        store.commit('fillCommission', response.data);
      })
  },
  loadWallet(store, bidId) {
    return ApiWalletService.getWallet(bidId)
      .then(payload => {
        store.commit('fillWallet', payload);
      })
  },
  loadDeliveryTypes(store, bidId) {
    return ApiDeliveryService.getDeliveryTypes(bidId)
      .then(payload => {
        store.commit('fillDeliveryTypes', payload);
      })
  },
  loadDeliveryInfo(store, bidId) {
    return ApiDeliveryService.getDeliveryInfo(bidId)
      .then(payload => {
        store.commit('fillDeliveryInfo', payload);
      })
  },
  loadDiscussion(store, bidId) {
    return ApiDiscussionService.getDiscussion(bidId)
      .then(payload => {
        store.commit('fillDiscussion', payload);
      })
  },
  loadDiscussionSigningInfo(store, bidId) {
    return ApiDiscussionService.getSigningInfo(bidId)
      .then(payload => {
        store.commit('fillDiscussionSigningInfo', payload);
      })
  },
  loadSectionsStatesList(store, bidId) {
    return ApiSectionsService.getStatesList(bidId)
      .then(payload => {
        store.commit('fillSectionsStates', payload);
      })
  },
  loadSettings(store, bidId) {
    return ApiSettingsService.getBankSettings(bidId)
      .then(payload => {
        store.commit('fillIntegrationSettings', payload.list);
        store.commit('bankConfig', payload.config);
      })
  },
  loadPostScoringResult(store, bidId) {
    return ApiBidService.getPostScoringResult(bidId)
      .then(({result}) => {
        if (!_.isEmpty(result.validationErrors)) {
          const service = new ValidationService(this);
          service.prepareErrorsFromBidCheckResult(result.validationErrors)
            .then(errors => {
              this.commit('bid/fillBackendValidationErrors', errors);
            })
        }
        this.commit('bid/fillScoringErrors', result.scoringErrors);
      })
  },
  revalidateQuestionnaire(store, bankList = null, page = null, timeout = 700) {
    return new Promise(resolve => {
      if (store.state.revalidateTimeout) {
        clearTimeout(store.state.revalidateTimeout);
      }
      store.state.revalidateTimeout = setTimeout(async () => {
        const service = new ValidationService(this);
        const validationErrors = await service.validate(bankList, page)
        const resultErrors = service.mergeValidationErrors(validationErrors, store.state.backendValidationErrors)
        this.commit('bid/fillValidationErrors', resultErrors)

        resolve(Object.values(resultErrors).length === 0);

      }, timeout)
    })
  },

  loadAttachedBids({commit}, bidId) {
    return ApiBidService.getAttachedBids(bidId)
      .then(async ({attachedBids}) => {
        commit('setAttachedBankSlugs', attachedBids);
      })
  },

  loadBidWithRelatedDataDebounced({state, dispatch}, bidId) {
    if (state.bid.id !== bidId) {
      return;
    }

    if (state.loadBidTimeout) {
      clearTimeout(state.loadBidTimeout);
    }

    state.loadBidTimeout = setTimeout(async () => {
      dispatch('loadPostScoringResult', bidId);

      await dispatch('loadBid', bidId);
      await dispatch('loadQuestionnairePackage', bidId);
      await dispatch('loadBalancesFields', bidId);
    }, 5000)

  },

  clearAttachedBidsPollingInterval({state}) {
    if (!state.attachedBidsPollingInterval) {
      return;
    }
    clearInterval(state.attachedBidsPollingInterval);
    state.attachedBidsPollingInterval = null;
  },

  loadContractRegionCodeByAddressString({commit}, addressString) {
    return ApiAddressService.getCleanAddress(addressString)
      .then(address => {
        let regionCode = null;
        if (address.region.kladr) {
          regionCode = parseInt(_.trimEnd(_.trimStart(address.region.kladr, '0'), '0'))
        }
        commit('fillContractRegionCode', regionCode);
      })
  },

  loadContractRegionCodeByAddressStringDebounced({state, dispatch}, addressString) {
    if (state.loadContractRegionCodeTimeout) {
      clearTimeout(state.loadContractRegionCodeTimeout);
    }
    state.loadContractRegionCodeTimeout = setTimeout(() => {
      dispatch('loadContractRegionCodeByAddressString', addressString)
    }, 700);
  },

}

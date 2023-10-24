import {ContractTypesEnum} from "@/js/api/Enums/ContractTypesEnum";

class ContractTypeService {
  /**
   * @param {int} contractType
   */
  static isCreditType(contractType) {
    const creditTypes = [
      ContractTypesEnum.CREDIT_BANK.id,
      ContractTypesEnum.CREDIT_FOR_FUNDS_REFILL.id,
      ContractTypesEnum.CORPORATE_CREDIT.id,
      ContractTypesEnum.LEASING.id,
      ContractTypesEnum.CRAUD_CREDIT.id,
    ];
    return creditTypes.includes(contractType);
  }
}

export default ContractTypeService;

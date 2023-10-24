import { BgTypesEnum } from "@/js/api/Enums/BgTypesEnum";

export default {
  computed: {
    isTender() {
      return this.bid.bgType === BgTypesEnum.TENDER.id;
    }
  },
}

import ApiBidService from "@/js/api/Bid/BidService";
import _ from 'lodash';

export default {
  data() {
    return {
      debounceSave: null
    }
  },
  created() {
    this.debounceSave = _.debounce(this.saveWithDebounce, 1000, {trailing: true})
  },
  methods: {
    /**
     * @param {boolean} dispatch -  Отправить задачу отправки заявки на Робот в отложенные. Будет выполнено через job.
     *                              Если false, то отправка будет выполнена синхронно
     * @returns {Promise<void>}
     */
    async save(dispatch = true) {
      return ApiBidService.saveBid(this.$store.getters['bid/bid'], dispatch);
    },
    saveWithDebounce() {
      return this.save().catch(e => {
        console.error(e);
        this.$toast.error('Произошла ошибка сохранения заявки');
      });
    },
  }
}

<template>
  <modal ref="ecpInfo">
    <template v-slot:title>
      Информация по сертификату
    </template>
    <template v-slot:body>
      <div class="row">
        <div class="col-12">
          <div v-if="!document" class="alert alert-warning">
            Проверка подлинности не проводилась
          </div>
          <div v-else-if="document.valid === false" class="alert alert-warning">
            Подлинность документа не подтверждена
          </div>
          <div v-else-if="document.valid === true" class="alert alert-success">
            Подлинность документа подтверждена
          </div>
          <div v-else class="alert alert-warning">
            Проверка подлинности не проводилась
          </div>
        </div>
      </div>
      <div v-if="document && document.date" class="row">
        <div class="col-12 form-group">
          <label>Проверка проводилась:</label>
          <p v-html="document.date" class="info-section alert"></p>
        </div>
      </div>
      <div v-if="certificate" class="row">
        <div class="col-12 form-group">
          <label>Владелец:</label>
          <p v-html="certificate.subject" class="info-section alert"></p>
        </div>
        <div class="col-12 form-group">
          <label>Издатель:</label>
          <p v-html="certificate.issuer" class="info-section alert"></p>
        </div>
        <div class="col-6 form-group">
          <label>Срок действия сертификата с:</label>
          <p v-html="certificate.from" class="info-section alert"></p>
        </div>
        <div class="col-6 form-group">
          <label>по:</label>
          <p v-html="certificate.expiration" class="info-section alert"></p>
        </div>
      </div>
    </template>
    <template v-slot:footer>
      <button
        v-if="canVerify"
        @click="verify"
        type="button"
        class="btn  btn_primary _sm"
      >
        Проверить повторно
      </button>
      <a :href="url" class="btn  btn-primary _sm" target="_blank">
        Скачать подпись
      </a>
      <button
        @click="close"
        type="button"
        class="btn  btn-default _sm"
        data-dismiss="modal"
      >
        Закрыть
      </button>
    </template>
  </modal>
</template>

<script>

import Modal from '@app/components/_ui/Modals/Modal/Modal.vue';
import axios from 'axios';
import Cookies from "js-cookie";

export default {
  name: "CertificateInfoModal",
  components: {Modal},

  computed: {

    canVerify() {
      return !!this.validationUrl;
    },

  },

  data() {
    return {
      certificate: {},
      document: {},
      url: null,
      validationUrl: null,
    }
  },

  methods: {

    show(certificate, document, url, validationUrl = null) {
      this.certificate = certificate;
      this.document = document;
      this.url = url;
      this.validationUrl = validationUrl;
      this.$refs.ecpInfo.show();
    },

    close() {
      this.$refs.ecpInfo.hide();
    },

    verify() {
      // Пока запрос через axios, а не через дефолтный $server, дабы была поддержка обоих версий api
      // TODO: позже нужно сделать чтобы можно было задачать версию api для $this->server
      axios.interceptors.request.use(config => {
        config.headers.common['Authorization'] = `Bearer ${Cookies.get('token')}`;
        return config;
      });

      this.$loader.show();
      return axios.post(this.validationUrl)
        .then(response => {
          this.document = response.data.data;
        })
        .catch(e => {
          this.$toast.error('Произошла ошибка');
          console.error(e);
        })
        .finally(() => this.$loader.hide());

    },

  }
}
</script>
<style scoped lang="scss">
@import "style";
</style>

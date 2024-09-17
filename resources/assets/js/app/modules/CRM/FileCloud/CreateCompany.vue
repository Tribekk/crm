<template>
  <div>
    <button
      v-if="canCreateCompany"
      class="ml-4 btn btn-sm cursor-pointer btn-primary"
      @click="show"
    >
      <i class="pi pi-plus text-xs mr-2"/>
      Добавить папку компании
    </button>
    <modal id="file-cloud-create-company" ref="fileCloudCreateCompany" :scrollable="false">
      <template v-slot:title>
        Добавить папку компании
      </template>
      <template v-slot:body>
        <div class="row form-group">
          <div class="col-12">
            <yo-input-drop-down-v2
              v-model="company"
              :is-filterable="false"
              :is-expandable-on-empty-result="false"
              :remote-search="searchCompanies"
              :has-arrow="false"
              value-key="id"
              label-key="entity.fullName"
              placeholder="Введите наименование"
            />
          </div>
        </div>
      </template>
      <template v-slot:footer>
        <button @click="create" :disabled="!company.id" class="btn _sm btn-primary mr-2">
          Создать папку
        </button>
        <button @click="hide" class="btn _sm _primary">
          Отмена
        </button>
      </template>
    </modal>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import BreadCrumbs from "@app/modules/CRM/FileCloud/BreadCrumbs.vue";
import Modal from "@app/components/_ui/Modals/Modal/Modal.vue";
import Multiselect from "vue-multiselect";
import YoInputDropDownV2 from "@app/components/_ui/YoInputDropDownV2.vue";
import CrmService from "@/js/api/CRM/CrmService";
import {user} from "@app/store/user";

export default {
  name: "CreateCompany",
  components: {YoInputDropDownV2, Multiselect, Modal},
  computed: {
    ...mapGetters({
      isUserDirectory: 'fileCloud/isUserDirectory',
      user: 'fileCloud/user',
      userId: 'user/id',
    }),
    canCreateCompany() {
      return this.isUserDirectory && this.userId === this.user.id;
    },
  },
  data() {
    return {
      company: {
        entity: {
          fullName: null,
          inn: null,
          ogrn: null,
        },
        id: null
      },
    };
  },
  methods: {
    ...mapActions({
      loadFiles: 'fileCloud/loadFiles',
      createCompany: 'fileCloud/createCompany',
    }),
    searchCompanies(query) {
      if (!String(query).trim()) {
        return Promise.resolve([]);
      }
      return CrmService.searchCompanies(query).then(list => list);
    },
    create() {
      this.createCompany(this.company);
      this.$refs.fileCloudCreateCompany.hide();
    },
    show() {
      this.$refs.fileCloudCreateCompany.show();
    },
    hide() {
      this.$refs.fileCloudCreateCompany.hide();
    },
  },
}
</script>

<template>
  <div>

    <!-- Данные по компании -->
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Компания
      </div>
      <div class="col-span-1 text-gray-400">ИНН</div>
      <div class="col-span-2">
        <yo-inn
          v-model="company.entity.inn"
          placeholder="Введите ИНН"
          @change="searchCompany(company.entity.inn)"
        />
      </div>
      <template v-if="!isNewCompany">
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2 relative">
          <yo-input
            v-model="company.entity.fullName"
            :disabled="true"
            placeholder="Введите наименование"
          />
        </div>
      </template>
      <template v-else>
        <div class="col-span-1 text-gray-400">Наименование</div>
        <div class="col-span-2 relative">
          <yo-select
            v-if="companies.length > 1"
            v-model="newCompanyData.title"
            :disabled="companies.length === 0"
            :list="companies"
            class="col-span-2"
            option-key="title"
            value-key="id"
          />
          <yo-input
            v-else
            v-model="newCompanyData.title"
            :disabled="true"
          />
        </div>
      </template>
      <div class="col-span-1 text-gray-400">ОГРН</div>
      <div class="col-span-2">
        <yo-ogrn
          v-model="company.entity.ogrn"
          disabled
        />
      </div>
      <div class="col-span-1 text-gray-400">Раб. тел</div>
      <div class="col-span-2">
        <yo-phone
          v-model="company.entity.contactPhone"
          :disabled="!hasCompany"
          placeholder="Введите номер телефона"
        />
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactEmail"
          :disabled="!hasCompany"
          placeholder="Введите email"
          type="email"
        />
      </div>
      <div class="col-span-1 text-gray-400">Веб сайт</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactSite"
          :disabled="!hasCompany"
          placeholder="Введите сайт"
        />
      </div>
      <div class="col-span-1 text-gray-400">Ответственный</div>
      <div class="col-span-2">
        <yo-grouped-select
          v-model="company.responsibleUser.id"
          :disabled="!hasCompany"
          :list="assignableUsers"
          class="col-span-2"
          group-by-path="department.id"
          group-by-title-path="department.title"
          option-key="fio"
          placeholder="Выберите ответственного"
          value-key="id"
        />
      </div>
    </div>

    <!-- Контактные данные -->
    <template v-if="!isNewCompany">
      <div class="mt-2 text-right p-2">
        <yo-button
          class-list="btn-danger btn-sm"
          label="Удалить компанию"
          @click="deleteCrmCompany"
        />
      </div>
      <div class="p-4">
        <hr>
      </div>
      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3 flex items-center gap-2 justify-space-between">
          Контакты
          <span v-tooltip="{content:'Создать новый контакт'}" class="pointer" @click="addContact">
            <i class="pi pi-plus-circle text-lg mr-2"/>
          </span>
        </div>
        <template
          v-for="(contact, index) in company.entity.contacts"
        >
          <div class="col-span-3 text-right">
            <v-dropdown :placement="'bottom-end'" class="inline-block">
              <a class="dropdown-toggle w-5 h-5 block">
                <svg-more-horizontal color="gray" width="14"/>
              </a>
              <template #popper>
                <div class="dropdown-menu">
                  <div class="dropdown-content">
                    <div
                      class="dropdown-item cursor-pointer"
                      @click="deleteContact(index)"
                    >
                      Удалить контакт
                    </div>
                  </div>
                </div>

              </template>
            </v-dropdown>
          </div>
          <div class="col-span-1 text-gray-400">
            ФИО
          </div>
          <div class="col-span-2">
            <yo-input
              v-model="contact.fio"
            />
          </div>
          <contact-values
            :collection-name="'phones'"
            :contact="contact"
            class="col-span-3"
            label="Раб. тел"
          >
            <template v-slot="props">
              <yo-phone v-model="props.item.value"/>
            </template>
          </contact-values>
          <contact-values
            :collection-name="'emails'"
            :contact="contact"
            class="col-span-3"
            label="Email"
          >
            <template v-slot="props">
              <yo-input v-model="props.item.value" type="email"/>
            </template>
          </contact-values>
          <hr class="col-span-3 my-3">
        </template>
      </div>
    </template>

    <div v-if="shouldDisplayActions" class="p-4 bg-primary absolute bottom-0 w-full flex gap-2">
      <yo-button
        class-list="btn-sm bg-white text-black"
        label="Сохранить"
        @click="performSave"
      />
      <yo-button
        class-list="btn-sm"
        label="Отмена"
        @click="performReset"
      />
    </div>
    <div v-if="duplicate"
         class="p-4 bg-danger absolute bottom-0 w-full flex items-center justify-space-between gap-2 text-white">
      <div>Данная компания уже существует!</div>
      <router-link
        :to="{name: 'crm-company', params: {id: duplicate.id}}"
        class="btn-sm bg-white text-black"
      >
        Перейти к компании
      </router-link>
    </div>
  </div>
</template>
<script>

import {mapActions, mapGetters, mapMutations} from "vuex";
import CrmCompanyService from "@/js/api/CRM/CrmCompanyService";
import BrokerCompanyService from "@/js/api/Broker/CompanyService";
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import {handleRequestException, isIp} from "@app/util/helper";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";
import YoSelect from "@app/components/_ui/YoSelect.vue";
import YoGroupedSelect from "@app/components/_ui/YoGroupedSelect.vue";

export default {
  name: "MainSection",
  components: {YoGroupedSelect, YoSelect, YoOgrn, SvgMoreHorizontal, ContactValues},
  data() {
    return {
      duplicate: null,
      companies: [],
      newCompanyData: {
        id: null,
        title: null,
      }
    };
  },
  created() {
    this.loadAssignableUsers();
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      isCompanyModified: 'company/isCompanyModified',
      assignableUsers: 'company/assignableUsers',
    }),
    isNewCompany() {
      return this.$route.name === 'crm-new-company'
    },
    shouldDisplayActions() {
      return this.isCompanyModified && this.hasCompany
    },
    hasCompany() {
      return !this.duplicate
        && this.company.entity.inn
        && this.company.entity.ogrn;
    },
  },
  methods: {
    ...mapMutations({
      addContactFromBlueprint: 'company/addContactFromBlueprint',
      deleteEntityContactByIndex: 'company/deleteEntityContactByIndex',
      resetCompanyToOriginal: 'company/resetCompanyToOriginal',
    }),
    ...mapActions({
      loadCompanyHistory: 'company/loadCompanyHistory',
      createCompany: 'company/createCompany',
      saveCompany: 'company/saveCompany',
      deleteCompany: 'company/deleteCompany',
      loadAssignableUsers: 'company/loadAssignableUsers',
    }),
    async searchCompany(query) {
      if (!query) {
        return
      }
      this.$loader.show();
      this.duplicate = null;
      const result = await CrmCompanyService.searchCompanies(query);
      if (result && result.length > 0) {
        this.duplicate = result.find(item => item.id !== this.company.id);
      }
      this.$loader.hide();
      if (!this.duplicate) {
        this.brokerSearch(query);
      }
    },
    async brokerSearch(inn) {
      this.$loader.hide();
      this.companies = [];
      this.newCompanyData = {id: null, title: null};
      const result = await BrokerCompanyService.find(inn);
      if (Object.values(result).length === 0) {
        return;
      }
      this.companies = Object.values(result).map(company => {
        const ogrnLabel = isIp(inn) ? 'ОГРНИП' : 'ОГРН';
        return {
          id: company.id,
          title: company.short_name
            + (company.ogrn ? ` (${ogrnLabel} ${company.ogrn})` : ''),
          full_name: company.full_name,
          ogrn: company.ogrn,
        }
      });
      this.newCompanyData = {...this.companies[0]}
      this.selectCompany(this.newCompanyData.id)
      this.$loader.hide();
    },
    selectCompany(id) {
      const brokerCompany = this.companies.find(c => c.id === id);
      this.company.entity = {
        ...this.company.entity,
        fullName: brokerCompany.full_name,
        ogrn: brokerCompany.ogrn,
      }
    },
    addContact() {
      this.addContactFromBlueprint()
    },
    deleteContact(index) {
      this.deleteEntityContactByIndex(index)
    },
    async performSave() {
      try {
        if (this.isNewCompany) {
          const result = await this.createCompany()
          this.$router.push({name: 'crm-company', params: {id: result.id}})
          return;
        } else {
          await this.saveCompany()
        }
      } catch (e) {
        return handleRequestException(e, this.$toast, true)
      }
      this.$toast.success('Успешно')
      await this.loadCompanyHistory(this.company.id)
    },
    performReset() {
      this.resetCompanyToOriginal()
    },
    deleteCrmCompany() {
      return ConfirmModal.show({
        title: 'Удаление компании',
        message: `Вы уверены, что хотите удалить компанию "${this.company.entity.fullName}"?`,
        confirmText: 'Да',
        confirmHandler: async () => {
          const result = await this.deleteCompany(this.company.id);
          ConfirmModal.hide();
          if (!!result) {
            this.$toast.error(result);
            return;
          }
          this.$toast.success('Компания успешно удалена');
          this.$router.push({
            name: 'crm-companies',
          });
        },
      })
    },
  },
  watch: {
    companyId() {
      this.duplicate = null;
    }
  }
}
</script>

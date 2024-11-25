<template>
  <div>

    <!-- Данные по компании -->
    <div class="p-4 mt-2 grid grid-cols-3 gap-2">
      <div class="text-xl text-gray-400 col-span-3">
        Компания
      </div>
      <div class="col-span-1 text-gray-400">Наименование</div>
      <div class="col-span-2 relative">
        <yo-input
          v-model="company.entity.fullName"
          placeholder="Введите наименование"
          @change="searchCompany(company.entity.fullName)"
        />
      </div>
      <div class="col-span-1 text-gray-400">ИНН</div>
      <div class="col-span-2">
        <yo-inn
          v-model="company.entity.inn"
          placeholder="Введите ИНН"
          @change="searchCompany(company.entity.inn)"
        />
      </div>
      <div class="col-span-1 text-gray-400">ОГРН</div>
      <div class="col-span-2">
        <yo-ogrn
          v-model="company.entity.ogrn"
          placeholder="Введите ОГРН"
        />
      </div>
      <div class="col-span-1 text-gray-400">Раб. тел</div>
      <div class="col-span-2">
        <yo-phone
          v-model="company.entity.contactPhone"
          placeholder="Введите номер телефона"
        />
      </div>
      <div class="col-span-1 text-gray-400">Email</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactEmail"
          type="email"
          placeholder="Введите email"
        />
      </div>
      <div class="col-span-1 text-gray-400">Веб сайт</div>
      <div class="col-span-2">
        <yo-input
          v-model="company.entity.contactSite"
          placeholder="Введите сайт"
        />
      </div>
    </div>

    <!-- Контактные данные -->
    <template v-if="!isNewCompany">
      <div v-if="userRoleIsAdmin" class="mt-2 text-right p-2">
        <yo-button
          @click="deleteCrmCompany"
          label="Удалить компанию"
          class-list="btn-danger btn-sm"
        />
      </div>
      <div v-else class="p-4">
        <hr>
      </div>
      <div class="p-4 mt-2 grid grid-cols-3 gap-2">
        <div class="text-xl text-gray-400 col-span-3">
          Контакты
        </div>
        <div class="col-span-3">
          <span
            @click="addContact"
            class="pointer"
          >
            <svg-circle-plus class="add-contact-button"/>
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
                      @click="deleteContact(index)"
                      class="dropdown-item cursor-pointer"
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
            :contact="contact"
            :collection-name="'phones'"
            class="col-span-3"
            label="Раб. тел"
          >
            <template v-slot="props">
              <yo-phone v-model="props.item.value"/>
            </template>
          </contact-values>
          <contact-values
            :contact="contact"
            :collection-name="'emails'"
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

    <div
      v-if="shouldDisplayActions"
      class="p-4 bg-primary absolute bottom-0 w-full flex gap-2"
    >
      <yo-button
        @click="performSave"
        label="Сохранить"
        class-list="btn-sm bg-white text-black"
      />
      <yo-button
        @click="performReset"
        label="Отмена"
        class-list="btn-sm"
      />
    </div>
    <div
      v-if="duplicate"
      class="p-4 bg-danger absolute bottom-0 w-full flex items-center justify-space-between gap-2 text-white"
    >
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
import ContactValues from "@app/modules/CRM/Deals/InfoBlock/ContactValues/ContactValues.vue";
import SvgMoreHorizontal from "@app/components/svg/SvgMoreHorizontal.vue";
import SvgCirclePlus from "@app/components/svg/SvgCirclePlus.vue";
import {handleRequestException} from "@app/util/helper";
import ConfirmModal from "@app/components/_ui/Modals/ConfirmModal";
import YoOgrn from "@app/components/_ui/Specific/YoOgrn.vue";

export default {
  name: "MainSection",
  components: {YoOgrn, SvgCirclePlus, SvgMoreHorizontal, ContactValues},
  data() {
    return {
      duplicate: null,
    };
  },
  computed: {
    ...mapGetters({
      company: 'company/company',
      isCompanyModified: 'company/isCompanyModified',
    }),
    userRoleIsAdmin() {
      return this.$store.getters['user/role'].includes('admin')
        || this.$store.getters['user/role'].includes('super-admin');
    },
    isNewCompany() {
      return this.$route.name === 'crm-new-company'
    },
    shouldDisplayActions() {
      return this.isCompanyModified && !this.duplicate;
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
    }),
    async searchCompany(query) {
      this.duplicate = null;
      const result = await CrmCompanyService.searchCompanies(query);
      if (result && result.length > 0) {
        this.duplicate = result.find(item => item.id !== this.company.id);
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

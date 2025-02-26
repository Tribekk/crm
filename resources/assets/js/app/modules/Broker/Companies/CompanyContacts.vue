<template>
  <div>
    <template v-if="loading.contacts">
      <line-loader/>
    </template>
    <template v-else>
      <div v-for="(director, key) in company.contacts.directors" :key="'director-' + key" class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            {{ director.fio }}
            <span class="font-light text-gray-700">
            ({{ director.inn }})
          </span>
          </h2>
        </div>
        <div class="p-5">
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <tbody>
            <tr v-for="(contact, keyContact) in director.contacts" :key="'contact-' + keyContact">
              <template v-if="contact.type === 'phone'">
                <td>
                  <a :href="`tel:${contact.value}`" class="text-black" target="_blank" title="Позвонить">
                    {{ contact.value | phoneFilter }}
                  </a>
                </td>
              </template>
              <template v-if="contact.type === 'email'">
                <td>
                  <a :href="`mailto:${contact.value}`" class="text-black" target="_blank" title="Написать">
                    {{ contact.value }}
                  </a>
                </td>
              </template>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-for="(director, key) in company.contacts.founders" :key="'director-' + key" class="box">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            {{ director.fio }}
            <span class="font-light text-gray-700">
            ({{ director.inn }})
          </span>
          </h2>
        </div>
        <div class="p-5">
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <tbody>
            <tr v-for="(contact, keyContact) in director.contacts" :key="'contact-' + keyContact">
              <template v-if="contact.type === 'phone'">
                <td>
                  <a :href="`tel:${contact.value}`" class="text-black" target="_blank" title="Позвонить">
                    {{ contact.value | phoneFilter }}
                  </a>
                </td>
              </template>
              <template v-if="contact.type === 'email'">
                <td>
                  <a :href="`mailto:${contact.value}`" class="text-black" target="_blank" title="Написать">
                    {{ contact.value }}
                  </a>
                </td>
              </template>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="phones.length > 0" class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Телефоны
          </h2>
        </div>
        <div class="p-5">
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <tbody>
            <tr v-for="(phone, i) in phones" :key="i">
              <td>
                <a :href="`tel:${phone.value}`" class="text-black" target="_blank" title="Позвонить">
                  {{ phone.value | phoneFilter }}
                </a>
              </td>
              <td>
                <img v-if="phone.is_telegram" height="20" src="@/images/icons/telegram.png" width="20"/>
                <a v-if="phone.is_whatsapp" :href="`https://api.whatsapp.com/send?phone=${phone.value}`"
                   class="pointer text-black" target="_blank" title="Перейти в чат">
                  <img height="20" src="@/images/icons/whatsapp.png" width="20"/>
                </a>
                <a v-if="phone.is_viber" :href="`viber://chat?number=+${phone.value}`" class="pointer text-black"
                   target="_blank" title="Перейти в чат">
                  <img height="20" src="@/images/icons/viber.png" width="20"/>
                </a>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="emails.length > 0" class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Адреса электронной почты
          </h2>
        </div>
        <div class="p-5">
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <tbody>
            <tr v-for="(email, i) in emails" :key="i">
              <td>
                <a :href="`mailto:${email.value}`" class="text-black" target="_blank" title="Написать">
                  {{ email.value }}
                </a>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>

      <div v-if="other.length > 0" class="box mt-4">
        <div class="flex items-center px-5 py-5 sm:py-3 border-b">
          <h2 class="font-medium text-base mr-auto">
            Прочее
          </h2>
        </div>
        <div class="p-5">
          <table class="intro-y table table-report max-md:table-adaptive w-full mt-6 sm:mt-0 ">
            <tbody>
            <tr v-for="(contact, i) in other" :key="i">
              <td>
                <a :href="contact.value" class="text-black" target="_blank">
                  {{ contact.value }}
                </a>
              </td>
            </tr>
            </tbody>
          </table>
        </div>
      </div>
    </template>
  </div>
</template>

<script>
import {phoneFilter} from "@/js/api/filters/filters";
import LineLoader from "@app/components/_ui/Loaders/LineLoader/line-loader.vue";

export default {
  name: 'CompanyContacts',
  components: {LineLoader},
  computed: {
    phones() {
      return this.company.contacts.all ? this.company.contacts.all.filter(item => item.type === 'phone') : [];
    },
    emails() {
      return this.company.contacts.all ? this.company.contacts.all.filter(item => item.type === 'email') : [];
    },
    other() {
      return this.company.contacts.all ? this.company.contacts.all.filter(item => item.type !== 'email' && item.type !== 'phone') : [];
    }
  },
  props: {
    company: {
      type: Object,
    },
    loading: {
      type: Object,
    },
  },
  methods: {
    phoneFilter,

  },
  filters: {
    phoneFilter
  },
};
</script>

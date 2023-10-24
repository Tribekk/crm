<template>
  <div class="flex flex-wrap">
    <!-- Общие данные -->
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title">
            Общие данные
          </div>
        </div>
      </div>
      <div class="card-content">
        <div class="row">
          <div class="col-4">
            Наименование компании
          </div>
          <div class="col-8" v-text="entity.shortName" />
        </div>
        <div class="row">
          <div class="col-4">
            Полное наименование
          </div>
          <div class="col-8" v-text="entity.fullName" />
        </div>
        <div class="row">
          <div class="col-4">
            Дата регистрации
          </div>
          <div class="col-8" v-text="entity.regDate" />
        </div>
        <div class="row">
          <div class="col-4">
            Организационно-правовая форма
          </div>
          <div class="col-8" v-text="entity.legalForm" />
        </div>
        <div class="row">
          <div class="col-4">
            Юридический адрес
          </div>
          <div class="col-8" v-text="entity.address" />
        </div>
        <div class="row">
          <div class="col-4">
            Фактический адрес
          </div>
          <div class="col-8" v-text="entity.realAddress" />
        </div>
        <div class="row">
          <div class="col-4">
            Вид деятельности
          </div>
          <div class="col-8" v-text="entity.okvedDescription" />
        </div>
      </div>
    </div>
    
    <!-- Коды деятельности -->
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title">
            Коды деятельности
          </div>
        </div>
      </div>
      <div class="card-content">
        <div class="row">
          <div class="col-4">
            ИНН
          </div>
          <div class="col-8" v-text="entity.inn" />
        </div>
        <div class="row">
          <div class="col-4">
            КПП
          </div>
          <div class="col-8" v-text="entity.kpp" />
        </div>
        <div class="row">
          <div class="col-4" v-text="isIP ? 'ОГРНИП' : 'ОГРН'" />
          <div class="col-8" v-text="entity.ogrn" />
        </div>
        <div class="row">
          <div class="col-4">
            ОКПО
          </div>
          <div class="col-8" v-text="entity.okpo" />
        </div>
        <div class="row">
          <div class="col-4">
            ОКАТО
          </div>
          <div class="col-8" v-text="entity.okato" />
        </div>
        <div class="row">
          <div class="col-4">
            ОКОПФ
          </div>
          <div class="col-8" v-text="entity.okopf" />
        </div>
        <div class="row">
          <div class="col-4">
            ОКТМО
          </div>
          <div class="col-8" v-text="entity.oktmo" />
        </div>
        <div class="row">
          <div class="col-4">
            ОКВЭД
          </div>
          <div class="col-8" v-text="entity.okved" />
        </div>
      </div>
    </div>
    
    <!-- Счёт -->
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title">
            Счёт
          </div>
        </div>
      </div>
      <div class="card-content">
        <div class="row">
          <div class="col-6">
            Расчётный счёт
          </div>
          <div class="col-6" v-text="entity.bankAccountNumber" />
        </div>
        <div class="row">
          <div class="col-6">
            БИК
          </div>
          <div class="col-6" v-text="entity.bankBik" />
        </div>
        <div class="row">
          <div class="col-6">
            Банк
          </div>
          <div class="col-6" v-text="entity.bankName" />
        </div>
        <div class="row">
          <div class="col-6">
            Корреспондентский счёт
          </div>
          <div class="col-6" v-text="entity.bankCorrespondentAccount" />
        </div>
      </div>
    </div>
    
    <!-- Лицензии -->
    <div class="card">
      <div class="card-head">
        <div class="card_head_t">
          <div class="card-head_title">
            Лицензии
          </div>
        </div>
      </div>
      <div class="card-content">
        <template v-if="hasLicenses">
          <div v-for="(license, index) in entity.licenses" :key="index">
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Наименование
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.issuerName" />
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Деятельность
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.activity" />
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Номер лицензии
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.officialNum" />
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Кем выдана
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.source" />
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Дата выдачи
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9">
                {{ license.date ? $Moment(license.date, 'YYYY-MM-DD').format('DD.MM.YYYY') : '' }}
              </div>
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Действует с
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9">
                {{ license.dateStart ? $Moment(license.dateStart, 'YYYY-MM-DD').format('DD.MM.YYYY') : '' }}
              </div>
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Действует по
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9">
                {{ license.dateEnd ? $Moment(license.dateEnd, 'YYYY-MM-DD').format('DD.MM.YYYY') : '' }}
              </div>
            </div>
            <div class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Статус
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.statusDescription" />
            </div>
            <div v-if="license.services" class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Виды деятельности
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.services.join(';\n')" />
            </div>
            <div v-if="license.addresses" class="row">
              <div class="col-xl-2 col-lg-3 col-md-4 col-3">
                Адреса деятельности
              </div>
              <div class="col-xl-10 col-lg-9 col-md-8 col-9" v-text="license.addresses.join(';\n')" />
            </div>
            <hr v-if="index !== entity.licenses.length - 1">
          </div>
        </template>
        <template v-else>
          <div class="alert alert-info">
            Для {{ entity.shortName }} (ИНН: {{ entity.inn }}) лицензии не найдены
          </div>
        </template>
      </div>
    </div>
  </div>
</template>

<script>
export default {
  name: 'MainTab',
  props: {
    entity: {
      type: Object,
      required: true,
    },
  },
  computed: {
    isIP() {
      return this.entity.inn?.length === 12;
    },
    hasLicenses() {
      let licenses = this.entity.licenses;
      return licenses && licenses.length !== 0;
    },
  },
};
</script>

<style scoped lang="scss">
  .card {
    flex: auto;
    margin: 5px;
  }
</style>

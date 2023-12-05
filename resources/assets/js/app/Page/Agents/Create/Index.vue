<template>
  <div class="content">
    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="profile-dashboard">
          <div class="profile-dashboard-content">
            <div class="profile-dashboard-card">
              <h1 class="profile-dashboard-title">
                Создание агента
              </h1>
              <div class="profile-dashboard-description">
                <p>
                  Учетная запись агента который сможет заводить заявки
                </p>
              </div>
            </div>
          </div>
          <div class="content-head">
            <div class="content-head_actions">
              <button @click="create" class="btn btn-primary">
                <svg-save class="_icon mr-3"/>
                Создать
              </button>
            </div>
          </div>


        </div>

      </div>
    </div>

    <div>


        <div class="box">
          <div class="flex items-center px-5 py-5 sm:py-3 border-b">
            <h2 class="font-medium text-base mr-auto">
              Основные сведения
            </h2>
            <div class="text-slate-500 text-xs mt-0.5">
              Информация о пользователе (ФИО, телефон, email и т.д.)
            </div>
          </div>
          <div class="p-5">
            <ValidationObserver ref="createAgentForm">
              <div class="grid grid-cols-12 gap-x-5">

                <div class="col-span-12 sm:col-span-6">
                  <yo-validation name="fio" v-slot="validation" :rules="{required: true}">
                    <yo-input
                        v-model="user.fio"
                        :has-errors="validation.hasErrors"
                        label="ФИО"
                    />
                  </yo-validation>
                </div>
                <div class="col-span-12 sm:col-span-6">

                  <div class="form-group">
                    <yo-validation name="phone" v-slot="validation" :rules="{required: true}">
                      <yo-phone
                          v-model="user.phone"
                          :has-errors="validation.hasErrors"
                          label="Номер телефона"
                      />
                    </yo-validation>

                  </div>
                </div>
                <div class="col-span-12 sm:col-span-6">
                  <div class="form-group">
                    <yo-validation name="email" v-slot="validation" :rules="{required: true}">
                      <yo-input
                          v-model="user.email"
                          :has-errors="validation.hasErrors"
                          label="Email"
                      />
                    </yo-validation>
                  </div>
                </div>
                <div class="col-span-12 sm:col-span-6">
                  <div class="form-group">
                    <yo-validation name="password" v-slot="validation" :rules="{required: true}">
                      <yo-input
                          v-model="user.password"
                          :has-errors="validation.hasErrors"
                          type="password"
                          label="Пароль"
                      />
                    </yo-validation>
                  </div>
                </div>
                <div class="col-span-12 sm:col-span-6">
                  <yo-validation name="passwordConfirmation" v-slot="validation" :rules="{required: true}">
                    <yo-input
                        v-model="user.passwordConfirmation"
                        :has-errors="validation.hasErrors"
                        type="password"
                        label="Подтверждение пароля"
                    />
                  </yo-validation>
                </div>
              </div>
            </ValidationObserver>
          </div>
        </div>


    </div>
  </div>
</template>

<script>
import UserTypeEnum from '@/js/api/Enums/UserTypeEnum';
import ApiUserService from "@/js/api/UserService";
import { mask } from "vue-the-mask";

import { extend, localize } from 'vee-validate';
import { ValidationProvider, ValidationObserver } from 'vee-validate';
import { regex, required } from 'vee-validate/dist/rules';
import ru_not from '@app/util/validate/messages-empty.json';
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import SvgUserPlus from "@app/components/svg/SvgUserPlus.vue";
import SvgSave from "@app/components/svg/SvgSave.vue";
import ApiAgentService from "@/js/api/AgentService";
import YoValidation from "@app/components/_ui/YoValidation.vue";

localize('ru_not', ru_not);
extend('required', required);
extend("regex", regex);

export default {
  name: "Index",
  components: {YoValidation, SvgSave, SvgUserPlus, SvgRefresh, ValidationProvider, ValidationObserver},
  data() {
    return {
      user: {
        fio:null,
        phone:null,
        email:null,
        password:null,
        passwordConfirmation:null,
      },
      token: null
    };
  },
  directives: {
    mask
  },
  created() {
  },
  computed: {
    userTypeEnum() {
      return UserTypeEnum;
    }
  },
  methods: {
    async create() {
      const valid = await this.$refs.createAgentForm.validate();
      if (!valid) {
        return;
      }
      await ApiAgentService.create(this.user)
          .then(data=>{
            this.$toast.success('Агент создан')
            this.$router.push({name: 'agents-view-profile-basic', params: {id: data.id}})
          })
          .catch(error => {
            console.log('error');
            console.log(error);
            if (error.data.errors) {
              this.$refs.createAgentForm.setErrors(error.data.errors);
            } else if (error.data.message) {
              this.$refs.createAgentForm.setErrors({
                inn: error.data.message
              });
            } else {
              this.$toast.error('При регистрации возникла ошибка:(')
            }
          });

    }
  },
}
</script>

<style lang="scss" scoped>
.profile-dashboard {
  position: relative;
  padding-bottom: 32px;
  display: flex;
  justify-content: space-between;
}

.profile-dashboard-content {
  position: relative;
  z-index: 1;
  width: 550px;
}

@media (min-width: 736px) and (max-width: 1359.98px) {
  .profile-dashboard-content {
    width: 415px;
  }
}

.profile-dashboard-card {
  margin-top: 4px;
  margin-bottom: 24px;
  display: flex;
  flex-direction: column;
}

@media (max-width: 735.98px) {
  .profile-dashboard-content {
    width: 100%;
  }
}

.profile-dashboard-link {
  display: inline-flex;
  align-items: center;
  padding: 0px;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0px;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0px;
    padding: 0px;
    color: rgb(38, 38, 38);
  }

  &__back {
    text-decoration: none;
    display: inline-block;
    position: relative;
    overflow: hidden;
    box-sizing: content-box;
    vertical-align: text-top;
    flex: 0 0 auto;
    width: 20px;
    height: 20px;
    margin-right: 8px;
  }
}

.profile-dashboard-title {
  text-align: left;
  margin: 0px;
  padding: 0px;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.profile-dashboard-description {
  margin-top: 12px;
}
</style>

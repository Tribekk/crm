<template>
  <div class="content">

    <div class="page-head-card full-width__outer bg-mint ">
      <div class="full-width__inner">

        <div class="profile-dashboard">
          <div class="profile-dashboard-content">
            <div class="profile-dashboard-card">
              <h1 class="profile-dashboard-title">
                {{ $store.getters['user/fioStr'] }}
              </h1>
              <div class="profile-dashboard-description">
                <p>
                  {{ $store.getters['user/getTypeStr'] }}
                </p>
              </div>
            </div>
          </div>

          <div class="upload-image-block">
            <img
              v-if="avatar.blob"
              :src="avatar.blob"
              class="upload-image-preview"
              alt=""/>
            <img
              v-else
              src="@/images/agent/default.png"
              class="upload-image-preview"
              alt=""
            />
            <div>
              <input
                type="file"
                class="file-input"
                ref="imageUpload"
                @change="upload"
                accept="jpg,jpeg,png"
              />
              <div class="upload-image-preview-form">
                <button @click="$refs.imageUpload.click()" class="btn btn-primary">
                  <svg-refresh/>
                </button>
              </div>
              <div class="remove-image-preview-form absolute top-1 right-1" v-tooltip="{content:'Удалить изображение'}">
                <button @click="remove()" class="btn btn-primary btn-sm">
                  <svg-trash class="w-4 h-4"/>
                </button>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <ul class="nav nav-link-tabs flex-col sm:flex-row lg:justify-start text-center sm:px-5">
      <li class="nav-item">
        <router-link
          :to="{name:'settings-view-profile'}"
          class="nav-link py-4 cursor-pointer"
          exact-active-class="active"
          exact
        >
          <svg-edit class="lucide w-4 h-4 mr-2"/>
          Анкета
        </router-link>
      </li>
      <li
        v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"
        class="nav-item"
      >
        <router-link
          v-if="$store.getters['user/isAgent'] || $store.getters['user/isClient']"
          :to="{name:'settings-view-entity'}"
          class="nav-link py-4 cursor-pointer"
          exact-active-class="active"
          exact
        >
          <svg-briefcase class="lucide mr-2 h-4 w-4"/>
          Организация
        </router-link>
      </li>
      <li
        v-if="$store.getters['user/isClient'] || $store.getters['user/isAgent']"
        class="nav-item"
      >
        <router-link
          :to="{name:'settings-view-documents'}"
          class="nav-link py-4 cursor-pointer"
          exact-active-class="active"
          exact
        >
          <svg-file-text class="lucide mr-2 h-4 w-4"/>
          Документы
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          :to="{name:'settings-view-notifications'}"
          class="nav-link py-4 cursor-pointer"
          exact-active-class="active"
          exact
        >
          <svg-notification class="lucide mr-2 h-4 w-4"/>
          Уведомления
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          :to="{name:'settings-view-security'}"
          class="nav-link py-4 cursor-pointer"
          exact-active-class="active"
          exact
        >
          <svg-lock class="lucide mr-2 h-4 w-4"/>
          Безопасность
        </router-link>

      </li>

    </ul>

    <router-view/>

  </div>

</template>

<script>

import SvgFileText from "@app/components/svg/SvgFileText.vue";
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import SvgUser from "@app/components/svg/SvgUser.vue";
import SvgNotification from "@app/components/svg/SvgNotification.vue";
import SvgBriefcase from "@app/components/svg/SvgBriefcase.vue";
import SvgLink from "@app/components/svg/SvgLink.vue";
import SvgDroplet from "@app/components/svg/SvgDroplet.vue";
import SvgLock from "@app/components/svg/SvgLock.vue";
import SvgCircle from "@app/components/svg/SvgCircle.vue";
import SvgHistory from "@app/components/svg/SvgHistory.vue";
import SvgChat from "@app/components/svg/SvgChat.vue";
import SvgFinance from "@app/components/svg/SvgFinance.vue";
import SvgKey from "@app/components/svg/SvgKey.vue";
import SvgEdit from "@app/components/svg/SvgEdit.vue";
import SvgRefresh from "@app/components/svg/SvgRefresh.vue";
import AuthUserService from "@/js/api/Base/AuthUserService";
import SvgTrash from "@app/components/svg/SvgTrash.vue";

export default {
  name: 'Index',
  components: {
    SvgTrash,
    SvgRefresh,
    SvgEdit, SvgKey, SvgFinance, SvgChat, SvgHistory, SvgCircle,
    SvgLock,
    SvgDroplet,
    SvgLink,
    SvgBriefcase,
    SvgNotification,
    SvgUser,
    SvgFileText,
  },
  data() {
    return {
      avatar: {
        blob: null
      }
    };
  },
  created() {
    this.avatar.blob = this.$store.getters["user/logo"] ?? null;
  },
  methods: {
    getUserTypeName(slug) {
      return Object.values(UserTypeEnum).find(item => item.key === slug).title;
    },
    upload(e) {
      const file = e.target.files[0];
      let image = URL.createObjectURL(file);
      this.avatar = {
        blob: image,
        file: file,
        filename: file.name,
      };
      AuthUserService.upload({file: file});
    },
    remove() {
      this.avatar = {
        blob: null,
      };
      AuthUserService.removeImage();
    },
  },
};
</script>

<style lang="scss" scoped>
.router-link-active {
  color: var(--color-blue-800);
  font-weight: 500;
}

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
  padding: 0;
  cursor: pointer;
  outline: none;
  text-decoration: none;
  color: rgb(38, 38, 38);
  background-color: transparent;
  max-width: 100%;
  margin: 16px 16px 8px 0;

  &__title {
    text-align: left;
    font-weight: 400;
    font-size: 15px;
    line-height: 20px;
    letter-spacing: -0.3px;
    color: rgb(38, 38, 38);
    margin: 0;
    padding: 0;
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
  margin: 0;
  padding: 0;
  font-weight: 600;
  color: rgb(38, 38, 38);
  font-size: 34px;
  line-height: 40px;
  letter-spacing: -0.3px;
}

.profile-dashboard-description {
  margin-top: 12px;
}


.upload-image-block {
  border-radius: 20px;
  width: 150px;
  height: 150px;
  background-color: rgb(var(--color-gray-50));
  position: relative;

  &:not(:first-child) {
    margin-left: 10px;
  }

  .file-input {
    display: none;
  }

  .upload-image-preview-form {
    position: absolute;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    text-align: center;
    left: 0;
    right: 0;
    top: 0;
    bottom: 0;
    padding: 10px;
    border-radius: 7px;
    background-color: rgba(0, 0, 0, 0.1);
    backdrop-filter: blur(1px);

    &:hover {
      background-color: rgba(0, 0, 0, 0.4);
      backdrop-filter: blur(5px);
      color: rgb(var(--color-gray-50));
    }
  }

  .upload-image-preview {
    width: 100%;
    height: 100%;
    object-fit: cover;
    border-radius: 7px;
  }

  .remove-image-preview-form {
    opacity: 0;
    transition: opacity 0.2s ease-in-out, opacity 0.2s ease-in-out;
  }

  &:hover {
    .remove-image-preview-form {
      opacity: 1;
    }
  }
}


</style>

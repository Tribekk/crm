<template>
  <div class="content">
    <div class="page-head-card full-width__outer">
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
        </div>
      </div>
    </div>
    <ul class="nav nav-link-tabs flex-col sm:flex-row lg:justify-start text-center sm:px-5">
      <li class="nav-item">
        <router-link
          :to="{name:'settings-view-profile'}"
          class="nav-link py-4 cursor-pointer"
          exact
          exact-active-class="active"
        >
          Анкета
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          :to="{name:'profile-notifications'}"
          class="nav-link py-4 cursor-pointer"
          exact
          exact-active-class="active"
        >
          Уведомления
        </router-link>
      </li>
      <li class="nav-item">
        <router-link
          :to="{name:'settings-view-security'}"
          class="nav-link py-4 cursor-pointer"
          exact
          exact-active-class="active"
        >
          Безопасность
        </router-link>
      </li>
    </ul>
    <router-view/>
  </div>
</template>

<script>

export default {
  name: 'Index',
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
}

.profile-dashboard-description {
  margin-top: 12px;
}

</style>

<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'contacts'}">Клиенты</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>
    <div class="page-body-wrapper __lg">
      <div class="page-head">
        <div class="page-head_title">
          <h2> {{ entity.shortName }} </h2>
        </div>
      </div>
      <div class="page-head">
        <div class="page-head_menu">
          <div class="horizontal-menu">
            <div class="horizontal-menu_wrapper">
              <div class="link-list">
                <div
                  v-for="tab in tabs"
                  :key="tab.name"
                  @click="setActive(tab)"
                  class="link-item"
                  :class="{'router-link-active': tab.active}"
                >
                  {{ tab.title }}
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="content-wrapper">
        <component
          v-for="tab in tabs"
          :key="tab.name"
          v-show="tab.active"
          :is="tab.component"
          :entity="entity"
        />
      </div>
    </div>
  </div>
</template>

<script>

const MainTab = () => import('./Tabs/MainTab.vue');
const ContactsTab = () => import('./Tabs/ContactsTab.vue');

export default {
  name: 'Index',
  components: {
    MainTab,
    ContactsTab,
  },
  data() {
    return {
      entity: {},
      tabs: [
        {
          name: 'main',
          active: true,
          title: 'Общие данные',
          component: MainTab,
        },
        {
          name: 'contacts',
          active: false,
          title: 'Контакты',
          component: ContactsTab,
        },
      ],
    }
  },
  computed: {
    entityId() {
      return this.$route.params.id;
    },
  },
  created() {
    this.getEntity();
  },
  methods: {
    setActive(tab) {
      this.tabs.forEach(el => {
        el.active = el === tab;
      })
    },

    getEntity() {
      this.$server.get(`/entity/${ this.entityId }`).then((response) => {
        console.log(response)
        this.entity = {...response.data.data};
      }).catch((error) => {
        console.warn(error);
      });
    },
  },
};
</script>

<style scoped lang="scss">
.flex {
  display: flex;
}

.page-body-wrapper {
  padding-bottom: 20px !important;
}

.page-body {
  overflow: scroll !important;
}

.tab {
  cursor: pointer;
  margin-right: 20px;

  &.is-active {
    font-weight: bold;
  }
}
</style>

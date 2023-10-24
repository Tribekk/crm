<template>
  <div class="content">
    <top-bar>
      <template v-slot:breadcrumbs>
        <yo-breadcrumb>
          <yo-breadcrumb-item :to="{name: 'index'}">Главная</yo-breadcrumb-item>
          <yo-breadcrumb-item :to="{name: 'agent-acts-index'}">Результат поиска</yo-breadcrumb-item>
        </yo-breadcrumb>
      </template>
    </top-bar>

    <div class="content-wrapper">
      <div v-if="resultSearch">
        <div
          v-if="resultSearch.purchase.items.length === 0 && resultSearch.principal.items.length === 0"
          class="search-result-not-found"
        >
          К сожалению, по вашему запросу ничего не найдено 😯
        </div>
        <div v-if="resultSearch.principal.items.length > 0" class="search-group">
          <h3>Клиенты</h3>
          <div class="row mt-4">
            <template v-for="(item, key) in resultSearch.principal.items">
              <div v-if="item.short_name" :key="key" class="col-12 col-md-6">
                <div class="search-item">
                  <div class="search-item-wrapper">
                    <div class="search-client-profile">
                      <div class="search-client-icon">
                        <svg-entity-fill width="60" height="60"/>
                      </div>
                      <div class="search-client-content">
                        <div class="search-client-name">
                          {{ item.short_name }}
                        </div>
                        <div class="search-client-inn">
                          ИНН {{ item.inn }}
                        </div>

                      </div>
                    </div>
                    <div class="search-client-info">
                      У клиент {{ item.count }} заявок
                    </div>
                    <div class="search-item-actions">
                      <router-link
                        :to="{name: 'bid-list', query:{principalInn:item.inn}}"
                        class="btn btn-outline-mint _sm"
                        tag="button"
                      >
                        Список заявок
                      </router-link>
                      <router-link
                        :to="{name: 'create-bid', query:{principalInn:item.inn}}"
                        v-if="!$store.getters['user/isAdmin']"
                        tag="button"
                        class="btn btn-outline-secondary _sm ml-4"
                      >
                        Создать заявку
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <div
              v-if="resultSearch.principal.total > resultSearch.principal.itemsPerPage"
              class="search-result-other"
            >
              Найдено {{ resultSearch.principal.total }} подходящих клиентов
              <router-link
                :to="{name: 'bid-list', query:{principalInn:getText}}"
                class="btn btn-outline-secondary _sm"
                tag="button"
              >
                Посмотреть все
              </router-link>
            </div>
          </div>
        </div>

        <div v-if="resultSearch.bids.items.length > 0">
          <h3>Заявки</h3>
          <div class="row mt-4">
            <template v-for="(item, key) in resultSearch.bids.items">
              <div v-if="item.short_name" :key="key" class="col-12 col-md-6">
                <div class="search-item">
                  <div class="search-item-wrapper">
                    <div class="search-purchase-profile">
                      <div class="search-purchase-icon">
                        <svg-receipt width="40" height="60"/>
                      </div>
                      <div class="search-purchase-content">
                        <div class="search-purchase-title">
                          {{ item.number_request }}
                        </div>
                        <div class="search-purchase-client">
                          <div class="search-purchase-name">
                            {{ item.short_name }}
                          </div>
                          <div class="search-purchase-inn">
                            (ИНН {{ item.inn }})
                          </div>
                        </div>

                      </div>
                    </div>

                    <div class="search-item-actions">
                      <router-link
                        :to="{name: 'bid-view', params:{id:item.bid_id}}"
                        class="btn btn-outline-mint _sm"
                        tag="button"
                      >
                        Перейти к заявке
                      </router-link>
                      <router-link
                        :to="{name: 'create-bid', query:{principalInn:item.inn}}"
                        v-if="!$store.getters['user/isAdmin']"
                        tag="button"
                        class="btn btn-outline-secondary _sm"
                      >
                        Заявки клиента
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <div
              v-if="resultSearch.bids.total > resultSearch.bids.itemsPerPage"
              class="search-result-other"
            >
              Найдено {{ resultSearch.bids.total }} подходящих заявок
              <router-link
                :to="{name: 'bid-list', query:{bidId:getText}}"
                class="btn btn-outline-secondary _sm"
                tag="button"
              >
                Посмотреть все
              </router-link>
            </div>
          </div>
        </div>

        <div v-if="resultSearch.purchase.items.length > 0">
          <h3>Закупки</h3>
          <div class="row mt-4">
            <template v-for="(item, key) in resultSearch.purchase.items">
              <div v-if="item.short_name" :key="key" class="col-12 col-md-6">
                <div class="search-item">
                  <div class="search-item-wrapper">
                    <div class="search-purchase-profile">
                      <div class="search-purchase-icon">
                        <svg-receipt width="40" height="60"/>
                      </div>
                      <div class="search-purchase-content">
                        <div class="search-purchase-title">
                          {{ item.purchase }}
                        </div>
                        <div class="search-purchase-client">
                          <div class="search-purchase-name">
                            {{ item.short_name }}
                          </div>
                          <div class="search-purchase-inn">
                            (ИНН {{ item.inn }})
                          </div>
                        </div>

                      </div>
                    </div>

                    <div class="search-item-actions">
                      <router-link
                        :to="{name: 'bid-view', params:{id:item.bid_id}}"
                        class="btn btn-outline-mint _sm"
                        tag="button"
                      >
                        Перейти к заявке
                      </router-link>
                      <router-link
                        :to="{name: 'create-bid', query:{principalInn:item.inn}}"
                        v-if="!$store.getters['user/isAdmin']"
                        tag="button"
                        class="btn btn-outline-secondary _sm ml-4"
                      >
                        Заявки клиента
                      </router-link>
                    </div>
                  </div>
                </div>
              </div>
            </template>
            <div
              v-if="resultSearch.purchase.total > resultSearch.purchase.itemsPerPage"
              class="search-result-other"
            >
              Найдено {{ resultSearch.purchase.total }} подходящих заявок
              <router-link
                :to="{name: 'bid-list', query:{purchase:getText}}"
                class="btn btn-outline-secondary _sm"
                tag="button"
              >
                Посмотреть все
              </router-link>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</template>

<script>


import ApiSearchService from "@/js/api/SearchService";
import SvgEntityFill from "@app/components/svg/SvgEntityFill.vue";
import SvgReceipt from "@app/components/svg/yo/SvgReceipt.vue";

export default {
  name: 'ResultIndex',
  components: {SvgReceipt, SvgEntityFill},
  data() {
    return {
      resultSearch: null
    }
  },
  async created() {
    ApiSearchService.get(this.getText)
      .then(result => {
        this.resultSearch = result;
      })
  },
  computed: {
    getText() {
      return this.$route.query.q
    }
  }

};
</script>

<style lang="scss" scoped>
.search-result-other,
.search-result-not-found {
  text-align: center;
  color: var(--color-gray-600);
  font-size: 20px;
  font-weight: 700;
  padding: 20px;
}
.search-result-other{
  display: flex;
  flex-direction: column;
  align-items: center;
  button{
    margin-top: 10px;
    width: 200px;
  }
}

.search-group {
  margin-bottom: 40px;
}

.search-item {
  display: block;
  margin-bottom: 24px;
  border: 1px solid var(--color-gray-100);
  border-radius: 6px;
  background: rgb(var(--color-white));
  color: var(--color-gray-600);
  box-shadow: 0 0 12px 4px rgb(0 0 0 / 8%);

  .search-item-wrapper {
    padding: 10px;
    display: flex;
    flex-direction: column;

    .search-client-profile {
      display: flex;

      .search-client-icon {
        margin-right: 12px;
      }

      .search-client-content {
        .search-client-name {
          font-size: 20px;
          font-weight: 700;
          color: var(--color-gray-800);
        }

        .search-client-inn {
          font-size: 16px;
          font-weight: 400;
          color: var(--color-gray-500);
        }
      }
    }

    .search-client-info {
      margin-top: 10px;
      margin-left: 10px;
    }
    // purchase
    .search-purchase-profile {
      display: flex;

      .search-purchase-icon {
        width: 60px;
        height: 60px;
        display: flex;
        justify-content: center;
        align-items: flex-start;
        margin-right: 12px;
      }

      .search-purchase-content {
        .search-purchase-title {
          font-size: 20px;
          font-weight: 700;
          color: var(--color-gray-800);
        }

        .search-purchase-client {

          .search-purchase-name {
            font-size: 16px;
            font-weight: 500;
            color: var(--color-gray-600);
          }

          .search-purchase-inn {
            font-size: 14px;
            font-weight: 300;
            color: var(--color-gray-500);
          }
        }
      }
    }

    .search-item-actions {
      margin-top: 15px;
      margin-left: 10px;
    }
  ;

  }
}
</style>

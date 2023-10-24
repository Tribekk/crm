<template>
  <div class="new-agent">
    <div class="">
      Для работы в системе необходимо заполнить профиль, загрузить и подписать
      документы в разделе "Настройки" -
      <router-link :to="{ name: 'setting-index' }" class="text-inherit">
        Перейти в настройки
      </router-link>
    </div>
  </div>
</template>

<script>
export default {
  name: "Notification"
};
</script>

<style lang="scss" scoped>
.new-agent {
  padding: 10px 20px;
  background-color: rgb(var(--color-yellow-600));
}

@media (max-width: 480px) {
  .new-agent {
    padding: 5px 10px;
    font-size: 0.8rem;
  }
}
</style>

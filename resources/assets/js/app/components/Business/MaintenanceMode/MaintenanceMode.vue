<template>
  <div class="maintenance_block">
    <div class="maintenance_logo">
      <img src="@/images/server_work.gif">
    </div>
    <div class="maintenance_title">
      В данный момент в банке ведутся технические работы. <br>
      Временно он не готов обрабатывать заявки.
    </div>
  </div>
</template>

<script>
export default {
  name: "MaintenanceMode"
}
</script>

<style lang="scss" scoped>
.maintenance_block{
  display: flex;
  flex-direction: column;
  justify-content: center;
  align-items: center;
  width: 100%;
}
.maintenance_logo{
  text-align: center;
}
.maintenance_title{
  text-align: center;
  font-size: 24px;
  color: var(--color-gray-600);
  max-width: 700px;
}
</style>

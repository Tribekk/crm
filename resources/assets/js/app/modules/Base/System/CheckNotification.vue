<template>
  <div class="page-body__component">
    <div class="page-body-wrapper">
      <div class="page-head">
        <div class="page-head_title">
          <h2>Отправка уведомления о смене статуса</h2>
        </div>
      </div>
      <div class="content-wrapper">
        <input
          v-model="bidId"
          type="text"
        >
        <button @click="sendNotification" class="btn  btn-primary">
          Отправить
        </button>
        <br>
        <br>
        <br>
        {{ result }}
      </div>
    </div>
  </div>
</template>

<script>
import Server from "@app/util/Server";

export default {
  name: 'CheckNotification',
  data(){
    return{
      bidId:null,
      result:null
    }
  },
  methods:{
    sendNotification(){
      Server.put('/notifications', {bidId:this.bidId})
        .then((response) => {
          this.result =  response.data.data;
        })
        .catch((e) => {
          this.result =  e.response.data ?? false;
        })
    }
  }
};
</script>

<style scoped>

</style>

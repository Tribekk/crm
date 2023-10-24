<template>
  <div class="box p-5 mt-5">
    <basic-info v-if="user" :user="user"/>
    <additional-info v-if="user.admin" :admin="user.admin"/>
  </div>
</template>

<script>
import UserTypeEnum from "@/js/api/Enums/UserTypeEnum";
import BasicInfo from "./_components/BasicInfo.vue";
import AdditionalInfo from "./_components/AdditionalInfo.vue";

export default {
  name: "Profile",
  components: {AdditionalInfo, BasicInfo},
  props:['user'],
  data() {
    return {
      token: null
    };
  },
  computed: {
    userTypeEnum() {
      return UserTypeEnum;
    },
  },
  methods: {
  },
}
</script>

<style scoped>

</style>

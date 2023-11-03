export default {
  computed: {
    isEditable() {
      if (this.$store.getters['user/hasPermission'](['agents.update-all'])) 
        return true
      
      return this.$store.getters['user/hasPermission'](['agents.update']) &&
        this.agent && this.agent.curator && this.agent.curator.id === this.$store.getters['user/id']
    }
  }
}

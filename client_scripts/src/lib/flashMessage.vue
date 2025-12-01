<template>
  <transition name="fade">
    <div
        v-if="visible"
        v-bind:class="type"
        role="alert">
      <button type="button" class="colose" data-dismiss="alert" aria-hidden="true">×</button>
      <h4 :text="message"></h4>
    </div>
  </transition>
</template>
<style scoped>
.fade-enter-active, .fade-leave-active {
  transition: opacity .5s
}

.fade-enter, .fade-leave-to {
  opacity: 0
}
</style>
<script>
export default {
  name: 'flash-message',
  props: {},
  data () {
    return {
      type: '',
      message: '',
      visible: false
    }
  },
  //        created() {
  //            this.$on('flashMessage', data => this.setData(data));
  //        },
  methods: {
    setData (data) {
      this.type = `alert alert-${data.type}`
      this.message = data.message
      this.visible = true
    },
    setFadeOut () {
      setTimeout(() => { this.visible = false }, 2500)
    }
  },
  watch: {
    visible: 'setFadeOut'
  }
}
</script>

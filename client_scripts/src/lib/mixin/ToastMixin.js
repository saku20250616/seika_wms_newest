import Toast from 'vue-easy-toast'
import Vue from 'vue'

Vue.use(Toast)

export default {
  methods: {
    toast (message, type = 'success') {
      const option = {
        className: ['alert', 'alert-' + type],
        horizontalPosition: 'center'
      }
      this.$toast(message, option)
    }
  }
}

import Vue from 'vue'
import Toast from 'vue-easy-toast'
import VModal from 'vue-js-modal'
// import SpinnerMixin from '../mixin/SpinnerMixin'

Vue.use(Toast)
Vue.use(VModal, { dialog: true })

export default {
  methods: {
    showMessage (title, message) {
      this.$modal.show('dialog', {
        title: title,
        message: message,
        buttons: [
          { title: '閉じる' }
        ]
      })
    },
    showConfirm (title, message) {
      return new Promise((resolve, reject) => {
        this.$modal.show('dialog', {
          title: title,
          text: message,
          buttons: [
            { title: 'OK', handler: () => { resolve() } },
            { title: 'CLOSE' }
          ]
        })
      })
    },
    showError (message) {
      this.$modal.show('dialog', {
        title: 'エラー',
        text: message,
        buttons: [
          { title: 'OK' }
        ]
      })
    },
    toast (message, type = 'success') {
      const option = {
        className: ['alert', 'alert-' + type],
        horizontalPosition: 'center'
      }
      this.$toast(message, option)
    }
  }
}

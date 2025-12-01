import VModal from 'vue-js-modal'
import Toast from 'vue-easy-toast'
import InputDate from '@/components/InputDate'
import InputOrigin from '@/components/InputOrigin'
import InputList from '@/components/InputList'
import InputProduct from '@/components/InputProduct'
import ContentBody from '@/components/layouts/ContentBody'
import ContentHeader from '@/components/layouts/ContentHeader'
import ContentBox from '@/components/layouts/ContentBox'
import ContentFooter from '@/components/layouts/ContentFooter'
import ScrollableTableWrapper from '@/components/table/ScrollableTableWrapper'
import LoadingSpinner from '@/components/LoadingSpinner'

import 'moment/locale/ja'
moment.locale('ja')

// import fetch from '@/lib/fetch'

const plugin = {
  install (Vue) {
    Vue.use(VModal, { dialog: true })
    Vue.use(Toast)
    Vue.component('input-date', InputDate)
    Vue.component('input-origin', InputOrigin)
    Vue.component('input-list', InputList)
    Vue.component('input-product', InputProduct)
    Vue.component('content-body', ContentBody)
    Vue.component('content-header', ContentHeader)
    Vue.component('content-box', ContentBox)
    Vue.component('content-footer', ContentFooter)
    Vue.component('scrollable-table-wrapper', ScrollableTableWrapper)
    Vue.component('loading-spinner', LoadingSpinner)

    Vue.prototype.$showMessage = function (title, message) {
      this.$modal.show('dialog', {
        title: title,
        text: message,
        buttons: [
          {
            title: '閉じる',
            handler: () => {
              this.$modal.hide('dialog')
            }
          }
        ]
      })
    }

    Vue.prototype.$showConfirm = function (title, message) {
      return new Promise((resolve, reject) => {
        this.$modal.show('dialog', {
          title: title,
          text: message,
          buttons: [
            {
              title: 'OK',
              handler: () => {
                resolve()
                this.$modal.hide('dialog')
              }
            },
            {
              title: 'キャンセル',
              handler: () => {
                reject(new Error())
                this.$modal.hide('dialog')
              }
            }
          ]
        })
      })
    }

    Vue.prototype.$showError = function (message) {
      this.$modal.show('dialog', {
        title: 'エラー',
        text: message,
        buttons: [
          {
            title: 'OK',
            handler: () => {
              this.$modal.hide('dialog')
            }
          }
        ]
      })
    }

    Vue.prototype.$showToast = function (message, type = 'success') {
      const option = {
        className: ['alert', 'alert-' + type],
        horizontalPosition: 'center'
      }
      this.$toast(message, option)
    }

    Vue.prototype.$sendData = function () {
      Vue.prototype.$showConfirm('データ送信', '送信しますか？').then(() => {
        fetch('data/output', { method: 'POST' }).then(
          (res) => {
            if (res.result) alert('送信完了')
          },
          (err) => {
            alert('エラー')
            console.log(err)
          }
        )
      })
    }
  }
}

export default plugin

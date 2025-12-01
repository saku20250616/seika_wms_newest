/* eslint-disable no-new */
// import Vue from 'vue/dist/vue.esm'
import { Bus } from '@/lib/Bus'
import ModalMixin from '@/lib/mixin/ModalMixin'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import SyuhinhyoMaruhyo from './components/SyuhinhyoMaruhyo'
import ZaikoSearch from '@/components/ZaikoSearch'
import dateFormat from '@/lib/filters/dateFormat'
import Vodal from 'vodal'
import MyApp from '@/lib/plugins/MyApp'

// moment.locale('ja')

Vue.use(MyApp)

Vue.filter('dateFormat', dateFormat)

new Vue({
  el: '#main',
  mixins: [
    ModalMixin
  ],
  components: {
    SyuhinhyoMaruhyo,
    ZaikoSearch,
    vodal: Vodal
  },
  data: {
    show: false
  },
  created () {
    Bus.$on('show-zaiko-search', () => {
      this.show = true
    })

    Bus.$on('hide-zaiko-search', () => {
      this.show = false
    })

    Bus.$on('show-modal', (data) => {
      this.showModal(data.type, data.title, data.message)
    })
  }
})

/* eslint-disable no-new */
// import Vue from 'vue/dist/vue.esm'
import { Bus } from '@/lib/Bus'
import ModalMixin from '@/lib/mixin/ModalMixin'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import BuyerSyukkaShizi from './components/BuyerSyukkaShizi'
import Vodal from 'vodal'
import dateFormat from '@/lib/filters/dateFormat'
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
    BuyerSyukkaShizi,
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
  }
})

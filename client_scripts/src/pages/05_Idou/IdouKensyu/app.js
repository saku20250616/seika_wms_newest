// import Vue from 'vue/dist/vue.esm'
import { Bus } from '@/lib/Bus'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import IdouKensyu from './components/IdouKensyu'
import ZaikoSearch from '@/components/ZaikoSearch'
import Vodal from 'vodal'
import dateFormat from '@/lib/filters/dateFormat'
import ModalMixin from '@/lib/mixin/ModalMixin'
import modal from '@/lib/modal'
import MyApp from '@/lib/plugins/MyApp'

// moment.locale('ja')

Vue.use(MyApp)

Vue.filter('dateFormat', dateFormat)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  mixins: [
    ModalMixin
  ],
  components: {
    IdouKensyu,
    ZaikoSearch,
    Vodal,
    modal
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

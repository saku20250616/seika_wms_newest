// import Vue from 'vue/dist/vue.esm'
import ModalMixin from '@/lib/mixin/ModalMixin'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import NyukaKenpin from './components/NyukaKenpin'
import dateFormat from '@/lib/filters/dateFormat'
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
    NyukaKenpin
  }
})

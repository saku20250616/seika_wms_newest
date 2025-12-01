// import Vue from 'vue/dist/vue.esm'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import StockAdjust from './components/StockAdjust'
import dateFormat from '@/lib/filters/dateFormat'

Vue.use(MyApp)
Vue.filter('dateFormat', dateFormat)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [
  //   SpinnerMixin/*, ModalMixin */
  // ],
  components: {
    StockAdjust
  },
  data: {
    show: false
  }
})

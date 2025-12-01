/* eslint-disable no-new */
// import Vue from 'vue'
// import moment from 'moment'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import SendForm from './components/SendForm'

// moment.locale('ja')

Vue.use(MyApp)

new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  components: {
    SendForm
  }
})

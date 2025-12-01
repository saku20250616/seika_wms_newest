// import Vue from 'vue/dist/vue.esm'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import FuriwakeData from './components/FuriwakeData'
// import moment from 'moment'

// moment.locale('ja')

Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  components: {
    FuriwakeData
  }
})

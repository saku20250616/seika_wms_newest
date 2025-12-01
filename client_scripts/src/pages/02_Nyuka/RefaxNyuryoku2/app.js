/* eslint-disable no-new */
// import Vue from 'vue/dist/vue.esm'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import RefaxNyuryoku from './components/RefaxNyuryoku2'

// eslint-disable-next-line no-undef
// moment.locale('ja')

Vue.use(MyApp)

new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  components: {
    RefaxNyuryoku
  }
})

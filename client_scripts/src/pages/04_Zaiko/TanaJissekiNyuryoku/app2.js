import VeeValidate from 'vee-validate'
import MyApp from '@/lib/plugins/MyApp'
import TanaNyuryoku from './components/TanaNyuryoku'

Vue.use(VeeValidate)
Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    TanaNyuryoku
  }
})

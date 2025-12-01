// import Vue from 'vue/dist/vue.esm'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import VeeValidate from 'vee-validate'
import MyApp from '@/lib/plugins/MyApp'
import * as uiv from 'uiv'
import NouhinForm from './components/NouhinForm'

Vue.use(VeeValidate)
Vue.use(MyApp)
Vue.use(uiv)

// moment.locale('ja')

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  // mixins: [SpinnerMixin],
  components: {
    NouhinForm
  }
})

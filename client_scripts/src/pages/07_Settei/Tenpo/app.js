// import Vue from 'vue'
// import VueRouter from 'vue-router'
import Vuex from 'vuex'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
import MyApp from '@/lib/plugins/MyApp'
import VeeValidate, { Validator } from 'vee-validate'
import TenpoIndex from './components/TenpoIndex'
import ja from 'vee-validate/dist/locale/ja'
import _store from './store'
// import routes from './routes'

// Vue.use(VueRouter)
Vue.use(Vuex)
Vue.use(MyApp)

Validator.localize('ja', ja)
Vue.use(VeeValidate, { locale: ja })

const store = new Vuex.Store(_store)
// const router = new VueRouter({ routes })

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    TenpoIndex
  },
  // mixins: [SpinnerMixin],
  // router,
  store
})

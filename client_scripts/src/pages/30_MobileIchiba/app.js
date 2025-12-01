import VModal from 'vue-js-modal'
import MyApp from '@/lib/plugins/MyApp'
import 'floatthead'
import router from './router'
import VeeValidate, { Validator } from 'vee-validate'
import ja from 'vee-validate/dist/locale/ja'
import store from './store'

Vue.use(VModal, { dialog: true })
Vue.use(MyApp)

// Vue.component('input-product', InputProduct)

Validator.localize('ja', ja)
Vue.use(VeeValidate, { locale: ja })

new Vue({
  router,
  store
  // mixins: [SpinnerMixin]
}).$mount('#app')

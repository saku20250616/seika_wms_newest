/* eslint-disable no-new */
import MyApp from '@/lib/plugins/MyApp'
import NidashihyoPage from './components/NidashihyoPage'

Vue.use(MyApp)

new Vue({
  el: '#app',
  components: {
    NidashihyoPage
  }
})

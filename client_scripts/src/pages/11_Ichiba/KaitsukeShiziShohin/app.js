import MyApp from '@/lib/plugins/MyApp'
import KaitsukeShiziForm from './components/KaitsukeShiziForm.vue'

Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    KaitsukeShiziForm
  }
})

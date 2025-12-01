import MyApp from '@/lib/plugins/MyApp'
import MochiageShiziForm from './components/MochiageShiziForm.vue'

Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    MochiageShiziForm
  }
})

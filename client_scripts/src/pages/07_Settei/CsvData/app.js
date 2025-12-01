import MyApp from '@/lib/plugins/MyApp'
import DataForm from './components/DataForm'

Vue.use(MyApp)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  components: {
    DataForm
  }
})

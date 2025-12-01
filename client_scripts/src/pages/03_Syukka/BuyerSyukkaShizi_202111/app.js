import ModalMixin from '@/lib/mixin/ModalMixin'
import BuyerSyukkaShiziPage from './components/BuyerSyukkaShiziPage'
import Vodal from 'vodal'
import MyApp from '@/lib/plugins/MyApp'
import loadMasters from '@/lib/loadMasters'
import masters from '@/pages/03_Syukka/BuyerSyukkaShizi_202111/masters'
import PortalVue from 'portal-vue'

Vue.use(MyApp)
Vue.use(PortalVue)

// eslint-disable-next-line no-new
new Vue({
  el: '#main',
  mixins: [
    ModalMixin
  ],
  components: {
    BuyerSyukkaShiziPage,
    vodal: Vodal
  },
  data: {
    show: false
  },
  provide: {
    masters
  },
  async created () {
    const { centers, vendors, origins, deliveries, locations } = await loadMasters()

    masters.centers = centers
    masters.vendors = vendors
    masters.origins = origins
    masters.locations = locations
    masters.deliveries = deliveries
  }
})

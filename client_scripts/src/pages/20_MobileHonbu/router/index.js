import Menu from '../page/Menu'
import StockInspection from '../page/StockInspection'
import StockInspectionPage from '../page/StockInspectionPage'
import StockInspectionDetail from '../page/StockInspectionDetail'
import ShipmentInspection from '../page/ShipmentInspection'
import Inventory from '../page/Inventory'
import VueRouter from 'vue-router'
import store from '../store'

Vue.use(VueRouter)

const routes = [
  { path: '/', name: 'menu', component: Menu },
  { path: '/stock-inspection', name: 'stock-inspection', component: StockInspection },
  { path: '/stock-inspection2', name: 'stock-inspection2', component: StockInspectionPage },
  { path: '/stock-inspection/:hacchu_no', name: 'stock-inspection-detail', component: StockInspectionDetail, props: true },
  { path: '/shipment-inspection', name: 'shipment-inspection', component: ShipmentInspection },
  { path: '/inventory', name: 'inventory', component: Inventory }
]

const router = new VueRouter({
  routes
})

router.beforeEach(async (to, from, next) => {
  if (store.getters.isEmpty) {
    await store.dispatch('prefetch')
  }
  next()
})

export default router

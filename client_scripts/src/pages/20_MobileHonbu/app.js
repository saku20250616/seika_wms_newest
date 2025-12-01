// import Vue from 'vue'
// import VueRouter from 'vue-router'
// import Vuex from 'vuex'
// import Menu from './page/Menu'
// import StockInspection from './page/StockInspection'
// import StockInspectionPage from './page/StockInspectionPage'
// import StockInspectionDetail from './page/StockInspectionDetail'
// import ShipmentInspection from './page/ShipmentInspection'
// import Inventory from './page/Inventory'
import VModal from 'vue-js-modal'
import MyApp from '@/lib/plugins/MyApp'
// import SpinnerMixin from '@/lib/mixin/SpinnerMixin'
// import InputProduct from '@/components/InputProduct'
import InputNumber from '@/components/InputNumber'
// import StockInspectionStore from './store/StockInspectionStore'
// import ShipmentInspectionStore from './store/ShipmentInspectionStore'
// import InventoryStore from './store/InventoryStore'
import store from './store'
import router from './router'

import 'floatthead'

Vue.use(VModal, { dialog: true })
Vue.use(MyApp)
// Vue.component('input-product', InputProduct)
Vue.component('input-number', InputNumber)

// const user = {
//   center_id: document.getElementById('app').dataset.centerId,
//   location_cd: document.getElementById('app').dataset.locationCd
// }

// const centers = JSON.parse(document.getElementById('app').dataset.centers)
// const locations = JSON.parse(document.getElementById('app').dataset.locations)
// const origins = JSON.parse(document.getElementById('app').dataset.origins)
// const vendors = JSON.parse(document.getElementById('app').dataset.vendors)
// const deliveries = JSON.parse(document.getElementById('app').dataset.deliveries)
//
// const store = new Vuex.Store({
//   state: {
//     user,
//     centers,
//     locations,
//     vendors,
//     origins,
//     deliveries
//   },
//   getters: {
//     getOriginById: (state, getters) => (id) => {
//       let ret = {}
//
//       state.origins.some(obj => {
//         const index = obj.origins.findIndex(o => o.id === id)
//
//         if (index === -1) {
//           return false
//         } else {
//           ret = obj.origins[index]
//           return true
//         }
//       })
//
//       return ret
//     },
//     getVendorByCd: (state, getters) => (cd) => {
//       return state.vendors.find(obj => obj.cd === cd)
//     }
//   },
//   modules: {
//     stockInspection: StockInspectionStore,
//     shipmentInspection: ShipmentInspectionStore,
//     inventory: InventoryStore
//   }
// })

// const props = {
//     center_id: user.center_id,
//     location_cd: user.location_cd,
//     centers: JSON.parse(document.getElementById('app').dataset.centers),
//     locations: JSON.parse(document.getElementById('app').dataset.locations),
//     origins: JSON.parse(document.getElementById('app').dataset.origins),
//     vendors: JSON.parse(document.getElementById('app').dataset.vendors)
// };

// const routes = [
//   { path: '/', name: 'menu', component: Menu },
//   { path: '/stock-inspection', name: 'stock-inspection', component: StockInspection },
//   { path: '/stock-inspection2', name: 'stock-inspection2', component: StockInspectionPage },
//   { path: '/stock-inspection/:hacchu_no', name: 'stock-inspection-detail', component: StockInspectionDetail, props: true },
//   { path: '/shipment-inspection', name: 'shipment-inspection', component: ShipmentInspection },
//   { path: '/inventory', name: 'inventory', component: Inventory }
// ]
//
// const router = new VueRouter({
//   routes
// })

new Vue({
  router,
  store
  // mixins: [SpinnerMixin]
}).$mount('#app')

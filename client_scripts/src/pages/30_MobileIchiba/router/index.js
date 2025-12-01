import Inspection from '../pages/Inspection2'
import Inventory from '../pages/Inventory'
import NyukaKenpin from '../pages/NyukaKenpin'
import SyukkaKenpin from '../pages/SyukkaKenpin'
import Menu from '../pages/Menu'
import VueRouter from 'vue-router'
import store from '../store'

Vue.use(VueRouter)

// const props = {
//   center_id: Number(document.getElementById('app').dataset.centerId),
//   location_cd: String(document.getElementById('app').dataset.locationCd),
//   honbu_location_cd: String(document.getElementById('app').dataset.honbuLocationCd),
//   centers: JSON.parse(document.getElementById('app').dataset.centers),
//   locations: JSON.parse(document.getElementById('app').dataset.locations),
//   origins: JSON.parse(document.getElementById('app').dataset.origins),
//   vendors: JSON.parse(document.getElementById('app').dataset.vendors)
// }

const routes = [
  { path: '/', name: 'menu', component: Menu },
  { path: '/nyuka-kenpin', name: 'nyuka-kenpin', component: NyukaKenpin },
  { path: '/syukka-kenpin', name: 'syukka-kenpin', component: SyukkaKenpin },
  { path: '/inspection', name: 'inspection', component: Inspection },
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

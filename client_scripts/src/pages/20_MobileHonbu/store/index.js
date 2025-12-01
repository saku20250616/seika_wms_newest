import Vuex from 'vuex'
import StockInspectionStore from '@/pages/20_MobileHonbu/store/StockInspectionStore'
import ShipmentInspectionStore from '@/pages/20_MobileHonbu/store/ShipmentInspectionStore'
import InventoryStore from '@/pages/20_MobileHonbu/store/InventoryStore'
import loadMasters from '@/lib/loadMasters'

Vue.use(Vuex)

const store = new Vuex.Store({
  state: {
    user: {},
    centers: [],
    locations: [],
    vendors: [],
    origins: [],
    deliveries: [],
    printers: [],
    printer: null
  },
  getters: {
    getOriginById: (state, getters) => (id) => {
      let ret = {}

      state.origins.some(obj => {
        const index = obj.origins.findIndex(o => o.id === id)

        if (index === -1) {
          return false
        } else {
          ret = obj.origins[index]
          return true
        }
      })

      return ret
    },
    getVendorByCd: (state, getters) => (cd) => {
      return state.vendors.find(obj => obj.cd === cd)
    },
    isEmpty (state) {
      return state.user.center_id === undefined
    },
    center (state) {
      if (state.user.center_id) {
        return state.centers.find(center => center.id === state.user.center_id)
      }
      return null
    },
    location (state) {
      if (state.user.location_cd) {
        return state.locations.find(location => location.cd === state.user.location_cd)
      }
      return null
    },
    myPrinters (state) {
      return state.printers.filter(printer => printer.center_id === state.user.center_id)
    }
  },
  mutations: {
    setItems: function (state, payload) {
      state.user = {
        center_id: payload.center_id,
        location_cd: payload.location_cd
      }
    },
    setMasters: function (state, payload) {
      state.centers = payload.centers
      state.locations = payload.locations
      state.origins = payload.origins
      state.vendors = payload.vendors
      state.deliveries = payload.deliveries
      state.printers = payload.printers
    },
    setPrinter: function (state, printer) {
      state.printer = printer
    }
  },
  actions: {
    async prefetch ({ commit }) {
      const [data1, data2] = await Promise.all([loadMasters(), fetch('honbu/prefetch')])
      commit('setMasters', data1)
      commit('setItems', data2)
    }
  },
  modules: {
    stockInspection: StockInspectionStore,
    shipmentInspection: ShipmentInspectionStore,
    inventory: InventoryStore
  }
})

export default store

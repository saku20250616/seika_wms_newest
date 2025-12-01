import Vuex from 'vuex'
import loadMasters from '@/lib/loadMasters'

Vue.use(Vuex)

export default new Vuex.Store({
  state: {
    center_id: '',
    location_cd: '',
    honbu_location_cd: '',
    centers: [],
    locations: [],
    origins: [],
    vendors: []
  },
  getters: {
    isEmpty (state) {
      return state.center_id === ''
    },
    myLocation (state) {
      return state.locations.find(location => location.cd === state.location_cd)
    }
  },
  mutations: {
    setItems: function (state, payload) {
      state.center_id = payload.center_id
      state.location_cd = payload.location_cd
      state.honbu_location_cd = payload.honbu_location_cd
    },
    setMasters: function (state, payload) {
      state.centers = payload.centers
      state.locations = payload.locations
      state.origins = payload.origins
      state.vendors = payload.vendors
    }
  },
  actions: {
    async prefetch ({ commit }) {
      const [data1, data2] = await Promise.all([loadMasters(), fetch('ichiba/prefetch')])
      commit('setMasters', data1)
      commit('setItems', data2)
    }
  }
})

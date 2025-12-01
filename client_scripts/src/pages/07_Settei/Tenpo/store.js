import loadMasters from '@/lib/loadMasters'

const store = {
  state: {
    center_id: '',
    centers: [],
    locations: []
  },
  getters: {
    tenpoList (state) {
      return state.locations.filter(l => l.center_id === state.center_id && l.type === 2)
    }
  },
  mutations: {
    setCenterId (state, centerId) {
      state.center_id = centerId
    },
    setCenters (state, centers) {
      state.centers = centers
    },
    setLocations (state, locations) {
      state.locations = locations
    },
    updateLocation (state, payload) {
      const { old, value } = payload
      const index = state.locations.findIndex(l => l === old)

      if (index !== -1) {
        state.locations.splice(index, 1, value)
      } else {
        state.locations.push(value)
      }
    },
    addLocation (state, location) {
      state.locations.push(location)
    },
    removeLocation (state, location) {
      const index = state.locations.findIndex(l => l.cd === location.cd)
      if (index !== -1) {
        state.locations.splice(index, 1)
      }
    },
    updateCenterId (state, centerId) {
      state.center_id = centerId
    }
  },
  actions: {
    async loadRecords ({ state, commit }) {
      // eslint-disable-next-line camelcase
      const { center_id, centers, locations } = await loadMasters()
      if (state.center_id === '') {
        commit('setCenterId', center_id)
      }
      commit('setCenters', centers)

      commit('setLocations', locations.map(l => {
        return Object.assign({ is_edit: false }, l)
      }))
    }
  }
}

export default store

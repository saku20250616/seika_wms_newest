// import Vue from 'vue'
import fetch from '@/lib/fetch'
// import moment from 'moment'

const InventoryModule = {
  namespaced: true,
  state: {
    date: '',
    barcode: '',
    rows: []
  },
  mutations: {
    updateDate (state, value) {
      state.date = value
    },
    updateBarcode (state, value) {
      state.barcode = value
    },
    setRows (state, rows) {
      state.rows = rows
    },
    addRow (state, row) {
      state.rows.push(row)
    },
    removeRow (state, row) {
      const index = state.rows.indexOf(row)
      state.rows.splice(index, 1)
    },
    updateRow (state, payload) {
      const index = state.rows.indexOf(payload.row)
      const row = Object.assign({}, state.rows[index], payload.data)
      Vue.set(state.rows, index, row)
    }
  },
  actions: {
    loadRows ({ commit, state, rootState }) {
      return new Promise((resolve, reject) => {
        fetch('tanas/input-index', {
          data: {
            center_id: rootState.user.center_id,
            location_cd: rootState.user.location_cd,
            date: state.date
          }
        })
          .then(
            res => {
              commit('setRows', res.rows)
              resolve()
            },
            err => { reject(err) }
          )
      })
    },
    addRow ({ commit, rootGetters }, row) {
      return new Promise((resolve, reject) => {
        row.vendor = rootGetters.getVendorByCd(row.vendor_cd)
        row.origin = rootGetters.getOriginById(row.origin_id)

        // 商品検索
        fetch('products/lookup', { data: { cd: row.product_cd } })
          .then(
            res => {
              if (res.products.length) {
                row.product = res.products[0]
                commit('addRow', row)
                resolve()
              } else {
                // eslint-disable-next-line prefer-promise-reject-errors
                reject({ message: '商品レコードが見つかりません' })
              }
            },
            err => { reject(err) }
          )
      })
    },
    removeRow ({ commit }, row) {
      if (!row.id) {
        commit('removeRow', row)
      } else {
        commit('updateRow', { row, data: { deleted: moment(new Date()).format('YYYY-MM-DD') } })
      }
    },
    saveRows ({ state }) {
      return new Promise((resolve, reject) => {
        fetch('tanas/save',
          {
            method: 'post',
            data: state.rows
          })
          .then(
            res => {
              if (res.result) {
                resolve()
              } else {
                // eslint-disable-next-line prefer-promise-reject-errors
                reject({ message: 'error' })
              }
            },
            err => {
              reject(err)
            }
          )
      })
    }
  },
  getters: {
    date: state => state.date,
    barcode: state => state.barcode,
    rows: state => state.rows,
    availableRows: state => state.rows.filter(row => !row.deleted)
  }
}

export default InventoryModule

const StockInspectionModule = {
  namespaced: true,
  state: {
    date: '',
    delivery_id: '',
    barcode: '',
    rows: []
  },
  mutations: {
    updateDate (state, value) {
      state.date = value
    },
    updateDeliveryId (state, value) {
      state.delivery_id = value
    },
    updateBarcode (state, value) {
      state.barcode = value
    },
    setRows (state, rows) {
      state.rows = rows
    },
    updateRow (state, payload) {
      const index = state.rows.indexOf(payload.row)
      Object.assign(state.rows[index], payload.data)
    }
  },
  getters: {
    date: state => state.date,
    delivery_id: state => state.delivery_id,
    barcode: state => state.barcode,
    rows: state => state.rows
  }
}

export default StockInspectionModule

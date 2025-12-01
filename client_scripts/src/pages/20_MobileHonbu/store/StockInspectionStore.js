const stockInspection = {
  namespaced: true,
  state: {
    date_from: '',
    date_to: '',
    vendor_cd: '',
    hacchu_no: '',
    keyword: '',
    rows: []
  },
  mutations: {
    updateDateFrom (state, value) {
      state.date_from = value
    },
    updateDateTo (state, value) {
      state.date_to = value
    },
    updateVendorCd (state, value) {
      state.vendor_cd = value
    },
    updateHacchuNo (state, value) {
      state.hacchu_no = value
    },
    updateKeyword (state, value) {
      state.keyword = value
    },
    setRows (state, rows) {
      state.rows = rows
    }
  },
  getters: {
    date_from: state => state.date_from,
    date_to: state => state.date_to,
    vendor_cd: state => state.vendor_cd,
    hacchu_no: state => state.hacchu_no,
    keyword: state => state.keyword,
    rows: state => state.rows
  }
}

export default stockInspection

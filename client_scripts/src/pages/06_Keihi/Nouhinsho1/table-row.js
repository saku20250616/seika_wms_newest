const fields = [
  'id',
  'center_id',
  'nyuka_date',
  'vendor_cd',
  'product_cd',
  'origin_id',
  'irisuu',
  'quantity',
  'unit_price',
  'note',
  'staff_id'
]

class TableRowObject {
  constructor (obj) {
    this._origin = obj
    this._origin.unit_price = obj.unit_price === null ? '' : obj.unit_price
    this._origin.note = obj.note || ''

    fields.forEach(field => {
      this[field] = obj[field]
    })

    this.product = obj.product || { name: '' }
    this.origin = obj.origin || { name: '' }
    if (!this.quantity && this._origin.total) {
      this.quantity = this._origin.total
    }
  }

  isDirty () {
    return fields.some(field => this[field] !== this._origin[field])
  }

  data () {
    const data = {}
    fields.forEach(field => {
      data[field] = this[field]
    })
    return data
  }
}

export default TableRowObject

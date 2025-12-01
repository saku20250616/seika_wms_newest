/**
 * Created by soda on 2017/04/30.
 */
// import moment from 'moment'

/**
 * 棚卸行クラス
 */
export default class TanaRow {
  constructor (obj = {}) {
    this.key = this.unique()
    this.id = obj.id || null
    this.tana_id = obj.tana_id || null
    this.center_id = obj.center_id || ''
    this.location_cd = obj.location_cd || ''
    this.date = obj.date ? moment(obj.date).format('YYYY/MM/DD') : ''
    this.product_cd = obj.product_cd || ''
    this.product = obj.product || { name: '' }
    this.vendor_cd = obj.vendor_cd || ''
    this.vendor = obj.vendor || { name: '' }
    this.origin_id = obj.origin_id || ''
    this.nyuka_date = obj.nyuka_date ? moment(obj.nyuka_date).format('YYYY/MM/DD') : ''
    this.irisuu = obj.irisuu || ''
    this.stock = obj.stock || 0
    this.quantity = 'quantity' in obj ? obj.quantity : ''
    this.note = obj.note || ''
    this.deleted = obj.deleted || null
    this.isDirty = false
  }

  isNew () {
    return this.id === null
  }

  isValid () {
    // // return this.product_cd !== ''
    // //   && this.product.cd === this.product_cd
    // //   && this.irisuu !== ''
    // //   && this.origin_id !== ''
    // //   && this.vendor_cd !== ''
    // //   && this.quantity !== ''
    // //   && this.nyuka_date !== ''
    // return true;
    return this.product_cd.match(/^\d{6}$/) &&
        this.irisuu &&
        this.origin_id && this.vendor_cd &&
        this.quantity !== '' &&
        this.nyuka_date !== ''
  }

  isDeleted () {
    return !!this.deleted
  }

  delete (flag = true) {
    if (flag) {
      this.deleted = moment(new Date()).format('YYYY-MM-DD HH:mm:ss')
    } else {
      this.deleted = null
    }
  }

  unique (strong = 1000) {
    return new Date().getTime().toString(16) + Math.floor(strong * Math.random()).toString(16)
  }
}

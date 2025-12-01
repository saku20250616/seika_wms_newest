/**
 * Created by soda on 2017/01/16.
 */
// import moment from 'moment'
import { uniqueStr } from '../lib/utils'

/**
 * 発注明細行クラス
 */
export default class HacchuRow {
  constructor (obj) {
    this._key = uniqueStr()
    this.id = obj.id || null
    this.hacchu_id = obj.hacchu_id || null
    this.hacchu_date = obj.hacchu_date || moment(new Date()).format('YYYY/MM/DD')
    this.nyuka_yotei_date = obj.nyuka_yotei_date || ''
    this.hacchu_no = obj.hacchu_no || ''
    this.row_no = obj.row_no || ''
    this.product_cd = obj.product_cd || ''
    this.product = obj.product || { name: '' }
    this.center_id = obj.center_id || ''
    this.vendor_cd = obj.vendor_cd || ''
    this.origin_id = obj.origin_id || ''
    this.irisuu = obj.irisuu || ''
    this.genryo_flg = obj.genryo_flg || 0
    this.binshitei_flg = obj.binshitei_flg || 0
    this.quantity = obj.quantity || ''
    this.note = obj.note || ''
    this.staff_id = obj.staff_id || 0
    this.deleted = obj.deleted || null
    this.isDirty = false;

    ['nyuka_yotei_date', 'hacchu_date'].forEach((prop) => {
      if (this[prop]) {
        this[prop] = moment(this[prop]).format('YYYY/MM/DD')
      }
    })
  }

  // unique (strong = 1000) {
  //   return new Date().getTime().toString(16) + Math.floor(strong * Math.random()).toString(16)
  // }

  isEmpty () {
    return !this.id && !this.product_cd
  }
}

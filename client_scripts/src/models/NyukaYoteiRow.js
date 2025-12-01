/**
 * Created by soda on 2017/01/16.
 */
// import moment from 'moment'
import { uniqueStr } from '@/lib/utils'

/**
 * 入荷予定明細行クラス
 */
export default class NyukaYoteiRow {
  constructor (obj) {
    this._key = uniqueStr()
    this.id = obj.id || null
    this.hacchu_no = obj.hacchu_no || ''
    this.hacchu_date = obj.hacchu_date || moment(new Date()).format('YYYY-MM-DD')
    this.nyuka_yotei_date = obj.nyuka_yotei_date || null
    this.seq_no = obj.seq_no || ''
    this.hacchu_no = obj.hacchu_no || ''
    this.row_no = obj.row_no || ''
    this.product_cd = obj.product_cd || ''
    this.product = obj.product || { name: '' }
    this.center_id = obj.center_id || null
    this.center = obj.center || { name: '' }
    this.vendor_cd = obj.vendor_cd || null
    this.vendor = obj.vendor || { name: '' }
    this.origin_id = obj.origin_id || null
    this.irisuu = obj.irisuu || ''
    this.genryo_flg = obj.genryo_flg || 0
    this.binshitei_flg = obj.binshitei_flg || 0
    this.quantity = obj.quantity || null
    this.note = obj.note || ''
    this.staff_id = obj.staff_id || 0
    this.staff = obj.staff || { name: '' }
    this.deleted = obj.deleted || null
    this.isDirty = false
    this.location_cd = obj.location_cd || '';

    ['nyuka_yotei_date', 'hacchu_date'].forEach((prop) => {
      if (this[prop]) {
        this[prop] = moment(this[prop]).format('YYYY/MM/DD')
      }
    })

    this.nyuka_yotei_uchiwake_rows = obj.nyuka_yotei_uchiwake_rows || []
    this.nyuka_rows = obj.nyuka_rows || []
  }

  isNew () {
    return this.id === null
  }

  isValid () {
    return this.product_cd !== '' && this.quantity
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

  // 発注書番号
  hacchuNo () {
    const m = this.hacchu_no.match(/^(\d{4})(\d{8})(\d{2})$/)

    if (m) {
      return m[1] + '-' + m[2] + '-' + m[3]
    } else if (this.vendor_cd && this.hacchu_date && this.seq_no) {
      return this.vendor_cd + '-' + moment(this.hacchu_date).format('YYYYMMDD') + '-' + ('0' + this.seq_no).substring(-2)
    }
    return ''
  }
}

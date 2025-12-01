// import moment from 'moment'
import shortid from 'shortid'

export function scanTanzaku (barcode) {
  const match = barcode.match(/^(\d{8})(\d{4})(\d{6})(\d{3})(\d{3})/)
  if (match) {
    return {
      nyuka_date: moment(match[1]).format('YYYY/MM/DD'),
      vendor_cd: match[2],
      product_cd: match[3],
      origin_id: Number(match[4]),
      irisuu: Number(match[5])
    }
  }
  return false
}

export function uniqueStr (/* myStrong */) {
  // let strong = 1000
  // if (myStrong) strong = myStrong
  // return new Date().getTime().toString(16) + Math.floor(strong * Math.random()).toString(16)
  return shortid.generate()
}

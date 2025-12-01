export default function (row) {
  const no = String(row.from_location_cd).slice(-1)

  if (no === '1' && row.hacchu_no === null) {
    return '在庫'
  } else if (no === '1' && row.hacchu_no !== null) {
    return '直送'
  } else if (no === '2') {
    return '持帰'
  } else if (no === '3') {
    return row.from_location ? row.from_location.name : '加工場'
  }
}

export default function (value) {
  value = String(value)
  if (value.length === 14) {
    return value.substr(0, 4) + '-' + value.substr(4, 8) + '-' + value.substr(12, 2)
  }
  return ''
}

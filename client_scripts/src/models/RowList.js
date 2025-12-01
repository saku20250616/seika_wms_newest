/**
 * 行リストクラス
 */
export default class RowList {
  constructor (rows) {
    this._rows = rows || []
  }

  create (obj = {}) {
    return Object.assign({}, obj)
  }

  add (row) {
    if (!row.id) {
      row.row_no = this._rows.length + 1
    }
    this._rows.push(row)
  }

  removeByIndex (idx) {
    if (idx >= 0 && this._rows.length > idx) {
      this._rows.splice(idx, 1)
    }
  }

  remove (row) {
    let idx

    this._rows.forEach((val, index) => {
      if (val === row) {
        idx = index
        return false
      }
    })

    if (idx) {
      this.removeByIndex(idx, 1)
    }

    for (let i = idx; i < this._rows.length; i++) {
      this._rows[i].row_no = i + 1
    }
  }

  clear () {
    this._rows.splice(0, this._rows.length)
  }

  rows () {
    return this._rows
  }

  getByIndex (index) {
    if (index >= 0 && index < this._rows.length) {
      return this._rows[index]
    }
  }

  length () {
    return this._rows.length
  }

  getJSON () {
    return JSON.stringify(this.rows())
  }
}

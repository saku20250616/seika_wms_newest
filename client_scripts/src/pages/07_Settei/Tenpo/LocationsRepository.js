// import fetch from '../lib/fetch'

export default {
  create (location) {
    return fetch('locations/add', { method: 'POST', data: location })
  },
  update (location) {
    return fetch('locations/edit/' + location.id, { method: 'POST', data: location })
  },
  remove (location) {
    return fetch('locations/delete/' + location.id, { method: 'POST' })
  }
}

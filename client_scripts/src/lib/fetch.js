import request from 'superagent'
import BASE_URL from 'BASE_URL'

export default function fetch (api, options = {}) {
  const defaults = {
    element: document,
    data: {},
    method: 'GET',
    blob: false
  }
  options = Object.assign(defaults, options)

  return new Promise((resolve, reject) => {
    let req
    const data = options.data
    const method = options.method
    const message = options['loading-message'] || ''

    if (method.toUpperCase() === 'POST') {
      req = request.post(BASE_URL + api).send(data)
    } else {
      req = request.get(BASE_URL + api).query(data)
    }

    if (options.blob) {
      req.responseType('blob')
    }

    if (options.element && options.element.dispatchEvent) {
      options.element.dispatchEvent(new CustomEvent('ajax-start', {
        detail: {
          type: method.toUpperCase(),
          message: message
        }
      }))
    }

    req
      .set('Accept', 'application/json')
      .set('X-Requested-With', 'XMLHttpRequest')
      // eslint-disable-next-line handle-callback-err
      .end((err, res) => {
        if (res.statusCode === 200) {
          resolve(res.body)
        } else if (res.statusCode === 401 || res.statusCode === 403) {
          alert('セッションがタイムアウトしました')
          window.location.href = BASE_URL + 'staffs/login'
        } else {
          reject(JSON.parse(res.text))
        }
        if (options.element && options.element.dispatchEvent !== undefined) {
          options.element.dispatchEvent(new Event('ajax-end'))
        }
      })
  })
}

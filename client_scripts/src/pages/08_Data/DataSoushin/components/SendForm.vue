<template>
  <div>
    <div class="content-header">
      <h1>データ送信</h1>
    </div>
    <content-body>
      <div class="box">
        <div class="box-header with-border">
          <h3 class="box-title">データ送信フォーム</h3>
        </div>
        <form class="form-horizontal" @submit.prevent>
          <div class="box-body">
            <div class="form-group">
              <label class="control-label col-sm-2">日付：</label>
              <div class="col-sm-4 col-md-3">
                <input-date v-model="output_date" :max-date="maxOutputDate" icon></input-date>
              </div>
            </div>

            <div class="form-group">
              <label class="control-label col-sm-2">エリア：</label>
              <div class="col-sm-4 col-md-3">
                <select v-model="center_id" class="form-control">
                  <option v-for="center in centers" :value="center.id" :key="center.id">{{ center.name }}</option>
                </select>
              </div>
            </div>

            <div class="text-center" style="margin-top:1.5em">
              <div class="form-group">
                <button class="btn btn-lg btn-primary" @click="sendData"><i class="fa fa-upload"></i>
                  出荷実績・棚卸データ作成
                </button>
              </div>
            </div>
          </div>
        </form>
      </div>

      <div class="text-center">
        <ul class="downloadFiles">
          <li v-if="downloadStatus.SYUKKA.created">
            <a @click="download('SYUKKA')">出荷実績データダウンロード</a>
          </li>
          <li v-if="downloadStatus.TANAOROSHI.created">
            <a @click="download('TANAOROSHI')">棚卸実績データダウンロード</a>
          </li>
        </ul>
      </div>
    </content-body>
  </div>
</template>

<style scoped>
.downloadFiles {
  list-style-type: none;
}

.downloadFiles a:hover {
  cursor: pointer;
}
</style>

<script>
import loadMasters from '@/lib/loadMasters'

export default {
  name: 'SendForm',
  props: [
    'login_user',
    'defaultCenterId'
  ],
  data () {
    return {
      center_id: '',
      output_date: moment(new Date()).format('YYYY/MM/DD'),
      centers: [],
      downloadStatus: {
        SYUKKA: {
          created: false,
          filename: ''
        },
        TANAOROSHI: {
          created: false,
          filename: ''
        }
      }
    }
  },
  created () {
    // this.center_id = this.login_user.profile.center_id
    this.center_id = this.defaultCenterId
    loadMasters()
      .then(data => {
        this.centers = data.centers
        // this.center_id = this.centers[0].id
      })
    // this.setStatus()
  },
  watch: {
    center_id: function (value) {
      console.log(value)
      this.setStatus()
    }
  },
  methods: {
    sendData () {
      this.$showConfirm('データ送信確認', 'データを送信します。よろしいですか？')
        .then(() => {
          this.output()
            .then(
              res => {
                if (res.result) {
                  this.$showMessage('送信完了しました。')
                } else {
                  this.$showError(res.message)
                }
                this.setStatus()
              }
            )
        })
    },
    output () {
      return fetch('data/output', {
        method: 'POST',
        data: {
          center_id: this.center_id,
          syukka_date: this.output_date
        }
      })
    },
    download (fileType) {
      fetch('data/download-file', {
        method: 'POST',
        data: {
          center_id: this.center_id,
          output_date: this.output_date,
          file_type: fileType
        },
        blob: true
      }).then(
        data => {
          const downloadData = new Blob([data], { type: 'text/csv' })
          const filename = this.downloadStatus[fileType].filename

          if (window.navigator.msSaveBlob) {
            window.navigator.msSaveBlob(downloadData, filename) // IE用
          } else {
            const downloadUrl = (window.URL || window.webkitURL).createObjectURL(downloadData)
            const link = document.createElement('a')
            link.href = downloadUrl
            link.download = filename
            link.click();
            (window.URL || window.webkitURL).revokeObjectURL(downloadUrl)
          }
        }
      )
    },
    setStatus () {
      fetch('data/jisseki-file-status', {
        data: {
          center_id: this.center_id,
          output_date: this.output_date
        }
      }).then(data => {
        this.downloadStatus = data.status
      })
    }
  },
  computed: {
    maxOutputDate () {
      return moment(new Date()).format('YYYY-MM-DD')
    },
    minOutputDate () {
      return moment(new Date()).add(-1, 'day').format('YYYY-MM-DD')
    }
  }
}
</script>

<template>
  <tr>
    <td>
      <span v-if="!isEdit" v-text="row.no"></span>
      <div v-else class="form-group">
        <input type="text"
               ref="input_no"
               v-model.number="form.no"
               data-vv-as="店舗番号"
               v-validate="'required|numeric|max:3'"
               name="form[no]"
               class="form-control">
        <p class="text-danger" v-show="errors.has('form[no]')">{{ errors.first('form[no]') }}</p>
      </div>
    </td>
    <td>
      <span v-if="!isEdit" v-text="row.name"></span>
      <div v-else class="form-group">
        <input type="text"
               v-model="form.name"
               data-vv-as="店舗名"
               v-validate="'required'"
               name="form[name]"
               class="form-control">
        <p class="text-danger" v-show="errors.has('form[name]')">{{ errors.first('form[name]') }}</p>
      </div>
    </td>
    <td>
      <span v-if="!isEdit" v-text="row.short_name"></span>
      <div v-else class="form-group">
        <input type="text"
               v-model="form.short_name"
               name="form[short_name]"
               class="form-control">
      </div>
    </td>
    <td>
      <span v-if="!isEdit" v-text="soukoName"></span>
      <div v-else class="form-group">
        <select class="form-control" v-model="form.yokomochi_location_cd">
          <option :value="null"></option>
          <optgroup v-for="(group, index) in soukoLocations"
                    :label="group.center.name"
                    :key="index"
          >
            <option v-for="souko in group.soukos" :value="souko.cd" :key="souko.cd">{{ souko.name }}</option>
          </optgroup>
        </select>
      </div>
    </td>
    <td>
      <span v-if="!isEdit" v-text="vendorName"></span>
      <div v-else class="form-group">
        <select class="form-control" v-model="form.yokomochi_vendor_cd">
          <option :value="null"></option>
          <option v-for="vendor in vendors" :value="vendor.cd" :key="vendor.cd">{{ vendor.cd }}:{{ vendor.name }}
          </option>
        </select>
      </div>
    </td>
    <td>
      <span v-if="!isEdit" v-text="row.order_no"></span>
      <div v-else class="form-group">
        <input type="text"
               v-model.number="form.order_no"
               data-vv-as="表示順"
               v-validate="'required|numeric'"
               name="form[order_no]"
               class="form-control">
        <p class="text-danger" v-show="errors.has('form[order_no]')">{{ errors.first('form[order_no]') }}</p>
      </div>
    </td>
    <td class="buttons">
      <template v-if="!isEdit">
        <button class="btn btn-sm btn-success" @click="$emit('changeMode', true)"><i class="fa fa-pencil"></i> 編集
        </button>
        <button class="btn btn-sm btn-danger" @click="remove"><i class="fa fa-trash"></i> 削除</button>
      </template>
      <template v-else>
        <button class="btn btn-sm btn-default" @click="$emit('changeMode', false)">キャンセル</button>
        <button class="btn btn-sm btn-info" @click="submit"><i class="fa fa-save"></i>&nbsp;保存</button>
      </template>
    </td>
  </tr>
</template>

<script>
export default {
  name: 'TenpoRow',
  props: {
    row: Object,
    isEdit: Boolean,
    locations: Array,
    vendors: Array,
    centers: Array
  },
  data () {
    return {
      form: {
        no: '',
        name: '',
        short_name: '',
        yokomochi_location_cd: null,
        yokomochi_vendor_cd: null,
        order_no: ''
      }
      // isEdit: false
    }
  },
  mounted () {
  },
  watch: {
    isEdit: function (newValue) {
      if (newValue) {
        this.setForm()
      }
    }
  },
  methods: {
    submit () {
      this.$validator.validateAll().then((result) => {
        if (result) {
          this.$emit('submit', Object.assign({}, this.row, this.form))
        }
      })
    },
    remove () {
      this.$emit('remove')
    },
    setForm () {
      this.form.no = this.row.no
      this.form.name = this.row.name
      this.form.short_name = this.row.short_name
      this.form.yokomochi_location_cd = this.row.yokomochi_location_cd
      this.form.yokomochi_vendor_cd = this.row.yokomochi_vendor_cd
      this.form.order_no = this.row.order_no
    },
    clearForm () {
      this.form.no = ''
      this.form.name = ''
      this.form.short_name = ''
      this.form.yokomochi_location_cd = null
      this.form.yokomochi_vendor_cd = null
      this.form.order_no = ''
    }
  },
  computed: {
    soukoLocations () {
      // センターIDで倉庫をグループ化
      const groupedSoukos = this.locations
        .filter(location => location.type === 1)
        .reduce((acc, value) => {
          (acc[String(value.center_id)] = acc[String(value.center_id)] || []).push(value)
          return acc
        }, {})
      // 整形して返す
      const retArr = []
      for (const [key, value] of Object.entries(groupedSoukos)) {
        retArr.push({
          center: this.centers.find(center => center.id === parseInt(key)),
          soukos: value
        })
      }
      return retArr
    },
    soukoName () {
      const location = this.locations.find(l => l.cd === this.row.yokomochi_location_cd)
      return location ? location.name : ''
    },
    vendorName () {
      const vendor = this.vendors.find(v => v.cd === this.row.yokomochi_vendor_cd)
      return vendor ? vendor.cd + ':' + vendor.name : ''
    }
  }
}
</script>

<style scoped>
.buttons .btn {
  margin-left: 0.2em;
  margin-right: 0.2em;
}
</style>

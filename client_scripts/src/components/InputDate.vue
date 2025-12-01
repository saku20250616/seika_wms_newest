<template>
  <div class="input-group date" ref="date" :style="myStyle">
    <input type="text"
           ref="input"
           class="form-control"
           :class="myClass"
           :disabled="disabled"
           :value="value"
           :tabIndex="tabindex"
           readonly
           @input="update($event.target.value)"
           @keydown.enter.prevent="$emit('keydown', $event)">
    <span v-if="icon" class="input-group-addon"><i class="glyphicon glyphicon-calendar"></i></span>
  </div>
</template>
<style>
.date [readonly].form-control {
  background-color: transparent;
}

.date [readonly][disabled].form-control {
  background-color: #e9ecef;
}

.datepicker.dropdown-menu {
  font-size: 20px;
  z-index: 1050;
}

.datepicker table tr td, .datepicker table tr th {
  width: 38px;
  height: 38px;
}
</style>
<script>
import $ from 'jquery'

export default {
  props: {
    value: [String, Date],
    icon: {
      type: Boolean,
      default: false
    },
    allowEmpty: {
      type: Boolean,
      default: true
    },
    minDate: {
      type: [String, Date]
    },
    maxDate: {
      type: [String, Date]
    },
    disabled: {
      type: Boolean,
      default: false
    },
    myStyle: {
      type: [String, Object],
      default: ''
    },
    myClass: {
      type: String,
      default: ''
    },
    tabindex: {
      type: Number,
      default: 0
    }
  },
  data () {
    return {
      target: null
    }
  },
  mounted () {
    const target = this.icon ? this.$refs.date : this.$refs.input
    this.target = $(target)

    //            this.$nextTick(() => {
    this.target.datepicker({
      language: 'ja',
      autoclose: true,
      format: 'yyyy/mm/dd',
      clearBtn: this.allowEmpty,
      startDate: this.minDate,
      endDate: this.maxDate
      // zIndexOffset: 1050
    }).on('changeDate', (e) => {
      this.update(e.format('yyyy/mm/dd'))
    })
    //            });
  },
  methods: {
    update (value) {
      this.$emit('input', value)
    }
  },
  watch: {
    minDate: function (newMinDate) {
      this.target.datepicker('setStartDate', newMinDate)
    },
    endDate: function (newEndDate) {
      this.target.datepicker('setEndDate', newEndDate)
    },
    value: function (newValue) {
      this.target.datepicker('setDate', newValue)
    }
  }
}
</script>

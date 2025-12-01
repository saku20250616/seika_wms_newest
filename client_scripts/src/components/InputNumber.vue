<template>
    <div class="v--input-number">
        <input ref="input" type="text" :value="value" :class="currentClass" @focus="open" @blur="close"
               :disabled="disabled" :readonly="true">
        <div ref="panel" v-if="show" class="v-keyboard" @mouseover="mouseover" @mouseout="mouseout" :style="style">
            <div class="v-keyboard-header text-right">
                <button type="button" class="close" @click="_close"><i class="fa fa-times"></i></button>
            </div>
            <div class="clearfix py-2">
                <input type="text" :disabled="true" :value="input" class="form-control form-control-lg">
            </div>
            <keyboard v-model="input" @input="changed" :layouts="'789{削除:backspace}|456{消去:clear}|123{確定:enter}|0'"
                      @enter="enter" @clear="clear" :maxlength="4"></keyboard>
        </div>
    </div>
</template>

<style>
    .v-keyboard {
        /*position: absolute;*/
        right: 0;
        bottom: 0;
        /*width: 300px;*/
        font-size: 25px;
        z-index: 1050;
        width: 300px;
        height: 370px;
        padding: 0 5px 5px 5px;
        background-color: white;
        box-shadow: 5px 5px 5px rgba(102, 68, 0, 0.5);
        border: 1px solid #eee;
    }

    .v-keyboard .vue-keyboard-row {
        text-align: left;
        padding: 2px;
    }

    .v-keyboard .vue-keyboard-key {
        padding: 8px 14px;
    }

    .v-keyboard-header {
        padding: 5px 0;
    }

    .v--input-number .form-control[readonly] {
        background-color: white;
    }

    .v--input-number .form-control[readonly]:disabled {
        background-color: #e9ecef;
    }

    .v--input-number .form-control[readonly].active {
        background-color: aliceblue;
    }

    .v--input-number .vue-keyboard-key.char {
        width: 55px;
    }

    .v--input-number .vue-keyboard-key.action {
        width: 100px;
    }
</style>

<script>
import keyboard from 'vue-keyboard'
import { Bus } from '@/lib/Bus'

export default {
  components: { keyboard },
  props: {
    value: {
      type: [String, Number]
    },
    myClass: {
      type: [Object, String],
      default: 'form-control'
    },
    disabled: {
      type: Boolean,
      default: false
    },
    position: {
      type: [String, Object],
      default: 'absolute'
    }
  },
  data () {
    return {
      input: '',
      show: false,
      hover: false
    }
  },
  watch: {
    value: function (newValue) {
      if (newValue === null) {
        this.input = ''
      } else {
        this.input = newValue.toString()
      }
    }
  },
  created () {
  },
  mounted () {
    this.input = this.value !== null ? this.value.toString() : ''
    Bus.$on('open-input-keyboard', this.closeHandler)
  },
  destroyed () {
    Bus.$off('open-input-keyboard', this.closeHandler)
  },
  methods: {
    closeHandler (target) {
      if (target !== this.$refs.input) {
        this.show = false
      }
    },
    changed (value) {
      this.$emit('input', value)
    },
    enter () {
      this.hover = false
      this.$emit('input-number-enter')
      this.close()
    },
    clear (keyboard) {
      keyboard.value = ''
    },
    open () {
      this.show = true
      Bus.$emit('open-input-keyboard', this.$refs.input)
    },
    close () {
      if (!this.hover) {
        // setTimeout(() => {
        this._close()
        // }, 200)
      }
    },
    _close () {
      this.show = false
      this.$emit('close-input-keyboard')
    },
    mouseover () {
      this.hover = true
    },
    mouseout () {
      this.hover = false
      // this.$nextTick(() => {
      //     this.$refs.input.focus();
      // })
    }
  },
  computed: {
    style () {
      if (typeof this.position === 'object') {
        return this.position
      } else if (this.position === 'absolute') {
        return {
          position: 'absolute'
        }
      } else /* if (this.position === 'fixed') */ {
        return {
          position: 'fixed',
          top: '30%',
          left: '25%',
          'font-size': '32px'
        }
      }
    },
    currentClass () {
      return Object.assign(this.myClass, { active: this.show })
    }
  }
}
</script>

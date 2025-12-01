<template>
    <div class="input-suggest">
        <div class="form-group" :class="{'has-error': value.name !== productName }">
            <input type="text"
                   ref="input"
                   v-model="productName"
                   :disabled="disabled"
                   :class="className"
                   :maxlength="maxlength"
                   :tabIndex="tabindex"
                   autocomplete="off"
                   ime-mode="disabled"
                   @input="update"
                   @keydown.down="down"
                   @keydown.up="up"
                   @keydown.enter.prevent="hit"
                   @keydown.esc="clear"
                   @blur="blur">
            <i class="fa fa-spinner fa-spin" style="position:absolute;top:10px;right:5px" v-if="loading"></i>
        </div>
    </div>
</template>

<style scoped>
    .input-suggest {
        margin: 0;
        padding: 0;
        width: 100%;
        height:34px;
        /*position: relative;*/
        overflow: visible;
    }

    .input-suggest .form-control {
        margin: 0;
        width: 100%;
    }

    .input-suggest > .form-group {
        position: relative;
        margin:0;
        padding:0;
    }

    .input-suggest .variable {
        width: auto;
        margin-left: 64px;
    }

    .input-suggest ul {
        position: absolute;
        /*position: fixed;*/
        list-style-type: none;
        z-index: 20;
        padding: 0;
        overflow-x: hidden;
        overflow-y: auto;
        max-height: 240px;
        min-width: 250px;
    }

    .input-suggest > ul > li > .cd {
        margin-right: 1em;
    }

    .input-suggest > ul > li {
        text-align: left;
        display: block;
        margin: 0;
        padding: 3px 8px;
        height: auto;
        /*height: 30px;*/
        /*line-height: 30px;*/
        background-color: #ffffff;
        border-left: 1px solid #eeeeee;
        border-right: 1px solid #eeeeee;
        border-bottom: 1px solid #eeeeee;
        white-space: nowrap;
    }

    .input-suggest ul li:first-child {
        border-top: 1px solid #eeeeee;
    }

    .input-suggest ul li.active {
        background-color: #3aa373;
        color: white;
    }

</style>

<script>
import { debounce } from 'lodash'
import fetch from '@/lib/fetch'
import { Bus } from '@/lib/Bus'

export default {
  props: {
    maxlength: {
      type: Number,
      default: 100
    },
    value: Object,
    disabled: {
      type: Boolean,
      default: false
    },
    className: {
      type: [Object, String],
      default: 'form-control'
    },
    tabindex: {
      type: Number,
      default: 0
    }
  },
  data () {
    return {
      productName: '',
      suggests: [],
      currentIndex: -1,
      loading: false,
      limit: 99
    }
  },
  created () {
    this.productName = this.value.name
  },
  watch: {
    value: function (newValue) {
      this.productName = newValue.name
    }
  },
  methods: {
    clear () {
      this.loading = false
      Bus.$emit('hide-product-suggest')
    },
    update (event) {
      this.updateList(event.target.value, this)
    },
    updateList: debounce((value, vm) => {
      if (value.length >= 2) {
        vm.loading = true

        fetch('products/lookup', { data: { q: value }, element: null })
          .then(
            res => {
              if (vm.$refs.input === document.activeElement) {
                const payload = {
                  suggests: res.products.slice(0, 200),
                  el: vm.$refs.input,
                  target: vm
                }

                Bus.$emit('show-product-suggest', payload)
              }
              vm.loading = false
            },
            err => {
              vm.clear()
              console.log(err)
            }
          )
      } else {
        vm.clear()
      }
    }, 250),
    up () {
      Bus.$emit('up-product-suggest')
    },
    down () {
      Bus.$emit('down-product-suggest')
    },
    hit () {
      // if (this.currentIndex > -1) {
      //   let product = this.suggests[this.currentIndex]
      //   this.$emit('input', product)
      //   this.clear()
      // } else {
      //   if (this.$refs.input === document.activeElement) {
      //     this.$emit('keydown', event)
      //   }
      // }
      Bus.$emit('hit-product-suggest')
    },
    blur () {
      if (this.value.name !== this.productName) {
        this.productName = this.value.name
      }
      // this.$emit('blur', event)
      // this.clear()
      Bus.$emit('hide-product-suggest')
    },
    setProduct (product) {
      this.$emit('input', product)
    }
  }
}

</script>

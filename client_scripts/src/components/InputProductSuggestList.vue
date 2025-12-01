<template>
    <ul v-if="suggests.length > 0" ref="ul">
        <li v-for="(item, index) in suggests"
            :key="item.id"
            :class="activeClass(index)"
            ref="li"
            @mousedown="hit"
            @mouseover="setActive(index)">
            <span class="cd">{{item.cd}}</span><span class="name">{{item.name}}</span>
        </li>
    </ul>
</template>

<script>
import { Bus } from '@/lib/Bus'

export default {
  data () {
    return {
      target: null,
      currentIndex: 0,
      suggests: []
    }
  },
  mounted () {
    Bus.$on('show-product-suggest', event => {
      this.suggests = event.suggests
      this.target = event.target
      this.$nextTick(() => {
        this.setPosition(event.el)
      })
    })

    Bus.$on('up-product-suggest', () => {
      this.up()
    })

    Bus.$on('down-product-suggest', () => {
      this.down()
    })

    Bus.$on('hide-product-suggest', () => {
      this.clear()
    })

    Bus.$on('hit-product-suggest', () => {
      this.hit()
    })
  },
  methods: {
    setPosition (el) {
      const rect = el.getBoundingClientRect()
      if (this.$refs.ul) {
        this.$refs.ul.style.left = (rect.left + window.pageXOffset) + 'px'
        this.$refs.ul.style.top = (rect.top + window.pageYOffset + el.clientHeight) + 'px'
      }
    },
    clear () {
      this.suggests = []
      this.target = null
      this.currentIndex = 0
    },
    setActive (index) {
      this.currentIndex = index
    },
    activeClass (index) {
      return {
        active: this.currentIndex === index
      }
    },
    up () {
      if (this.currentIndex > 0) {
        this.currentIndex--
      }
      this.scrollItems()
    },
    down () {
      if (this.currentIndex < this.suggests.length - 1) {
        this.currentIndex++
      }
      this.scrollItems()
    },
    hit (event) {
      if (this.currentIndex > -1 && this.suggests.length > 0) {
        const product = this.suggests[this.currentIndex]
        this.target.setProduct(product)
        //                    this.productName = product.name;
        //           this.$emit('input', product)

        this.clear()
      } else {
        if (this.$refs.input === document.activeElement) {
          this.$emit('keydown', event)
        }
      }
    },
    blur (event) {
      if (this.value.name !== this.productName) {
        this.productName = this.value.name
      }
      this.$emit('blur', event)
      this.clear()
    },
    scrollItems () {
      const height = this.$refs.ul.clientHeight
      const scrollTop = this.$refs.ul.scrollTop
      const scrollHeight = this.$refs.ul.scrollHeight
      const currentItem = this.$refs.li[this.currentIndex]
      const offset = 0
      const bottom = scrollTop + height - (currentItem.clientHeight + offset)

      // カレント要素が表示領域下部より下の場合
      if (currentItem.offsetTop > bottom) {
        let top = this.$refs.ul.scrollTop + currentItem.clientHeight + 1
        top = top > scrollHeight ? scrollHeight : top
        this.$refs.ul.scrollTop = top
      } else if (currentItem.offsetTop < scrollTop) {
        let top = this.$refs.ul.scrollTop - (currentItem.clientHeight + 1)
        top = top < 0 ? 0 : top
        this.$refs.ul.scrollTop = top
      }
    }
  }
}
</script>

<style scoped>
    ul {
        position: absolute;
        /*position: fixed;*/
        list-style-type: none;
        z-index: 20;
        padding: 0;
        overflow-x: hidden;
        overflow-y: auto;
        max-height: 240px;
        min-width: 250px;
        border:1px solid gray;
    }

    ul > li > .cd {
        margin-right: 1em;
    }

    ul > li {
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

    ul li:first-child {
        border-top: 1px solid #eeeeee;
    }

    ul li.active {
        background-color: #3aa373;
        color: white;
    }
</style>

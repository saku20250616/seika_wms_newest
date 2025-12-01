<template>
    <section v-if="value">
        <div class="origins-modal-wrapper" @click="close"></div>
        <div class="origins-modal" ref="panel" @mouseover="onMouseover" @mouseout="onMouseout">
            <div class="tab">
                <a class="close-btn pull-right" @click="close"><i class="fa fa-close"></i></a>
                <span :class="{current: ja_flg}"><a @click="changeMode(true, $event)">国&emsp;内</a></span>
                <span :class="{current: !ja_flg}"><a @click="changeMode(false, $event)">海&emsp;外</a></span>
            </div>
            <dl v-for="area in originAreas" v-show="area.ja_flg===ja_flg" :key="area.id">
                <dt>{{area.name}}</dt>
                <dd>
                    <a v-for="origin in area.origins"
                       :key="origin.id"
                       class="anchor"
                       :class="{ item: true, selected: origin.id===currentOriginId}"
                       @click.prevent="select(origin.id)">{{origin.name | short}}</a>
                </dd>
            </dl>
            <div class="text-center"><a class="anchor" @click.prevent="select(null)">未選択</a></div>
        </div>
    </section>
</template>

<script>
export default {
  props: {
    value: {
      type: Boolean,
      default: false
    },
    originAreas: {
      type: Array,
      default: () => ([])
    },
    currentOriginId: {
      type: Number,
      default: null
    }
  },

  data () {
    return {
      ja_flg: true,
      hover: false
    }
  },

  methods: {
    select (originId) {
      this.$emit('select', { origin_id: originId })
    },
    changeMode (flag, event) {
      this.ja_flg = flag
      event.stopPropagation()
    },
    onMouseover () {
      this.hover = true
    },
    onMouseout () {
      this.hover = false
    },
    close () {
      this.$emit('input', false)
    }
  },
  filters: {
    short (name) {
      return name.replace(/産$/, '')
    }
  }
}
</script>

<style scoped>
    .origins-modal-wrapper {
        position: fixed;
        top:0;
        left:0;
        bottom:0;
        right:0;
        z-index: 20;
        background-color: #000000;
        opacity: 0.1;
    }
    .origins-modal {
        padding: 10px;
        border: 1px solid #cccccc;
        background-color: #f3f3f3;
        box-shadow: 5px 5px 10px rgba(0, 0, 0, 0.4);
        box-sizing: border-box;
        position: fixed;
        top: 50%;
        left: 50%;
        width: 560px;
        margin-left: -280px;
        margin-top: -198px;
        z-index:21;
    }

    .origins-modal .tab:after {
        display: block;
        content: "";
        clear: both;
    }

    .origins-modal dl {
        display: table;
        /*border:1px solid #666666;*/
        margin: 5px 0;
    }

    .origins-modal dt {
        display: table-cell;
        width: 6em;
        background-color: #cccccc;
        font-weight: bold;
        padding: 2px;
        vertical-align: middle;
    }

    .origins-modal dd {
        display: table-cell;
        padding: 2px;
        white-space: normal;
        word-break: normal;
    }

    .origins-modal dd a {
        margin-right: 0.5em;
        display: inline-block;
    }

    .anchor {
        color: blue;
        text-decoration: underline;
        cursor: pointer;
    }

    .origins-modal .tab a:hover,
    .origins-modal dd a:hover {
        cursor: pointer;
    }

    .tab span {
        margin: 0;
        padding: 0;
    }

    .tab span:first-child {
        border-right: 1px solid #999;
    }

    .tab span.current {
        font-weight: bold;
        background-color: #eee;
        font-size:12pt;
    }

    .tab span a {
        padding: 0.3em;
    }

    .selected {
        font-weight: bold;
        background-color: yellow;
    }
</style>

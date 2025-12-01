const path = require('path')
const webpack = require('webpack')

module.exports = {
  outputDir: path.resolve(__dirname, '../webroot/dist'),
  assetsDir: 'static',
  filenameHashing: false,
  pages: {
    'hacchu-nyuryoku': 'src/pages/01_Hacchu/HacchuNyuryoku/app.js',
    'hacchu-rireki': 'src/pages/01_Hacchu/HacchuRireki/app.js',
    'refax-nyuryoku1': 'src/pages/02_Nyuka/RefaxNyuryoku1/app.js',
    'refax-nyuryoku2': 'src/pages/02_Nyuka/RefaxNyuryoku2/app.js',
    'nyuka-kenpin': 'src/pages/02_Nyuka/NyukaKenpin/app.js',
    'rift-syukka-shizi': 'src/pages/03_Syukka/RiftSyukkaShizi/app.js',
    'buyer-syukka-shizi': 'src/pages/03_Syukka/BuyerSyukkaShizi/app.js',
    'syuhinhyo-maruhyo': 'src/pages/03_Syukka/SyuhinhyoMaruhyo/app.js',
    'furiwake-data': 'src/pages/03_Syukka/FuriwakeData/app.js',
    'ichiba-kenpin': 'src/pages/03_Syukka/IchibaKenpin/app.js',
    'tana-jisseki-nyuryoku': 'src/pages/04_Zaiko/TanaJissekiNyuryoku/app2.js',
    'zaiko-chousei-nyuryoku': 'src/pages/04_Zaiko/ZaikoChouseiNyuryoku/app.js',
    'idou-nyuryoku': 'src/pages/05_Idou/IdouNyuryoku/app.js',
    'idou-kensyu': 'src/pages/05_Idou/IdouKensyu/app.js',
    nouhinsho1: 'src/pages/06_Keihi/Nouhinsho1/app.js',
    nouhinsho2: 'src/pages/06_Keihi/Nouhinsho2/app.js',
    'csv-data': 'src/pages/07_Settei/CsvData/app.js',
    vendors: 'src/pages/07_Settei/Vendors/app.js',
    tenpo: 'src/pages/07_Settei/Tenpo/app.js',
    'data-soushin': 'src/pages/08_Data/DataSoushin/app.js',
    honbu: 'src/pages/20_MobileHonbu/app.js',
    ichiba: 'src/pages/30_MobileIchiba/app.js',
    'nidashihyo-print': 'src/pages/99_Print/NidashihyoPrint/app.js',
    'buyer-syukka-shizi2021': 'src/pages/03_Syukka/BuyerSyukkaShizi_202111/app.js',
    'kaitsuke-shizi': 'src/pages/11_Ichiba/KaitsukeShiziShohin/app.js',
    'mochiage-shizi': 'src/pages/11_Ichiba/MochiageShiziShohin/app.js',
  },
  configureWebpack: {
    externals: {
      jquery: 'jQuery',
      BASE_URL: 'BASE_URL'
    },
    plugins: [
      new webpack.ProvidePlugin({
        $: 'jquery',
        jQuery: 'jquery'
      }),
      new webpack.ProvidePlugin({
        Vue: ['vue/dist/vue.esm.js', 'default']
      }),
      new webpack.ProvidePlugin({
        moment: 'moment',
        fetch: [path.resolve(__dirname, 'src/lib/fetch.js'), 'default']
      }),
      new webpack.IgnorePlugin({
        resourceRegExp: /^\.\/locale$/,
        contextRegExp: /moment$/
      })
    ],
    resolve: {
      alias: {
        '@': path.resolve(__dirname, 'src')
      }
    }
    // settings: {
    //   'import/resolver': webpack
    // }
  },
  css: {
    loaderOptions: {
      scss: {
        additionalData: '@import "~@/assets/sass/style.scss";'
      }
    }
  }
}

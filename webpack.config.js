// const CommonsChunkPlugin = require('webpack/lib/optimize/CommonsChunkPlugin')

// const UglifyJSPlugin = require('uglifyjs-webpack-plugin')

const webpack = require('webpack')
const VueLoaderPlugin = require('vue-loader/lib/plugin')
// const MiniCssExtractPlugin = require('mini-css-extract-plugin')

module.exports = {
  mode: 'production',
  entry: {
    // 'vendor': [
    //   'vue',
    //   'moment',
    //   'superagent',
    //   'vee-validate',
    //   'vue-easy-toast',
    //   'vodal',
    //   './scripts/lib/fetch',
    //   './scripts/components/InputOrigin',
    //   './scripts/components/InputDate',
    //   './scripts/components/InputList',
    //   './scripts/lib/mixin/ModalMixin',
    //   './scripts/lib/modal',
    //   './scripts/lib/mixin/SpinnerMixin',
    //   './scripts/lib/mixin/ToastMixin',
    //   './scripts/components/ZaikoSearch',
    //   './scripts/lib/utils',
    //   './scripts/lib/plugins/MyApp',
    //   './scripts/lib/mixin/AdjustHeightMixin'
    // ],
    'Hacchu/input': './scripts/Hacchu/input.js',
    'Hacchu/app': './scripts/Hacchu/app.js',
    'NyukaYotei/input': './scripts/NyukaYotei/input.js',
    'NyukaYotei/app1': './scripts/NyukaYotei/app1.js',
    'NyukaYotei/app2': './scripts/NyukaYotei/app2.js',
    'Nyuka/kenpin-list': './scripts/Nyuka/kenpin-list.js',
    'Nyuka/nyuka_kenpin': './scripts/Nyuka/nyuka-kenpin.js',
    'Tanas/input': './scripts/Tanas/input.js',
    'Tanas/app': './scripts/Tanas/app.js',
    'Nyuka/kenpin': './scripts/Nyuka/kenpin.js',
    'Syukka/app1': './scripts/Syukka/app1.js',
    'Syukka/app2': './scripts/Syukka/app2.js',
    'Syukka/app3': './scripts/Syukka/app3.js',
    'Syukka/app4': './scripts/Syukka/app4.js',
    'StockAdjust/app': './scripts/StockAdjust/app.js',
    'Idou/app1': './scripts/Idou/app1.js',
    'Idou/app2': './scripts/Idou/app2.js',
    'Syukka/collect': './scripts/Syukka/collect.js',
    'Syukka/collect2': './scripts/Syukka/collect2.js',
    'Nouhin/app1': './scripts/Nouhin/app1.js',
    'Nouhin/app2': './scripts/Nouhin/app2.js',
    'Vendors/manage': './scripts/Vendors/manage',
    'Furiwake/app': './scripts/Furiwake/app.js',
    'KeppinFuriwake/app': './scripts/KeppinFuriwake/app.js',
    'KaitsukeShizi/app': './scripts/KaitsukeShizi/app.js',
    'Furiwake/buyer_form': './scripts/BuyerSyukkaShizi/app.js',
    'HacchuData/app': './scripts/HacchuData/app.js',
    'NyukaYoteiData/app': './scripts/NyukaYoteiData/app.js',
    'Data/app': './scripts/Data/app.js',
    'Data/send-form': './scripts/Data/send-form.js',
    'Mobile/ichiba': './scripts/Mobile/Ichiba/app.js',
    'Mobile/honbu': './scripts/Mobile/Honbu/app.js',
    'Menu/menu': './scripts/Menu/menu.js',
    'IchibaKenpin/app': './scripts/IchibaKenpin/app.js',
    'Tenpo/app': './scripts/Tenpo/app.js'
  },
  output: {
    path: `${__dirname}/webroot/js`,
    filename: '[name].bundle.js'
  },
  plugins: [
    new webpack.ProvidePlugin(
      {
        $: 'jquery',
        jQuery: 'jquery'
      }
    ),
    // new CommonsChunkPlugin({
    //   name: 'vendor',
    //   filename: 'vendor.js',
    //   minChunks: Infinity
    // }),
    // new UglifyJSPlugin(),
    // new webpack.DefinePlugin({
    //   'process.env': {
    //     NODE_ENV: '"production"'
    //   }
    // })
    new VueLoaderPlugin()
  ],
  module: {
    // loaders: [
    //   {
    //     test: /\.vue$/,
    //     loader: 'vue'
    //   },
    //   {
    //     test: /\.js$/,
    //     loader: 'babel',
    //     exclude: /node_modules/,
    //     query: {
    //       cacheDirectory: true,
    //       presets: ['es2015', 'stage-3']
    //     }
    //   },
    //   {
    //     test: /\.css$/,
    //     loaders: ['style', 'css?modules']
    //   }
    // ]
    rules: [
      {
        test: /\.vue$/,
        use: [
          {
            loader: 'vue-loader'
          }
        ]
      },
      {
        test: /\.js$/,
        exclude: /node_modules/,
        use: [
          {
            loader: 'babel-loader',
            options: {
              'presets': [
                [
                  '@babel/preset-env',
                  {
                    "targets": {
                      "node": true
                    }
                  }
                ]
              ]
            }
          }
        ]
      },
      {
        test: /\.scss$/,
        use: [
          'vue-style-loader',
          'css-loader',
          {
            loader: 'sass-loader'
          }
        ]
      },
      {
        test: /\.css$/,
        use: [
          // process.env.NODE_ENV !== 'production'
          //   ? 'vue-style-loader' : MiniCssExtractPlugin.loader,
          'vue-style-loader',
          'css-loader'
        ]
      }
    ]
  },
  // babel: {
  //   presets: ['es2015', 'stage-3']
  // },
  optimization: {
    splitChunks: {
      name: 'vendor',
      chunks: 'initial'
    }
  },
  resolve: {
    extensions: ['.js', '.vue'],
    alias: {
      'vue$': 'vue/dist/vue.common.js'
    }
  },
  externals: {
    jquery: 'jQuery'
  }
}

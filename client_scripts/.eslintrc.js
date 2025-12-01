module.exports = {
  root: true,
  env: {
    node: true,
    jquery: true
  },
  extends: [
    'plugin:vue/essential',
    '@vue/standard'
  ],
  globals: {
    Vue: true,
    fetch: true,
    $: true,
    moment: true
  },
  parserOptions: {
    parser: 'babel-eslint'
  },
  rules: {
    'no-console': process.env.NODE_ENV === 'production' ? 'warn' : 'off',
    'no-debugger': process.env.NODE_ENV === 'production' ? 'warn' : 'off'
  }
  // plugins: ["import"],
  // settings: {
  //   "import/resolver": {
  //     webpack: {
  //       config: "vue.config.js",
  //     },
  //   },
  // },
}

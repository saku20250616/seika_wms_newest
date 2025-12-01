webpackJsonp([0],{

/***/ 0:
/***/ function(module, exports, __webpack_require__) {

	'use strict';

	var _vue = __webpack_require__(1);

	var _vue2 = _interopRequireDefault(_vue);

	var _moment = __webpack_require__(3);

	var _moment2 = _interopRequireDefault(_moment);

	var _vuejsDatepicker = __webpack_require__(114);

	var _vuejsDatepicker2 = _interopRequireDefault(_vuejsDatepicker);

	var _fetch = __webpack_require__(115);

	var _fetch2 = _interopRequireDefault(_fetch);

	var _Hacchu = __webpack_require__(124);

	var _Hacchu2 = _interopRequireDefault(_Hacchu);

	function _interopRequireDefault(obj) { return obj && obj.__esModule ? obj : { default: obj }; }

	_moment2.default.locale('ja'); /**
	                                * Created by soda on 2017/01/11.
	                                */


	var vm = new _vue2.default({
	    el: '#HacchuForm',
	    data: {
	        show: false,
	        vendor_cd: '',
	        nyuka_yotei_date: (0, _moment2.default)().add(1, 'd').format('YYYY/MM/DD'),
	        hacchu: {},
	        vendors: [],
	        centers: [],
	        origins: []
	    },
	    components: {
	        Datepicker: _vuejsDatepicker2.default
	    },
	    methods: {
	        createNewRow: function createNewRow() {
	            var _this2 = this;

	            var row = this.hacchu.createRow();
	            row.center_id = this.hacchu.rows.length ? this.hacchu.rows[this.hacchu.rows.length - 1].center_id : this.centers[0].id;
	            row.row_no = this.hacchu.rows.length + 1;

	            this.hacchu.addRow(row);

	            var _this = this;
	            setTimeout(function () {
	                console.log(_this2.$refs.centerId);
	                _this2.$refs.centerId[_this2.hacchu.rows.length - 1].focus();
	            }, 200);
	        },
	        removeRow: function removeRow(idx) {
	            if (confirm(idx + 1 + '\u884C\u76EE\u3092\u524A\u9664\u3057\u307E\u3059\u304C\u3088\u308D\u3057\u3044\u3067\u3059\u304B\uFF1F')) {
	                this.hacchu.removeRow(idx);
	            }
	        },
	        dump: function dump() {
	            var _this3 = this;

	            var today = (0, _moment2.default)().format('YYYY-MM-DD');

	            // 各行レコードに仕入先CD、発注日、入荷予定日の値をセット
	            this.hacchu.rows.forEach(function (row) {
	                row.vendor_cd = _this3.vendor_cd;
	                row.hacchu_date = today;
	                row.nyuka_yotei_date = _this3.nyuka_yotei_date;
	            });
	            console.log(JSON.stringify(this.hacchu.rows));
	        },
	        changeProductCd: function changeProductCd(row, index) {
	            var _this4 = this;

	            if (row.product_cd.length == 6) {
	                // row.product_name = getProductName(row.product_cd);
	                // this.$refs.irisuu[index].focus();
	                row.lock = true;
	                (0, _fetch2.default)('products/lookup', { cd: row.product_cd }).then(function (res) {
	                    if (res.body.products.length) {
	                        var p = res.body.products[0];
	                        row.product_name = p.name;
	                        row.irisuu = p.irisuu;

	                        _this4.$refs.origin[index].focus();
	                    } else {
	                        row.product_name = null;
	                        row.irisuu = null;
	                    }
	                    row.lock = undefined;
	                }).catch(function () {
	                    row.lock = undefined;
	                });
	            }
	        },
	        onSubmit: function onSubmit() {}
	    }
	});

	$(function () {
	    function initialize(data) {
	        vm.hacchu = new _Hacchu2.default(data.hacchu);
	        vm.vendors = data.vendors;
	        vm.centers = data.centers;
	        vm.origins = data.origins;
	        vm.show = true;

	        vm.createNewRow();

	        //        showLoading(false);
	    }

	    //showLoading(true);

	    // JSONデータ読み込み
	    // $.ajax({
	    //     url: BASE_URL + 'hacchu/add',
	    //     dataType: 'json',
	    //     type: 'GET'

	    //    GetData('hacchu/input').done(initialize);

	    // request
	    //     .get(BASE_URL+'hacchu/input')
	    //     .set('Accept', 'application/json')
	    //     .set('X-Requested-With', 'XMLHttpRequest')
	    //     .end((err, res) => {
	    //         initialize(res.body);
	    //     });

	    // 初期コンポーネントデータ取得
	    (0, _fetch2.default)('hacchu/input').then(function (res) {
	        return initialize(res.body);
	    });
	});

/***/ },

/***/ 115:
/***/ function(module, exports, __webpack_require__) {

	'use strict';

	Object.defineProperty(exports, "__esModule", {
	    value: true
	});
	exports.default = fetch;

	var _superagent = __webpack_require__(116);

	var _superagent2 = _interopRequireDefault(_superagent);

	function _interopRequireDefault(obj) { return obj && obj.__esModule ? obj : { default: obj }; }

	function fetch(api) {
	    var params = arguments.length > 1 && arguments[1] !== undefined ? arguments[1] : {};

	    return new Promise(function (resolve, reject) {
	        _superagent2.default.get(BASE_URL + api).query(params).set('Accept', 'application/json').set('X-Requested-With', 'XMLHttpRequest').end(function (err, res) {
	            if (res.statusCode === 200) {
	                resolve(res);
	            } else {
	                reject(err);
	            }
	        });
	    });
	}

/***/ },

/***/ 124:
/***/ function(module, exports, __webpack_require__) {

	'use strict';

	Object.defineProperty(exports, "__esModule", {
	    value: true
	});

	var _createClass = function () { function defineProperties(target, props) { for (var i = 0; i < props.length; i++) { var descriptor = props[i]; descriptor.enumerable = descriptor.enumerable || false; descriptor.configurable = true; if ("value" in descriptor) descriptor.writable = true; Object.defineProperty(target, descriptor.key, descriptor); } } return function (Constructor, protoProps, staticProps) { if (protoProps) defineProperties(Constructor.prototype, protoProps); if (staticProps) defineProperties(Constructor, staticProps); return Constructor; }; }();

	var _HacchuRow = __webpack_require__(125);

	var _HacchuRow2 = _interopRequireDefault(_HacchuRow);

	function _interopRequireDefault(obj) { return obj && obj.__esModule ? obj : { default: obj }; }

	function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

	/**
	 * 発注クラス
	 */
	var Hacchu = function () {
	    function Hacchu(obj) {
	        _classCallCheck(this, Hacchu);

	        this.id = obj.id || null;
	        this.hacchu_date = obj.hacchu_date || null;
	        this.vendor_id = obj.vendor_id || null;
	        this.hacchu_no = obj.hacchu_no;
	        this.nyuka_date = obj.nyuka_date || null;
	        this.rows = [];
	    }

	    _createClass(Hacchu, [{
	        key: 'createRow',
	        value: function createRow() {
	            var obj = arguments.length > 0 && arguments[0] !== undefined ? arguments[0] : {};

	            return new _HacchuRow2.default(obj);
	        }
	    }, {
	        key: 'addRow',
	        value: function addRow(row) {
	            this.rows.push(row);
	        }
	    }, {
	        key: 'removeRow',
	        value: function removeRow(idx) {
	            if (idx >= 0 && this.rows.length > idx) {
	                this.rows.splice(idx, 1);
	            }
	        }
	    }, {
	        key: 'clearRows',
	        value: function clearRows() {
	            this.rows.splice(0, this.rows.length);
	        }
	    }]);

	    return Hacchu;
	}();

	exports.default = Hacchu;

/***/ },

/***/ 125:
/***/ function(module, exports) {

	'use strict';

	Object.defineProperty(exports, "__esModule", {
	    value: true
	});

	function _classCallCheck(instance, Constructor) { if (!(instance instanceof Constructor)) { throw new TypeError("Cannot call a class as a function"); } }

	/**
	 * Created by soda on 2017/01/16.
	 */

	/**
	 * 発注明細行クラス
	 */
	var HacchuRow = function HacchuRow(obj) {
	    _classCallCheck(this, HacchuRow);

	    this.id = obj.id || null;
	    this.hacchu_id = obj.hacchu_id || null;
	    this.hacchu_date = obj.hacchu_date || null;
	    this.nyuka_yotei_date = obj.nyuka_date || null, this.hacchu_no = obj.hacchu_no || '';
	    this.row_no = obj.row_no || '';
	    this.product_cd = obj.product_cd || null;
	    this.product_name = obj.product_name || '';
	    this.center_id = obj.center_id || null;
	    this.vendor_cd = obj.vendor_cd | null, this.origin_id = obj.origin_id || null;
	    this.irisuu = obj.irisuu || '';
	    this.genryo_flg = obj.genryo_flg || 0;
	    this.delivery_flg = obj.delivery_flg || 0;
	    this.quantity = obj.quantity || null;
	};

	exports.default = HacchuRow;

/***/ }

});
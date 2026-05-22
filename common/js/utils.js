(function($){


	/* 20250805 */
	window.addEvent = function(){
		$('.btn').on('click', function(){
			console.log('.btn clicked');
		});
	};


/*--------------------------------------------------------------

	2016/5/2
	
--------------------------------------------------------------*/	

/*--------------------------------------------------------------

	PROP

--------------------------------------------------------------*/	
var stageW,stageH,pageW,pageH;
var isAndroid = false;
var isDebug = false;
var thisDevice;
var stageW = 0, stageH = 0, pageW = 0, pageH = 0;
window.stageH = 0;
window.pageH = 0;


/*--------------------------------------------------------------

	utils_init

--------------------------------------------------------------*/	
window.onload = function(){
	setTimeout(barScrollOut, 100);
};
function utils_init(){
	thisDevice = getOS();
	
	if(thisDevice == "ios"){
		$("body").addClass("ios");
		window.onorientationchange = tilt;
	}else if(thisDevice == "android"){
		$("body").addClass("android");
		isAndroid = true;
		window.onresize = tilt;
		//Android Firefoxのフォーカス消し
		$('a').focus(function(){this.blur();});
	}
}
function tilt(){
	var orientation = window.orientation;
	if(orientation == 0){
		$("body").addClass("portrait");
		$("body").removeClass("landscape");
	}else{
		$("body").addClass("landscape");
		$("body").removeClass("portrait");
	}
}
function barScrollOut() {
	//ブラウザアドレスバー・検索窓非表示
	if(window.pageYOffset == 0) window.scrollTo(0,1);
}

/*--------------------------------------------------------------

	EVENT

--------------------------------------------------------------*/
function addEvent() {
  if (typeof scrollToAnchorPosition === 'function') {
    scrollToAnchorPosition();
  }

  if (typeof thisResize === 'function') {
    thisResize();
  }

  if (typeof onScroll === 'function') {
    onScroll();
  }

  // window resize に thisResize をバインド
  $(window).on('resize', function () {
    if (typeof thisResize === 'function') {
      thisResize();
    }
  });

  // window scroll に onScroll をバインド
  $(window).on('scroll', function () {
    if (typeof onScroll === 'function') {
      onScroll();
    }
  });
}


/*--------------------------------------------------------------

	SIZE CHECK

--------------------------------------------------------------*/
var device = "PC";
var isPC = false;
var isSP = false;
var isTablet = false;
var isMobile = false;
var spW = 736;//iphone6
var tabW = 960;

function viewSizeCheck(){
	var _device;
	isPC = false;
	isSP = false;
	isTablet = false;
	
	if(tabW < stageW){
		_device = "PC";
		isPC = true;
	}else{
		if(spW < stageW){
			_device = "TABLET";
			isTablet = true;
		}else{
			_device = "SP";
			isSP = true;
		}
	}
	
	if(_device != device){
		device = _device;
		switch (device){
			case "PC":
				restartPC();
				isMobile = false;
			break;
			case "TABLET":
				if(!isMobile) restartMobile();
				restartTablet();
				isMobile = true;
			break;
			case "SP":
				if(!isMobile) restartMobile();
				restartSP();
				isMobile = true;
			break;
		}
		changeDeviceCallBackFunkCall();
	}
}

function restartPC(){
	//trace("restartPC");
}
function restartSP(){
	//trace("restartSP");
}
function restartTablet(){
	//trace("restartTablet");
}
function restartMobile(){
	//trace("restartMobile");
}
/*--------------------------------------------------------------

	一度だけ実行

--------------------------------------------------------------*/
var initAtOnceFunk = [];
function initAtOnce(funk){
	if(jQuery.inArray(funk, initAtOnceFunk) != -1) return;
	initAtOnceFunk.push(funk);
	if(funk != null) this[funk]();
}

/*--------------------------------------------------------------

	SCROLL Callback

--------------------------------------------------------------*/
var scrollCallBackFunk = [];
function addScrollEvent(funk){
	
	if(jQuery.inArray(funk, scrollCallBackFunk) != -1) return;
	scrollCallBackFunk.push(funk);
}
function scrollCallBackFunkCall(){
	var len = scrollCallBackFunk.length;

	for(var i=0;i<len;i++){
			var funk = scrollCallBackFunk[i];
			if(funk != null) this[funk]();
		}
}
function removeScrollEvent(funk){
	var len = scrollCallBackFunk.length;
	var arr = [];
	for(var i=0;i<len;i++){
			var funkname = scrollCallBackFunk[i];
			if(funk != funkname) arr.push(funkname);
		}
	scrollCallBackFunk = arr;
}
/*--------------------------------------------------------------

	RESIZE Callback

--------------------------------------------------------------*/
var resizeCallBackFunk = [];
function addResizeEvent(funk){
	
	if(jQuery.inArray(funk, resizeCallBackFunk) != -1) return;
	resizeCallBackFunk.push(funk);
}
function resizeCallBackFunkCall(){
	var len = resizeCallBackFunk.length;
	
	for(var i=0;i<len;i++){
			var funk = resizeCallBackFunk[i];
			if(funk != null) this[funk]();
		}
}
function removeResizeEvent(funk){
	var len = resizeCallBackFunk.length;
	var arr = [];
	for(var i=0;i<len;i++){
			var funkname = resizeCallBackFunk[i];
			if(funk != funkname) arr.push(funkname);
		}
	resizeCallBackFunk = arr;
}
/*--------------------------------------------------------------

	RESIZE COMPLETE Callback

--------------------------------------------------------------*/
var resizeCompleteCallBackFunk = [];
function addResizeCompleteEvent(funk){
	
	if(jQuery.inArray(funk, resizeCompleteCallBackFunk) != -1) return;
	resizeCompleteCallBackFunk.push(funk);
}
function resizeCompleteCallBackFunkCall(){
	var len = resizeCompleteCallBackFunk.length;
	
	for(var i=0;i<len;i++){
			var funk = resizeCompleteCallBackFunk[i];
			if(funk != null) this[funk]();
		}
}
function removeResizeCompleteEvent(funk){
	var len = resizeCompleteCallBackFunk.length;
	var arr = [];
	for(var i=0;i<len;i++){
			var funkname = resizeCompleteCallBackFunk[i];
			if(funk != funkname) arr.push(funkname);
		}
	resizeCompleteCallBackFunk = arr;
}
/*--------------------------------------------------------------

	デバイス変更 Callback

--------------------------------------------------------------*/
var changeDeviceCallBackFunk = [];
function addChangeDeviceEvent(funk){
	if(jQuery.inArray(funk, changeDeviceCallBackFunk) != -1) return;
	
	changeDeviceCallBackFunk.push(funk);
}
function changeDeviceCallBackFunkCall(){
	//trace("length "+changeDeviceCallBackFunk.length);
	var len = changeDeviceCallBackFunk.length;
	
	for(var i=0;i<len;i++){
		var funk = changeDeviceCallBackFunk[i];
		//trace("changeDivice func: "+funk);
		if(funk != null) this[funk]();
	}
}
function removeChangeDeviceEvent(funk){
	var len = changeDeviceCallBackFunk.length;
	var arr = [];
	for(var i=0;i<len;i++){
			var funkname = changeDeviceCallBackFunk[i];
			if(funk != funkname) arr.push(funkname);
		}
	changeDeviceCallBackFunk = arr;
}
/*--------------------------------------------------------------

	RECT RATIO KEEPER
	
	addRectKeeper(
		container,		//	要素　$('.hoge')
		orgW,			//	元の幅		400
		orgH,			//	元の高さ	300
		maxW,			//	最大横幅	0（未設定の場合は0）
		maxH			//	最大縦幅	0（未設定の場合は0）
		isAutoHeightPC	,	//　PC時にheightをautoにするか？ true/false
		isAutoHeightTab,	//　PC時にheightをautoにするか？ true/false
		isAutoHeightSP,	//　PC時にheightをautoにするか？ true/false
		callback,	//		
	)
	
--------------------------------------------------------------*/
var rectKeepList = [];
function addRectKeeper(container,orgW,orgH,maxW,maxH,isAutoHeightPC,isAutoHeightTab,isAutoHeightSP,callback){
	
	var ratio = orgH/orgW;
	var rectObj = {
		'container':container,
		'isAutoHeightPC':isAutoHeightPC,
		'isAutoHeightTab':isAutoHeightTab,
		'isAutoHeightSP':isAutoHeightSP,
		'orgW':orgW,
		'orgH':orgH,
		'maxW':maxW,
		'maxH':maxH,
		'ratio':ratio,
		'callback':callback
		};
	
	rectKeepList.push(rectObj);
	resizeRectKeeper();
}
function resizeRectKeeper(){
	var len = rectKeepList.length;
	
	for(var i=0;i<len;i++){
		var obj = rectKeepList[i];
		var container = obj.container;
		var isAutoHeightPC = obj.isAutoHeightPC;
		var isAutoHeightTab = obj.isAutoHeightTab;
		var isAutoHeightSP = obj.isAutoHeightSP;
		var orgW = obj.orgW;
		var orgH = obj.orgH;
		var maxW = obj.maxW;
		var maxH = obj.maxH;
		var ratio = obj.ratio;
		var callback = obj.callback;
		
		//var w = (stageW < maxW) ? stageW : maxW;
		//var h = (isSP) ? 'auto' : w*ratio;
		
		var w = stageW;
		if(maxW != 0) w = (stageW < maxW) ? stageW : maxW;
		
		var h = (maxH != 0) ? maxH : w*ratio;
		
		if(isAutoHeightPC && isPC) h = 'auto';
		if(isAutoHeightTab && isTablet) h = 'auto';
		if(isAutoHeightSP && isSP) h = 'auto';
		
		container.css({
			'width':w,
			'height':h
			});
		
		
		if(callback != null) this[callback]();
		
	}//	for
}
function removeRectKeeper(container){
	var len = rectKeepList.length;
	var arr = [];
	for(var i=0;i<len;i++){
			var obj = rectKeepList[i];
			if(container != obj.container){
				arr.push(obj);
			}
		}
	rectKeepList = arr;
}

/*--------------------------------------------------------------

	SCROLL

--------------------------------------------------------------*/
(function($){
  var scTopPos;

  function onScroll(){
    // 正確に window のスクロール位置を取得
    window.scTopPos = $(window).scrollTop();

    // 存在確認してから呼び出す
    if (typeof scrollCallBackFunkCall === 'function') {
      scrollCallBackFunkCall();
    }
  }

  // グローバルに公開する必要があるなら
  window.onScroll = onScroll;
})(jQuery);

/*--------------------------------------------------------------

	RESIZE

--------------------------------------------------------------*/
function thisResize(){
	var _pageSizeArray = ___getPageSize();
	pageW = _pageSizeArray[0];
	window.pageH = _pageSizeArray[1];
	/* pageH = _pageSizeArray[1]; */
	window.stageW = _pageSizeArray[2];
	/* stageH = _pageSizeArray[3]; */
	window.stageH = _pageSizeArray[3];

	viewSizeCheck();
	resizeCallBackFunkCall();
	checkResizeComplete();
	resizeRectKeeper();
}
/*--------------------------------------------------------------

	RESIZE COMPLETE

--------------------------------------------------------------*/
var checkResizeTimer;
function checkResizeComplete(){
	clearInterval(checkResizeTimer);
	checkResizeTimer = setInterval( checkResizeTimerComp,100);
	
	//resizeCompleteCallBackFunkCall();
}
function checkResizeTimerComp(){
	clearInterval(checkResizeTimer);
	resizeCompleteCallBackFunkCall();
}
/*--------------------------------------------------------------

	画面サイズ取得

--------------------------------------------------------------*/
function ___getPageSize() {
	var xScroll, yScroll;
	if (window.innerHeight && window.scrollMaxY) {	
		xScroll = window.innerWidth + window.scrollMaxX;
		yScroll = window.innerHeight + window.scrollMaxY;
	} else if (document.body.scrollHeight > document.body.offsetHeight){ // all but Explorer Mac
		xScroll = document.body.scrollWidth;
		yScroll = document.body.scrollHeight;
	} else { // Explorer Mac...would also work in Explorer 6 Strict, Mozilla and Safari
		xScroll = document.body.offsetWidth;
		yScroll = document.body.offsetHeight;
	}
	var windowWidth, windowHeight;
	if (self.innerHeight) {	// all except Explorer
		if(document.documentElement.clientWidth){
			windowWidth = document.documentElement.clientWidth; 
		} else {
			windowWidth = self.innerWidth;
		}
		windowHeight = self.innerHeight;
	} else if (document.documentElement && document.documentElement.clientHeight) { // Explorer 6 Strict Mode
		windowWidth = document.documentElement.clientWidth;
		windowHeight = document.documentElement.clientHeight;
	} else if (document.body) { // other Explorers
		windowWidth = document.body.clientWidth;
		windowHeight = document.body.clientHeight;
	}	
	// for small pages with total height less then height of the viewport
	if(yScroll < windowHeight){
		pageHeight = windowHeight;
	} else { 
		pageHeight = yScroll;
	}
	// for small pages with total width less then width of the viewport
	if(xScroll < windowWidth){	
		pageWidth = xScroll;		
	} else {
		pageWidth = windowWidth;
	}
	arrayPageSize = new Array(pageWidth,pageHeight,windowWidth,windowHeight);
	return arrayPageSize;
};


/*--------------------------------------------------------------

	SMOOTH SCROLL

--------------------------------------------------------------*/
(function($){
  function addEvent(){
    scrollToAnchorPosition();
    thisResize();
    onScroll();

    $(window).on('resize', function(){
      thisResize();
    });
    $(window).on('scroll', function(){
      onScroll();
    });
  }

  function scrollToAnchorPosition(){
    // 競合回避のため一旦アンバインドしてから再バインド
    $(document).off('click.__smooth');
    $(document).on('click.__smooth', 'a[href*="#"]', function(e){
      if (
        location.pathname.replace(/^\//, '') === this.pathname.replace(/^\//, '') &&
        location.hostname === this.hostname
      ) {
        let target = $(this.hash);
        if (target.length) {
          let offH = typeof isPC !== 'undefined' && isPC ? 40 : 0;
          let targetOffset = target.offset().top - offH;
          if (typeof isMobile !== 'undefined' && isMobile) {
            targetOffset -= 40;
          }

          $('html, body').stop().animate({ scrollTop: targetOffset }, {
            duration: 500,
            easing: 'easeOutExpo'
          });

          e.preventDefault();
        }
      }
    });
  }

  // 関数をグローバルに公開する場合
  window.addEvent = addEvent;
})(jQuery); // ← ここがポイントです！

/*--------------------------------------------------------------

	PAGETOP

--------------------------------------------------------------*/
var isPagetop = false;
/* 20250807 */
function setPagetop(){
  if (typeof window.setPagetop === 'function') {
    return window.setPagetop();
  }
  // フォールバック（万一 window.setPagetop が未定義の場合）
  var $btn = $('#btn_pagetop a');
  if (!$btn.length) return;
  var scTopPos = $(window).scrollTop();
  var _stageH = (typeof window.stageH !== 'undefined' && window.stageH) ? window.stageH : (window.innerHeight || $(window).height());
  var pos = (typeof isMobile !== 'undefined' && isMobile) ? _stageH - 115 : _stageH - 165;
  $btn.css({'top': pos, 'display': 'block'});
  if (scTopPos > 50) {
    if (!isPagetop) showPagetop();
  } else {
    if (isPagetop) hidePagetop();
  }
}

function showPagetop(){
  isPagetop = true;
  console.log('showPagetop() 実行');

  $('#btn_pagetop a').stop(true, true).css({
    'opacity': 0,
    'right': '-300px',
    'display': 'block' // ← 念のため明示
  }).animate({
    'opacity': 1,
    'right': '10px'
  }, {
    duration: 300,
    easing: 'swing',
    complete: function(){
      console.log('showPagetop() 完了');
    }
  });
}

function hidePagetop(){
  isPagetop = false;
  $('#btn_pagetop a').stop().css({
    'opacity':1,
    'right':10
  }).animate({
    'opacity':1,
    'right':-300
  }, {
    duration: 300,
    easing: 'linear',
    complete: function(){
      console.log('hidePagetop 完了');
    }
  });
}


/*--------------------------------------------------------------

	ROLLOVER

--------------------------------------------------------------*/

window.setPagetop = function() {
  const $btn = $('#btn_pagetop a');
  if (!$btn.length) return;

  const isMobileView = typeof window.isMobile !== 'undefined' && window.isMobile;
  const viewHeight = (typeof window.stageH !== 'undefined' && window.stageH) ? window.stageH : (window.innerHeight || $(window).height());
  const topPos = isMobileView ? viewHeight - 115 : viewHeight - 165;
  $btn.css({'top': topPos, 'display': 'block'});

  const scTopPos = $(window).scrollTop();
  if (scTopPos > 50) {
    if (!window.isPagetop) showPagetop();
  } else {
    if (window.isPagetop) hidePagetop();
  }
};

function showPagetop() {
  window.isPagetop = true;
  $('#btn_pagetop a').stop().css({'opacity': 0, 'right': -300}).animate({
    'opacity': 1,
    'right': 10
  }, 300);
}

function hidePagetop() {
  window.isPagetop = false;
  $('#btn_pagetop a').stop().css({'opacity': 1, 'right': 10}).animate({
    'opacity': 1,
    'right': -300
  }, 300);
}

function thisRollover() {
	if(document.getElementsByTagName) {
		var images = document.getElementsByTagName("img");
		var imgObj = new Image();

		for(var i=0; i < images.length; i++) {
			
			if(images[i].getAttribute("src")){
				if(images[i].getAttribute("src").match("_off")) {
				
					images[i].onmouseover = function() {
						this.setAttribute("src", this.getAttribute("src").replace("_off", "_on"));
					}
					images[i].onmouseup = function() {
						this.setAttribute("src", this.getAttribute("src").replace("_on", "_off"));
					}
					images[i].onmouseout = function() {
						this.setAttribute("src", this.getAttribute("src").replace("_on", "_off"));
					}
					imgObj.src = images[i].getAttribute("src").replace("_off", "_on");
				}
			}
		}
	}
}

if(window.addEventListener) {
	window.addEventListener("load", thisRollover, false);
}else if(window.attachEvent) {
	window.attachEvent("onload", thisRollover);
}
/*--------------------------------------------------------------

	ブラウザ

--------------------------------------------------------------*/
var getOS = function(){
    var ua = window.navigator.userAgent.toLowerCase();
    var ver = window.navigator.appVersion.toLowerCase();
    var name = 'unknown';

    if (ua.indexOf("win") != -1){
       name = 'win';
    }else if(ua.indexOf('mac') != -1){
        name = 'mac';
    }else if (ua.indexOf('ios') != -1){
        name = 'ios';
    }else if (ua.indexOf('android') != -1){
        name = 'android';
    }else {
        name = 'other';
    }
    return name;
};

var getBrowser = function(){
    var ua = window.navigator.userAgent.toLowerCase();
    var ver = window.navigator.appVersion.toLowerCase();
    var name = 'unknown';

    if (ua.indexOf("msie") != -1){
        if (ver.indexOf("msie 6.") != -1){
            name = 'ie6';
        }else if (ver.indexOf("msie 7.") != -1){
            name = 'ie7';
        }else if (ver.indexOf("msie 8.") != -1){
            name = 'ie8';
        }else if (ver.indexOf("msie 9.") != -1){
            name = 'ie9';
        }else if (ver.indexOf("msie 10.") != -1){
            name = 'ie10';
        }else{
            name = 'ie';
        }
    }else if(ua.indexOf('trident/7') != -1){
        name = 'ie11';
    }else if (ua.indexOf('chrome') != -1){
        name = 'chrome';
    }else if (ua.indexOf('safari') != -1){
        name = 'safari';
    }else if (ua.indexOf('opera') != -1){
        name = 'opera';
    }else if (ua.indexOf('firefox') != -1){
        name = 'firefox';
    }
    return name;
};
var getiOSVer = function(){
	var ua = navigator.userAgent;
	var ver = 'unknown';
	if(/iPhone/.test(ua)) {
	    ua.match(/iPhone OS (\w+){1,3}/g);
	    var osv=(RegExp.$1.replace(/_/g, '')+'00').slice(0,3);
	    if(osv >= 900) {
	       ver = 9;
	    } else {
	       ver = 8;
	    }
	}else if(/iPad/.test(ua)) {
	    ua.match(/CPU OS (\w+){1,3}/g);
	    var osv=(RegExp.$1.replace(/_/g, '')+'00').slice(0,3);
	    if(osv >= 900) {
	       ver = 9;
	    } else {
	       ver = 8;
	    }
	}
    return ver;
};
/*--------------------------------------------------------------
	IMAGE LOADED
	imageloaded( 読み込む画像 , コールバック関数名 , プリローダー関数名 )
	例）
	imageloaded($('img'),"imageloadedComplete","imageloadedProgress");
--------------------------------------------------------------*/	
function imageloaded(obj,callback,progress,arg){
	var maxN = obj.length;
	var count = 0;
	
	obj.each(function(){
		var _$img = $('<img>');
		_$img.load(function(){
			count++;
			if(progress != null) eval(progress+"("+count+","+maxN+")");
			if(count == maxN) {
				if(callback != null) parent[callback](arg);
			}		
		}).attr('src',$(this).attr('src'));
	});
		
}
/*--------------------------------------------------------------

	計算/その他

--------------------------------------------------------------*/
function getComparison(b,c,d){
	return (b*c)/d;
}

function getResizeHeight(originalWidth,originalHeight,nowWidth){
	return (nowWidth*originalHeight)/originalWidth;
}

/*--------------------------------------------------------------

	日付けフォーマット

--------------------------------------------------------------*/
var formatDate = function (date, format) {
	var weektabl = new Array("日","月","火","水","木","金","土");
	var week = weektabl[(new Date(date)).getDay()];

	if (!format) format = 'YYYY-MM-DD hh:mm:ss.SSS';
	format = format.replace(/YYYY/g, date.getFullYear());
	format = format.replace(/MM/g, ('0' + (date.getMonth() + 1)).slice(-2));
	format = format.replace(/DD/g, ('0' + date.getDate()).slice(-2));
	format = format.replace(/hh/g, ('0' + date.getHours()).slice(-2));
	format = format.replace(/mm/g, ('0' + date.getMinutes()).slice(-2));
	format = format.replace(/ss/g, ('0' + date.getSeconds()).slice(-2));
	format = format.replace(/W/g, (week));


	if (format.match(/S/g)) {
		var milliSeconds = ('00' + date.getMilliseconds()).slice(-3);
		var length = format.match(/S/g).length;
	for (var i = 0; i < length; i++) format = format.replace(/S/, milliSeconds.substring(i, i + 1));
	}
	return format;
};
/*
 * jQuery hashchange event - v1.3 - 7/21/2010
 * http://benalman.com/projects/jquery-hashchange-plugin/
 * 
 * Copyright (c) 2010 "Cowboy" Ben Alman
 * Dual licensed under the MIT and GPL licenses.
 * http://benalman.com/about/license/
 */
(function($,e,b){var c="hashchange",h=document,f,g=$.event.special,i=h.documentMode,d="on"+c in e&&(i===b||i>7);function a(j){j=j||location.href;return"#"+j.replace(/^[^#]*#?(.*)$/,"$1")}$.fn[c]=function(j){return j?this.bind(c,j):this.trigger(c)};$.fn[c].delay=50;g[c]=$.extend(g[c],{setup:function(){if(d){return false}$(f.start)},teardown:function(){if(d){return false}$(f.stop)}});f=(function(){var j={},p,m=a(),k=function(q){return q},l=k,o=k;j.start=function(){p||n()};j.stop=function(){p&&clearTimeout(p);p=b};function n(){var r=a(),q=o(m);if(r!==m){l(m=r,q);$(e).trigger(c)}else{if(q!==m){location.href=location.href.replace(/#.*/,"")+q}}p=setTimeout(n,$.fn[c].delay)}$.browser.msie&&!d&&(function(){var q,r;j.start=function(){if(!q){r=$.fn[c].src;r=r&&r+a();q=$('<iframe tabindex="-1" title="empty"/>').hide().one("load",function(){r||l(a());n()}).attr("src",r||"javascript:0").insertAfter("body")[0].contentWindow;h.onpropertychange=function(){try{if(event.propertyName==="title"){q.document.title=h.title}}catch(s){}}}};j.stop=k;o=function(){return a(q.location.href)};l=function(v,s){var u=q.document,t=$.fn[c].domain;if(v!==s){u.title=h.title;u.open();t&&u.write('<script>document.domain="'+t+'"<\/script>');u.close();q.location.hash=v}}})();return j})()})(jQuery,this);

/* 20250805 */
	window.addScrollEvent = function(){
		const nav = document.querySelector('.header_nav');
		if (!nav) return;

		window.addEventListener('scroll', function () {
			if (window.scrollY > 100) {
				nav.classList.add('scrolled');
			} else {
				nav.classList.remove('scrolled');
			}
		});
	};

	function addResizeEvent(callback) {
		if (typeof callback === 'function') {
			window.addEventListener('resize', callback);
		}
	}

	function addResizeEvent(callbackName){
    const callback = window[callbackName];
    if (typeof callback === "function") {
        window.addEventListener("resize", callback);
    } else {
        console.warn(`addResizeEvent: ${callbackName} is not defined or not a function`);
    }
}

function addResizeEvent(funcName) {
    if (typeof window[funcName] === "function") {
        window.addEventListener("resize", window[funcName]);
    } else {
        console.warn(`Function ${funcName} is not defined on window.`);
    }
}

window.addResizeEvent = function(funcName) {
  const callback = window[funcName];
  if (typeof callback === "function") {
    window.addEventListener("resize", callback);
  } else {
    console.warn(`addResizeEvent: ${funcName} is not defined or not a function`);
  }
};

window.addChangeDeviceEvent = function(callbackName){
  // 仮のイベント登録（実装が未定の場合は空でOK）
  console.log("addChangeDeviceEvent called with:", callbackName);
};

console.log('utils.js loaded');
console.log('scrollToAnchorPosition() was called');
console.log('thisResize() was called');
console.log('onScroll() was called');

})(jQuery);

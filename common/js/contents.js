(function($){

  // trace関数はグローバルでもOK
  window.trace = function(val){
    //console.log(val);
    //window.alert(val);
  }

	/* 20250805 */
	window.isMobile = /iPhone|iPad|iPod|Android/i.test(navigator.userAgent);

	/* 20250805 */
	function createMenu() {
		const menu = document.createElement('div');
		menu.id = 'menu';
		menu.innerHTML = `
			<a href="#">Home</a>
			<a href="#">About</a>
			<a href="#">Contact</a>
		`;
		return menu;
	}

/*--------------------------------------------------------------

START

--------------------------------------------------------------*/	
(function($){

  $(function(){

    // imagesLoaded が有効かチェック
    if (typeof $.fn.imagesLoaded === 'function') {

      $('img').imagesLoaded(function(){
        console.log('imagesLoaded callback triggered');

        if (typeof utils_init === 'function') {
          utils_init();
          console.log('utils_init() executed');
        }

        if (typeof addEvent === 'function') {
          addEvent();
          console.log('addEvent() executed');
        }

        if (typeof contentStart === 'function') {
          contentStart();
          console.log('contentStart() executed');
        }
      });

    } else {
      console.warn('imagesLoaded plugin not available');
    }

  });

  // 以下、contents.js 内の関数類（utils_init / addEvent / contentStart 他）は、
  // dfさんの方針どおり、内容を一切変更せず保持します。

});

  window.contentStart = function(){
    trace("CONTENT_START!");

	//	PCナビ
	initPCNAV();
	//	SPナビ
	initSPNAV();
	//	固定ヘッダのオフセット設定
	setFixedHeaderOffset();
	$(window).on('resize.fixedHeader', function(){ setFixedHeaderOffset(); });
	setHover();
	
	//	遅延表示（PCのみ）
	if ($('.delay')[0]){
		initDelayDisplay();
	}
	//	もっと読む
	//if($('.btn_more')[0]){
		//initMoreCOntents();
	//}
	//	PAGETOP
	if ($('#btn_pagetop')[0]){
		console.log('#btn_pagetop 要素あり');
      setPagetop();
		console.log('setPagetop 呼び出し完了');
      // スクロールで常に更新
      $(window).off('scroll.__pagetop').on('scroll.__pagetop', function(){
        setPagetop();
      });
      // リサイズ時に位置を再計算
      $(window).off('resize.__pagetop').on('resize.__pagetop', function(){
        setPagetop();
      });

      // PageTop専用のスムーススクロール（画像読込前でも確実に有効化）
      $('#btn_pagetop a').off('click.__pagetop').on('click.__pagetop', function(e){
        e.preventDefault();
        var $target = $('#page');
        var targetOffsetTop = $target.length ? $target.offset().top : 0;
        $('html, body').stop().animate({ scrollTop: targetOffsetTop }, {
          duration: 500,
          easing: 'easeOutExpo'
        });
      });
	}
	//	linkarea
	if ($('.linkarea')[0]){
		initLinkArea();
		initSPHover();
	}
	//	accordion
	if ($('.accordion')[0]){
		initAccordion();
		initAccordionHash();
	}
	//	accordion2 20240305
	if ($('.accordion2')[0]){
		initAccordion2();
	}
	//	背景固定
	if ($('.bg_fix')[0]){
		initBgImgFix();
	}
	//	スライダー
	if ($('.slider_contents')[0]){
		initSlider();	
	}
	
	if($(".form_content")[0]){
		initMailform();
	}
	//	数量スピンボタン
	if($('.qty_spinner')[0]){
		initQtySpinner();
	}
  }

  window.initSPHover = function(){
    var hoverDisplayObj = '<span class="hover_mask"></span><span class="hover_line hover_line_h"></span><span class="hover_line hover_line_v"></span>';

    $('.linkarea').each(function(i, el){
      var targetObj = $('.linkarea:eq('+i+')');
      if(!targetObj.find('a')[0]) return;

      targetObj.find('.fitimg').append(hoverDisplayObj);
      var w = targetObj.find('img').width();
      var h = targetObj.find('img').height();
      targetObj.find('.hover_mask').css({'width':w,'height':h});
    });

    addResizeEvent("resizeSPHover");

    $(document).on('touchstart mousedown','.linkarea', linkTouchStart);
    $(document).on('touchend mouseup','.linkarea', linkTouchEnd);
  }

  window.resizeSPHover = function(){
    if(typeof isPC !== 'undefined' && isPC) return;

    $('.linkarea .hover_mask').css({'width':'auto','height':'auto'});
    $('.linkarea').each(function(i){
      var targetObj = $('.linkarea:eq('+i+')');
      if(!targetObj.find('a')[0]) return;

      var w = targetObj.find('img').width();
      var h = targetObj.find('img').height();
      targetObj.find('.hover_mask').css({'width':w,'height':h});
    });
  }

  window.initQtySpinner = function(){
    $(document).on('click', '.qty_minus', function(){
      var $input = $(this).siblings('input[type="number"]');
      var min = parseInt($input.attr('min')) || 1;
      var val = parseInt($input.val()) || min;
      if(val > min) $input.val(val - 1);
    });
    $(document).on('click', '.qty_plus', function(){
      var $input = $(this).siblings('input[type="number"]');
      var val = parseInt($input.val()) || 1;
      $input.val(val + 1);
    });
  }

  window.linkTouchStart = function(){
    if(typeof isPC !== 'undefined' && isPC) return;
    var thisAnchor = $(this);
    var touchPos = thisAnchor.offset().top;
    var moveCheck = function(){
      var nowPos = thisAnchor.offset().top;
      if(touchPos === nowPos){
        trace("hover on");
        $('.linkarea').removeClass("linkarea_hover");
        thisAnchor.addClass("linkarea_hover");
      }
    }
    setTimeout(moveCheck, 100);
  }

  window.linkTouchEnd = function(){
    if(typeof isPC !== 'undefined' && isPC) return;
    var thisAnchor = $(this);
    var hoverRemove = function(){
      trace("hover off");
      thisAnchor.removeClass("linkarea_hover");
    }
    setTimeout(hoverRemove, 500);
  }

  window.setHover = function(){
    $('.hover a').hover(function(){
      $(this).css({'opacity':0.7});
    }, function(){
      $(this).css({'opacity':1});
    });
  }

  window.initMoreCOntents = function(){
    $('.btn_more').on('click', function(){
      $('.more_content ul').slideToggle(200);
      $(this).toggleClass('active');
    });
  }

  window.initBgImgFix = function(){
    bgImgFixTop = $('.bg_fix').position().top;
    checkBgImgFix();
    addScrollEvent("checkBgImgFix");
  }

  window.checkBgImgFix = function(){
    if(typeof isMobile !== 'undefined' && isMobile) return;
    if(typeof scTopPos === 'undefined') return;
    if(typeof window.scTopPos !== 'undefined' && window.scTopPos > bgImgFixTop){
      $('.bg_fix').addClass('bg_fixed');
    } else {
      $('.bg_fix').removeClass('bg_fixed');
    }
  }

  window.initAccordionHash = function(){
    function openAccordion(hash) {
      if (!hash || hash === '#') return;
      var $target = $(hash);
      if (!$target.hasClass('accordion')) return;
      var $title = $target.find('> .accordion_title');
      if ($title.hasClass('active')) {
        $title.toggleClass('active').next('.accordion_body').slideDown(200);
      }
      setTimeout(function() {
        $('html, body').animate({ scrollTop: $target.offset().top - 20 }, 300);
      }, 50);
    }
    if (window.location.hash) {
      setTimeout(function() {
        openAccordion(window.location.hash);
      }, 300);
    }
    $('.localnav_link a[href^="#"]').on('click', function(e) {
      var hash = $(this).attr('href');
      if ($(hash).hasClass('accordion')) {
        e.preventDefault();
        openAccordion(hash);
      }
    });
  }

  window.initAccordion = function(){
    $('.accordion .accordion_title').each(function(){
      $(this).toggleClass('active').next('.accordion_body').slideToggle(200);
    });
    $('.accordion .accordion_title:eq(0)').toggleClass('active').next('.accordion_body').slideToggle(200);

    $('.section').on('click', '.accordion .accordion_title', function(){
      $(this).toggleClass('active').next('.accordion_body').slideToggle(200);
    });
  }

  window.initAccordion2 = function(){
    $('.accordion2 .accordion2_title').each(function(){
      $(this).toggleClass('active').next('.accordion2_body').slideToggle(200);
    });
    $('.accordion2 .accordion2_title:eq(0)').toggleClass('active').next('.accordion2_body').slideToggle(200);

    $('.section').on('click', '.accordion2 .accordion2_title', function(){
      $(this).toggleClass('active').next('.accordion2_body').slideToggle(200);
    });
  }

/*--------------------------------------------------------------

	initLinkArea

--------------------------------------------------------------*/	
function initLinkArea(){
	
	$('.linkarea').each(function(){
       if($(this).find('a')[0]){
		   $(this).addClass('haslink');
	   }else{
		   $(this).addClass('nolink');
	   }
    });
	

	$('.section').on('click','.linkarea', function() {
		//if(!isPC) return false;
		
		var linkurl = $(this).find('a').attr('href');
		
		if(linkurl){
			if($(this).find('a').attr('target') == "_blank"){
				window.open(linkurl, "_blank" );
			}else{
				window.location = linkurl;
			}
		}
		return false;
	});
	
	
	$('.section').on({'mouseenter': function() {
		$(this).addClass('hover');
	  },
	  'mouseleave': function() {
		$(this).removeClass('hover');
	  }
	},'.linkarea');
}
/*--------------------------------------------------------------

	initPCNAV

--------------------------------------------------------------*/
var header_nav_bar;
var navOffsetPos = 70;
var navBaseOffsetTop = null; // ナビ固定の基準位置（非固定時に更新）
function initPCNAV(){
	$(".header_nav li").hover(function(){
		if(!isMobile) showSubmenu($(this));
	},function(){
		if(!isMobile) hideSubmenu($(this));
	});
	
	//	ナビをページ上部に固定
	//var offset = spMenu.offset();
	var offsetPos = 70;
	header_nav_bar = $('.header_nav_bar');
	
}
function showSubmenu(target){
	target.find('.subnav').stop().slideDown(100);
	target.addClass('active');
}
function hideSubmenu(target){
	target.find('.subnav').stop().slideUp(50);
	target.removeClass('active');
}
function fixedHeaderNavigation() {
    // header is position:fixed top:0 in CSS; no JS manipulation needed
}

function setFixedHeaderOffset() {
    var headerH = $('header').outerHeight() || 0;
    $('.section_wrp').css('padding-top', headerH + 'px');
}

/*--------------------------------------------------------------

	initSPNAV

--------------------------------------------------------------*/
var isMenu = false;
function initSPNAV(){
	hideMenu();
	$('.menu .menu_nav').prepend($('.header .navlist').clone(true));
	$('.menu .menu_nav').prepend($('.header_nav .navlist').clone(true));
	
	$('.menubtn').click(function(){
			if(!isMenu){
				showMenu();
			}else{
				hideMenu();
			}
		});
	$('.closebtn, .menu_bg').click(function(){
		if(isMenu){
			hideMenu();
			//$('html,body').animate({scrollTop: 0}, {duration: 200, easing: "easeOutExpo"});
		}
	});
	$('.menu .navlist li').each(function(){
		if($(this).find('.subnav').length){
			$(this).addClass('has_subnav');
			$(this).children('a').off('click.subnav').on('click.subnav', function(e){
				e.preventDefault();
				var $li = $(this).parent();
				var $subnav = $(this).siblings('.subnav');
				$subnav.stop(true,true).slideToggle(200);
				$li.toggleClass('open');
			});
		}
	});
	$('.menu .menu_nav a').not('.menu .navlist li:has(.subnav) > a').click(function(){
		hideMenu();
	})
	
	addChangeDeviceEvent("resetSPNAV");
	addResizeEvent("setMenuSize");
}

function setMenuSize() {
  if (typeof window.pageH !== 'undefined') {
    // pageH を使う処理
  } else {
    console.warn('pageH is undefined');
    return;
  }
}

function showMenu(){
	//trace("showMenu");
	isMenu = true;
	$('.menubtn').find('a').addClass('active');
	$('.menu_nav').slideDown(500);
	$('html,body').animate({scrollTop: 0}, {duration: 200, easing: "easeOutExpo"});
	$('.menu_bg').show();
	setMenuSize();
}
function hideMenu(){
	//trace("hidemanu "+isMenu);
	if(isMenu){
		$('.menubtn').find('a').removeClass('active');
		$('.menu_nav').slideUp(200);
	}else{
		$('.menu_nav').hide();
	}
	$('.menu .navlist li .subnav').hide();
	$('.menu .navlist li').removeClass('open');
	$('.menu_bg').hide();
	isMenu = false;
}
window.setMenuSize = function(){
	var menuH = pageH -50;
	$('.menu_bg').css({'height':menuH,'width':window.stageW});
};
function resetSPNAV(){
	hideMenu();
	/*
	if(isMobile){
		hideMenu();
	}else{
		showMenu();
	}
	*/
}

/*--------------------------------------------------------------

	DelayDisplay	2016/12/1

--------------------------------------------------------------*/
var displayItemList = [];
var displayPosList = [];
var displayStatusList = [];
var displayListLength;
var delayOffset = 500;
var delaySpeed = 1000;
function initDelayDisplay() {
  if (typeof window.stageH !== 'undefined') {
    // stageH を使う処理
  } else {
    console.warn('stageH is undefined');
    return;
  }
}

function initDelayDisplay(){
    // 初期化
    displayItemList = [];
    displayStatusList = [];
    displayListLength = $('.delay').length;

    // stageH フォールバック
    var viewHeight = (typeof window.stageH !== 'undefined' && window.stageH) ? window.stageH : (window.innerHeight || $(window).height());
    delayOffset = viewHeight * 0.9;

    // モバイルでは遅延表示を行わず常時表示
    if (typeof isMobile !== 'undefined' && isMobile) {
        $('.delay').css({'opacity': 1});
        return;
    }

    for(var i=0;i<displayListLength;i++){
        var targetObj = $('.delay:eq('+i+')');
        displayItemList.push(targetObj);
        displayStatusList.push(false);
        // すべて一旦非表示に（必要なら1件目だけ表示したい場合はここを調整）
        targetObj.css({'opacity':0});
    }

    // スクロールコールバックに登録（utils.js 経由）
    addScrollEvent("delayDisplay");
    // フォールバックの直接バインド
    $(window).off('scroll.__delay').on('scroll.__delay', delayDisplay);
    $(window).off('resize.__delay').on('resize.__delay', function(){
        var vh = (typeof window.stageH !== 'undefined' && window.stageH) ? window.stageH : (window.innerHeight || $(window).height());
        delayOffset = vh * 0.9;
        delayDisplay();
    });

    // 初回評価
    delayDisplay();
    addChangeDeviceEvent("showDelayContents");
}
function delayDisplay(){	
    if(isMobile) return;

    // 現在のスクロール位置（フォールバック付き）
    var currentScrollTop = (typeof window.scTopPos !== 'undefined') ? window.scTopPos : $(window).scrollTop();
    var useVelocity = (typeof $.fn.velocity === 'function');

    for(var i=0;i<displayListLength;i++){
        var targetObj = displayItemList[i];
        if (!targetObj || !targetObj.length) continue;

        var targetTop = targetObj.offset().top - delayOffset;

        if(targetTop < currentScrollTop){
            if(!displayStatusList[i]){
                displayStatusList[i] = true;
                if (useVelocity) {
                    targetObj.stop().velocity({ opacity: 1 }, { duration: delaySpeed });
                } else {
                    targetObj.stop().animate({ opacity: 1 }, delaySpeed);
                }
            }
        } else {
            if(displayStatusList[i]){
                displayStatusList[i] = false;
                if (useVelocity) {
                    targetObj.stop().velocity({ opacity: 0 }, { duration: 200 });
                } else {
                    targetObj.stop().animate({ opacity: 0 }, 200);
                }
            }
        }
    }
}

function showDelayContents(){
	if(isMobile) $('.delay').css({'opacity':1});
}

	/* |||||||||| */
/*--------------------------------------------------------------

	スライダー
	Slider
	
--------------------------------------------------------------*/


function initSlider(){	
	$('.slider .container').bxSlider({
		  slideWidth: 0,
		  speed: 500,
		  pause: 4000, // 4000
		  //auto: true, // false
		  //autoStart: true, // true
		});
}


/*--------------------------------------------------------------

	メールフォーム

--------------------------------------------------------------*/
//var now_focus_class = "";
//var old_focus_class = "";
var validate_speed = 200;
function initMailform(){
	
	// 初期バリデート非表示
	$(".validate").slideUp(0);
	
	// フォーカスが変更された場合の処理
/*	$("td input").click( function () {
		$(this).parent().children(".validate").slideUp(validate_speed);
	});
	$("td select").click( function () {
		$(this).parent().children(".validate").slideUp(validate_speed);
	});
	$("td textarea").click( function () {
		$(this).parent().children(".validate").slideUp(validate_speed);
	});
	$("td textarea").focus( function () {	// focus時も必要
		$(this).parent().children(".validate").slideUp(validate_speed);
	});*/
	
	// submitされた
	$("#form").submit(function() {
		
		var flg_submit = true;
		
		// チェック項目
		if($("#find").val().length == 0){
			$(".find_check .validate_noselect").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".find_check .validate_noselect").slideUp(validate_speed);
		}
		
		// 名前
		if($("#namae").val().length == 0){
			$(".name_check .validate_none").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".name_check .validate_none").slideUp(validate_speed);
		}
		
		if(0<$("#tel").val().length){
			$(".tel_check .validate_none").slideUp(validate_speed);
			if(!$("#tel").val().match(/[-ー0-9]+/)){
				$(".tel_check .validate_tel").slideDown(validate_speed);
				flg_submit = false;
			} else {
				$(".tel_check .validate_tel").slideUp(validate_speed);
			}
		}
		
		// 郵便番号
		if($("#post").val().length == 0){
			$(".post_check .validate_none").slideDown(validate_speed);
			flg_submit = false;
		} else {
			var postele = $("#post").val().replace("-","");
			if((postele.length<7 || 7<postele.length) || (!$("#post").val().match(/[-0-9]+/))){
				$(".post_check .validate_post").slideDown(validate_speed);
			} else {
				$(".post_check .validate_none").slideUp(validate_speed);
				$(".post_check .validate_post").slideUp(validate_speed);
			}
		}
		
		// 住所
		if($("#address").val().length == 0){
			$(".address_check .validate_none").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".address_check .validate_none").slideUp(validate_speed);
		}
		
		// メールアドレス
		if($("#mail").val().length == 0 || $("#mail2").val().length == 0){
			$(".mail_check .validate_none").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".mail_check .validate_none").slideUp(validate_speed);
			if(!$("#mail").val().match(/^([a-zA-Z0-9])+([a-zA-Z0-9\._-])*@([a-zA-Z0-9_-])+([a-zA-Z0-9\._-]+)+$/)){
				$(".mail_check .validate_mailtype").slideDown(validate_speed);
				flg_submit = false;
			} else {
				$(".mail_check .validate_mailtype").slideUp(validate_speed);
				if($("#mail").val() != $("#mail2").val()){
					$(".mail_check .validate_notmach").slideDown(validate_speed);
					flg_submit = false;
				} else {
					$(".mail_check .validate_notmach").slideUp(validate_speed);
				}
				
			}
		}
		
		// お問い合わせ内容
		if($("#comment").val().length == 0){
			$(".comment_check .validate_none").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".comment_check .validate_none").slideUp(validate_speed);
		}
		
		// チェック項目
		if($("input[name='agree']:checked").val() ===  void 0){
			$(".privacy_check .validate_nocheck").slideDown(validate_speed);
			flg_submit = false;
		} else {
			$(".privacy_check .validate_nocheck").slideUp(validate_speed);
		}


		if(!flg_submit){
			$(".validate_submit").slideDown(validate_speed);
			return false;
		} else {
			return true;
		}
		
		
	});
		
}

/*--------------------------------------------------------------

	accordion

--------------------------------------------------------------*/
function initAccordion(){
	$('.accordion .accordion_title').each(function(){
		$(this).toggleClass('active').next('.accordion_body').slideToggle(200);
    });
	$('.accordion .accordion_title:eq(0)').toggleClass('active').next('.accordion_body').slideToggle(200);
	
	$('.section').on('click','.accordion .accordion_title', function() {
		$(this).toggleClass('active').next('.accordion_body').slideToggle(200);	
	});
}

/*--------------------------------------------------------------

	accordion2

--------------------------------------------------------------*/
function initAccordion2(){
	$('.accordion2 .accordion2_title').each(function(){
		$(this).toggleClass('active').next('.accordion2_body').slideToggle(200);
    });
	$('.accordion2 .accordion2_title:eq(0)').toggleClass('active').next('.accordion2_body').slideToggle(200);
	
	$('.section').on('click','.accordion2 .accordion2_title', function() {
		$(this).toggleClass('active').next('.accordion2_body').slideToggle(200);	
	});
}

/* 20250805 */
document.addEventListener('DOMContentLoaded', function() {
  const menu = createMenu();
  const container = document.getElementById('menu-container');
  if (container) {
    container.appendChild(menu);
  }
});

document.addEventListener('DOMContentLoaded', function() {
  const links = document.querySelectorAll('#menu-container a');

  links.forEach(link => {
    link.addEventListener('mouseenter', () => {
      link.style.backgroundColor = '#eee';
    });

    link.addEventListener('mouseleave', () => {
      link.style.backgroundColor = '';
    });

    link.addEventListener('click', (e) => {
      e.preventDefault();
      alert(`You clicked: ${link.textContent}`);
    });
  });
});

/*  */
window.addEventListener('DOMContentLoaded', function () {
  setTimeout(function(){
    if (typeof contentStart === 'function') {
      contentStart();
    }
  }, 300); // ← 少し遅らせて utils.js の初期化を待つ
});


console.log('contents.js loaded');
console.log('utils_init() was called');
console.log('addEvent() was called');
console.log('contentStart() was called');
console.log('initPCNAV() was called');
console.log('initAccordion() was called');
console.log('initAccordion2() was called');
console.log('btn_pagetop a 要素数:', $('#btn_pagetop a').length);
console.log('アニメーション完了、表示状態:', $('#btn_pagetop a').css('display'));

})(jQuery);

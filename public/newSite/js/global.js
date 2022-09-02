window.addEventListener('load', function () {
	setTimeout(function () {
		//GA
		const scriptGA = document.createElement("script");
		scriptGA.src = "https://www.googletagmanager.com/gtag/js?id=UA-52882819-1";
		scriptGA.async = true;
		document.body.appendChild(scriptGA);
		window.dataLayer = window.dataLayer || [];
		function gtag(){dataLayer.push(arguments);}
		gtag('js', new Date());
		gtag('config', 'UA-52882819-1');
		//GA
		//Li
		new Image().src = "//counter.yadro.ru/hit?r"+
		escape(document.referrer)+((typeof(screen)=="undefined")?"":
		";s"+screen.width+"*"+screen.height+"*"+(screen.colorDepth?
		screen.colorDepth:screen.pixelDepth))+";u"+escape(document.URL)+
		";h"+escape(document.title.substring(0,150))+
		";"+Math.random();
		//Li
		//Metrika
		(function(m,e,t,r,i,k,a){m[i]=m[i]||function(){(m[i].a=m[i].a||[]).push(arguments)}; m[i].l=1*new Date();k=e.createElement(t),a=e.getElementsByTagName(t)[0],k.async=1,k.src=r,a.parentNode.insertBefore(k,a)}) (window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym"); ym(86238202, "init", { clickmap:true, trackLinks:true, accurateTrackBounce:true }); 
		//Metrika
		//Zero
		var a = document.getElementsByTagName("script")[0],
		s = document.createElement("script");
		s.type = "text/javascript";
		s.async = true;
		s.src = (document.location.protocol == "https:" ? "https:" : "http:")
		+ "//c.zero.kz/z.js";
		a.parentNode.insertBefore(s, a);
		//Zero
		// tradingview informer global all
		const scriptTV = document.createElement("script");
		scriptTV.src = "https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js";
		scriptTV.async = true;
		scriptTV.text = '{"symbols": [{  "description": "USD",  "proName": "USDKZT"},{  "description": "EUR",  "proName": "FX_IDC:EURKZT"},{  "description": "RUB",  "proName": "RUBUSD/KZTUSD"},{  "description": "BTC",  "proName": "BITSTAMP:BTCUSD"},{  "description": "S&P 500",  "proName": "SPXUSD"},{  "description": "Nasdaq",  "proName": "NSXUSD"},{  "description": "Brent",  "proName": "FX_IDC:USDBRO"},{  "description": "Gold",  "proName": "OANDA:XAUUSD"}],"showSymbolLogo": false,"colorTheme": "light","isTransparent": true,"displayMode": "regular","locale": "ru"}';
		if (document.body.classList.contains("dark")) scriptTV.text = '{"symbols": [{  "description": "USD",  "proName": "USDKZT"},{  "description": "EUR",  "proName": "FX_IDC:EURKZT"},{  "description": "RUB",  "proName": "RUBUSD/KZTUSD"},{  "description": "BTC",  "proName": "BITSTAMP:BTCUSD"},{  "description": "S&P 500",  "proName": "SPXUSD"},{  "description": "Nasdaq",  "proName": "NSXUSD"},{  "description": "Brent",  "proName": "FX_IDC:USDBRO"},{  "description": "Gold",  "proName": "OANDA:XAUUSD"}],"showSymbolLogo": false,"colorTheme": "dark","isTransparent": true,"displayMode": "regular","locale": "ru"}';
		document.querySelector('.tradingview-widget-container__widget').appendChild(scriptTV);
		//adfox
		const scriptAd = document.createElement("script");
		scriptAd.src = "https://yandex.ru/ads/system/context.js";
		scriptAd.async = true;
		document.body.appendChild(scriptAd);
	}, 2500);
});

// darkmode switch
const selTheme = document.querySelector("#theme");
if (currentTheme !== null) {
	selTheme.value = currentTheme;
}

selTheme.onchange = function(){
	if (selTheme.value == 'default') {
		localStorage.removeItem('theme');
	} else {
		localStorage.setItem("theme", selTheme.value);
	}
	document.location.reload();
};

// reload page
var timeout_reload;
function reloadFunction() {
	var rel_value = 900000; // 15min
	clearTimeout(timeout_reload);
	timeout_reload = window.setTimeout(function(){document.location.reload()},rel_value);
}
const selRenew = document.querySelector("#renew");
const renewStatus = localStorage.getItem("autorenew");
if (renewStatus != "off") {
	reloadFunction();
} else {
	selRenew.value = 'off';
}
selRenew.onchange = function(){
	if (selRenew.value == 'on') {
		reloadFunction();
	} else {
		clearTimeout(timeout_reload);
	}
	localStorage.setItem("autorenew", selRenew.value);
};



window.addEventListener('load', function () {


	// interactive header mobile resolution<1024
	document.querySelector(".set .seticon").onclick = function() {
		document.querySelector(".set .setcont").classList.toggle("visible");	
	}
	function sideBarToggle() {
		document.querySelector(".sidebar").classList.toggle("visible");
		document.querySelector(".wrap").classList.toggle("fixed");
	}
	document.querySelector(".ham").onclick = sideBarToggle;
	document.querySelector(".sidebar .close").onclick = sideBarToggle;

	var catsScroll = document.querySelector('.cats .gl');
	var arrleft = document.querySelector('.cats .arrleft')
	var arrright = document.querySelector('.cats .arrright')		
	if (catsScroll.scrollWidth > catsScroll.clientWidth) {
		arrright.style.display = 'block';
	} else {
		arrright.style.display = 'none';
		arrleft.style.display = 'none';
	}
	// func launch on resize global	
	function onResizeFun() {
		if (catsScroll.scrollWidth > catsScroll.clientWidth) {
			arrright.style.display = 'block';
		} else {
			arrright.style.display = 'none';
			arrleft.style.display = 'none';
		}
	}
	window.addEventListener("resize", onResizeFun, {passive: true});
	// cats slide onclick global resolution>1024
	function slide(direction){
		var container = document.querySelector('.cats .gl');
		scrollCompleted = 0;
		var slideVar = setInterval(function(){
			if(direction == 'left'){
				if (arrright.style.display != 'block') arrright.style.display = 'block';
				container.scrollLeft -= 5;
			} else {
				if (arrleft.style.display != 'block') arrleft.style.display = 'block';
				container.scrollLeft += 5;
			}
			scrollCompleted += 5;
			if(scrollCompleted >= 200){
				if (catsScroll.scrollLeft == 0) arrleft.style.display = 'none';
				if ((catsScroll.scrollLeft + catsScroll.clientWidth) == catsScroll.scrollWidth) arrright.style.display = 'none';
				window.clearInterval(slideVar);
			}
		}, 10);
	}
	arrleft.addEventListener("click", function(){slide('left');});
	arrright.addEventListener("click", function(){slide('right');});
	document.querySelector(".ft .bline .info div span b").innerHTML = new Date().getFullYear();
});	
function search(){
	let searched=document.getElementsByName("search")[0].value.trim()
	if(searched.length>0){
		let locale=document.getElementsByName("search")[0].dataset.locale
		window.location.href="/"+locale+"/search?param=" + searched
	}
}
document.getElementsByName("search")[0].addEventListener("keyup", function(event) {
	if (event.keyCode === 13) {
	  event.preventDefault();
	  search();
	}
});
// lazy load global images
if (('IntersectionObserver' in window)) {
	const DKnewsObserver = new IntersectionObserver((entries, dkObserver) => {
		entries.forEach((entry) => {
			if (entry.isIntersecting) {
				if (entry.target.classList.contains('lazy')) {
					const lazyImage = entry.target
					//console.log("lazy loading ", lazyImage)
					if (lazyImage.tagName != 'IMG') {
						lazyImage.style.backgroundImage = 'url('+lazyImage.dataset.src+')'
						lazyImage.style.backgroundSize = 'cover'
						lazyImage.classList.remove("lazy");
						dkObserver.unobserve(lazyImage);
					} else {
						lazyImage.src = lazyImage.dataset.src
						lazyImage.classList.remove("lazy");
						dkObserver.unobserve(lazyImage);

					}
				}
				if (entry.target.classList.contains('twitter-tweet')) {
					let twt = document.createElement('script');
					twt.charset = 'utf-8';
					twt.async = true;
					twt.id = 'twitScript';
					twt.src = 'https://platform.twitter.com/widgets.js';
					document.body.appendChild(twt);
					dkObserver.unobserve(entry.target);						
				}
				if (entry.target.classList.contains('instagram-media')) {
					let inst = document.createElement('script');
					inst.async = true;
					inst.id = 'instScript';
					inst.src = '//www.instagram.com/embed.js';
					document.body.appendChild(inst);
					dkObserver.unobserve(entry.target);
				}
			}
		})
	});
	let arr = document.querySelectorAll('.lazy')
	let twits = document.querySelectorAll('.twitter-tweet')
	let insts = document.querySelectorAll('.instagram-media')
	arr.forEach((v) => {DKnewsObserver.observe(v);})
	twits.forEach((v) => {DKnewsObserver.observe(v);})
	insts.forEach((v) => {DKnewsObserver.observe(v);})
} else {
	let arrLazy = document.querySelectorAll('.lazy')
	arrLazy.forEach((v) => {
		if (v.tagName != 'IMG') {
			v.style.backgroundImage = 'url('+v.dataset.src+')'
			v.style.backgroundSize = 'cover'
			v.classList.remove("lazy");
		} else {
			v.src = v.dataset.src
			v.classList.remove("lazy");
		}
	})
}
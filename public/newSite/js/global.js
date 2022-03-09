window.addEventListener("load", (function() {
    setTimeout((function() {
        const scriptGA = document.createElement("script");
        function gtag() {
            dataLayer.push(arguments)
        }
        scriptGA.src = "https://www.googletagmanager.com/gtag/js?id=UA-52882819-1",
        scriptGA.async = !0,
        document.body.appendChild(scriptGA),
        window.dataLayer = window.dataLayer || [],
        gtag("js", new Date),
        gtag("config", "UA-52882819-1"),
        (new Image).src = "//counter.yadro.ru/hit?r" + escape(document.referrer) + ("undefined" == typeof screen ? "" : ";s" + screen.width + "*" + screen.height + "*" + (screen.colorDepth ? screen.colorDepth : screen.pixelDepth)) + ";u" + escape(document.URL) + ";h" + escape(document.title.substring(0, 150)) + ";" + Math.random(),
        function(m, e, t, r, i, k, a) {
            m.ym = m.ym || function() {
                (m.ym.a = m.ym.a || []).push(arguments)
            }
            ,
            m.ym.l = 1 * new Date,
            k = e.createElement(t),
            a = e.getElementsByTagName(t)[0],
            k.async = 1,
            k.src = r,
            a.parentNode.insertBefore(k, a)
        }(window, document, "script", "https://mc.yandex.ru/metrika/tag.js", "ym"),
        ym(86238202, "init", {
            clickmap: !0,
            trackLinks: !0,
            accurateTrackBounce: !0
        });
        var a = document.getElementsByTagName("script")[0]
          , s = document.createElement("script");
        s.type = "text/javascript",
        s.async = !0,
        s.src = ("https:" == document.location.protocol ? "https:" : "http:") + "//c.zero.kz/z.js",
        a.parentNode.insertBefore(s, a);
        const scriptTV = document.createElement("script");
        scriptTV.src = "https://s3.tradingview.com/external-embedding/embed-widget-ticker-tape.js",
        scriptTV.async = !0,
        scriptTV.text = '{"symbols": [{  "description": "USD",  "proName": "USDKZT"},{  "description": "EUR",  "proName": "FX_IDC:EURKZT"},{  "description": "RUB",  "proName": "USDKZT/USDRUB"},{  "description": "BTC",  "proName": "BITSTAMP:BTCUSD"},{  "description": "S&P 500",  "proName": "SPXUSD"},{  "description": "Nasdaq",  "proName": "NSXUSD"},{  "description": "Brent",  "proName": "FX_IDC:USDBRO"},{  "description": "Gold",  "proName": "OANDA:XAUUSD"}],"showSymbolLogo": false,"colorTheme": "light","isTransparent": true,"displayMode": "regular","locale": "ru"}',
        document.body.classList.contains("dark") && (scriptTV.text = '{"symbols": [{  "description": "USD",  "proName": "USDKZT"},{  "description": "EUR",  "proName": "FX_IDC:EURKZT"},{  "description": "RUB",  "proName": "USDKZT/USDRUB"},{  "description": "BTC",  "proName": "BITSTAMP:BTCUSD"},{  "description": "S&P 500",  "proName": "SPXUSD"},{  "description": "Nasdaq",  "proName": "NSXUSD"},{  "description": "Brent",  "proName": "FX_IDC:USDBRO"},{  "description": "Gold",  "proName": "OANDA:XAUUSD"}],"showSymbolLogo": false,"colorTheme": "dark","isTransparent": true,"displayMode": "regular","locale": "ru"}'),
        document.querySelector(".tradingview-widget-container__widget").appendChild(scriptTV);
        const scriptAd = document.createElement("script");
        scriptAd.src = "https://yandex.ru/ads/system/context.js",
        scriptAd.async = !0,
        document.body.appendChild(scriptAd)
    }
    ), 3e3)
}
));
const selTheme = document.querySelector("#theme");
var timeout_reload;
function reloadFunction() {
    var rel_value = 9e5;
    clearTimeout(timeout_reload),
    timeout_reload = window.setTimeout((function() {
        document.location.reload()
    }
    ), 9e5)
}
null !== currentTheme && (selTheme.value = currentTheme),
selTheme.onchange = function() {
    "default" == selTheme.value ? localStorage.removeItem("theme") : localStorage.setItem("theme", selTheme.value),
    document.location.reload()
}
;
const selRenew = document.querySelector("#renew")
  , renewStatus = localStorage.getItem("autorenew");
function search() {
    let searched = document.getElementsByName("search")[0].value;
	let locale=document.getElementsByName("search")[0].dataset.locale
    window.location.href = "/"+locale+"/search?param=" + searched
}
if ("off" != renewStatus ? reloadFunction() : selRenew.value = "off",
selRenew.onchange = function() {
    "on" == selRenew.value ? reloadFunction() : clearTimeout(timeout_reload),
    localStorage.setItem("autorenew", selRenew.value)
}
,
window.addEventListener("load", (function() {
    function sideBarToggle() {
        document.querySelector(".sidebar").classList.toggle("visible"),
        document.querySelector(".wrap").classList.toggle("fixed")
    }
    document.querySelector(".set .seticon").onclick = function() {
        document.querySelector(".set .setcont").classList.toggle("visible")
    }
    ,
    document.querySelector(".ham").onclick = sideBarToggle,
    document.querySelector(".sidebar .close").onclick = sideBarToggle;
    var catsScroll = document.querySelector(".cats .gl")
      , arrleft = document.querySelector(".cats .arrleft")
      , arrright = document.querySelector(".cats .arrright");
    function onResizeFun() {
        catsScroll.scrollWidth > catsScroll.clientWidth ? arrright.style.display = "block" : (arrright.style.display = "none",
        arrleft.style.display = "none")
    }
    function slide(direction) {
        var container = document.querySelector(".cats .gl");
        scrollCompleted = 0;
        var slideVar = setInterval((function() {
            "left" == direction ? ("block" != arrright.style.display && (arrright.style.display = "block"),
            container.scrollLeft -= 5) : ("block" != arrleft.style.display && (arrleft.style.display = "block"),
            container.scrollLeft += 5),
            scrollCompleted += 5,
            scrollCompleted >= 200 && (0 == catsScroll.scrollLeft && (arrleft.style.display = "none"),
            catsScroll.scrollLeft + catsScroll.clientWidth == catsScroll.scrollWidth && (arrright.style.display = "none"),
            window.clearInterval(slideVar))
        }
        ), 10)
    }
    catsScroll.scrollWidth > catsScroll.clientWidth ? arrright.style.display = "block" : (arrright.style.display = "none",
    arrleft.style.display = "none"),
    window.addEventListener("resize", onResizeFun, {
        passive: !0
    }),
    arrleft.addEventListener("click", (function() {
        slide("left")
    }
    )),
    arrright.addEventListener("click", (function() {
        slide("right")
    }
    )),
    document.querySelector(".ft .bline .info div span b").innerHTML = (new Date).getFullYear()
}
)),
document.getElementsByName("search")[0].addEventListener("keyup", (function(event) {
    13 === event.keyCode && (event.preventDefault(),
    search())
}
)),
"IntersectionObserver"in window) {
    const DKnewsObserver = new IntersectionObserver((entries,dkObserver)=>{
        entries.forEach(entry=>{
            if (entry.isIntersecting) {
                if (entry.target.classList.contains("lazy")) {
                    const lazyImage = entry.target;
                    "IMG" != lazyImage.tagName ? (lazyImage.style.backgroundImage = "url(" + lazyImage.dataset.src + ")",
                    lazyImage.style.backgroundSize = "cover",
                    lazyImage.classList.remove("lazy"),
                    dkObserver.unobserve(lazyImage)) : (lazyImage.src = lazyImage.dataset.src,
                    lazyImage.classList.remove("lazy"),
                    dkObserver.unobserve(lazyImage))
                }
                if (entry.target.classList.contains("twitter-tweet")) {
                    let twt = document.createElement("script");
                    twt.charset = "utf-8",
                    twt.async = !0,
                    twt.id = "twitScript",
                    twt.src = "https://platform.twitter.com/widgets.js",
                    document.body.appendChild(twt),
                    dkObserver.unobserve(entry.target)
                }
                if (entry.target.classList.contains("instagram-media")) {
                    let inst = document.createElement("script");
                    inst.async = !0,
                    inst.id = "instScript",
                    inst.src = "//www.instagram.com/embed.js",
                    document.body.appendChild(inst),
                    dkObserver.unobserve(entry.target)
                }
            }
        }
        )
    }
    );
    let arr = document.querySelectorAll(".lazy")
      , twits = document.querySelectorAll(".twitter-tweet")
      , insts = document.querySelectorAll(".instagram-media");
    arr.forEach(v=>{
        DKnewsObserver.observe(v)
    }
    ),
    twits.forEach(v=>{
        DKnewsObserver.observe(v)
    }
    ),
    insts.forEach(v=>{
        DKnewsObserver.observe(v)
    }
    )
} else {
    let arrLazy;
    document.querySelectorAll(".lazy").forEach(v=>{
        "IMG" != v.tagName ? (v.style.backgroundImage = "url(" + v.dataset.src + ")",
        v.style.backgroundSize = "cover",
        v.classList.remove("lazy")) : (v.src = v.dataset.src,
        v.classList.remove("lazy"))
    }
    )
}

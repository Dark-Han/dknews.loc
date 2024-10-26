<!DOCTYPE html>
<html lang="{{$locale}}" prefix="og: http://ogp.me/ns# article: http://ogp.me/ns/article# profile: http://ogp.me/ns/profile# fb: http://ogp.me/ns/fb#">
<head>
	<meta charset="utf-8">
	<style>
	*{font-family:Rubik,sans-serif;border:none;padding:0;margin:0;list-style-type:none;text-decoration:none}*,:after,:before{-webkit-box-sizing:border-box;box-sizing:border-box}u{text-decoration:underline}strike{text-decoration:line-through}aside,figure,footer,header,nav,picture{display:block}:active,:focus{outline:0}a:active,a:focus{outline:0}a,img{-webkit-transition:-webkit-transform .2s;transition:-webkit-transform .2s;transition:transform .2s;transition:transform .2s,-webkit-transform .2s}html{font-size:16px}body{--clr-01:#1f1d08;--clr-02:#101321;--clr-03:#243754;--clr-04:#009129;--clr-05:#ebebeb;--clr-06:#ffffff;--clr-07:#f4f4f4;--clr-b05:rgba(0,0,0,0.05);--clr-b1:rgba(0,0,0,0.1);--clr-b:rgb(0,0,0)}body.dark{--clr-01:#1f1d08;--clr-02:#101321;--clr-03:#ffffff;--clr-04:#009129;--clr-05:#202124;--clr-06:#35363a;--clr-07:#2f3034;--clr-b05:rgba(255,255,255,0.05);--clr-b1:rgba(255,255,255,0.1);--clr-b:#ebebeb}@media (prefers-color-scheme:dark){body{--clr-01:#1f1d08;--clr-02:#101321;--clr-03:#ffffff;--clr-04:#009129;--clr-05:#202124;--clr-06:#35363a;--clr-07:#2f3034;--clr-b05:rgba(255,255,255,0.05);--clr-b1:rgba(255,255,255,0.1);--clr-b:#ebebeb}body.light{--clr-01:#1f1d08;--clr-02:#101321;--clr-03:#243754;--clr-04:#009129;--clr-05:#ebebeb;--clr-06:#ffffff;--clr-07:#f4f4f4;--clr-b05:rgba(0,0,0,0.05);--clr-b1:rgba(0,0,0,0.1);--clr-b:rgb(0,0,0)}}body{background-color:var(--clr-05)}body::-webkit-scrollbar{width:10px;height:10px}body::-webkit-scrollbar-button{width:0;height:0;background:var(--clr-06)}body::-webkit-scrollbar-track{background:var(--clr-06)}body::-webkit-scrollbar-track-piece{background:var(--clr-06)}body::-webkit-scrollbar-thumb{height:5px;background:#4b75b8;border-radius:0}body::-webkit-scrollbar-corner{background:var(--clr-06)}body::-webkit-resizer{background:var(--clr-06)}.wrap.fixed{overflow:hidden;overflow:hidden;height:100%;position:fixed;top:0;left:0;width:100%}.hd div.wrapper{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between}.hd .ham{padding:16px}.hd .ham svg{height:24px;display:block;color:var(--clr-03)}.hd .logo{padding:12px;color:var(--clr-03)}.hd .logo svg{height:32px;display:block}.hd .logo:hover svg{-webkit-filter:saturate(200%);filter:saturate(200%)}.set{position:relative}.set .seticon{padding:16px;display:block;cursor:pointer}.set .seticon svg{display:block;width:24px;color:var(--clr-03);padding:2px}.set .setcont{-webkit-transition:all .2s;transition:all .2s;display:none;background:var(--clr-07);position:absolute;-webkit-box-shadow:0 1px 2px 0 rgba(0,0,0,.3),0 2px 6px 2px rgba(0,0,0,.15);box-shadow:0 1px 2px 0 rgba(0,0,0,.3),0 2px 6px 2px rgba(0,0,0,.15);right:8px;top:48px;z-index:9;width:280px;border-radius:6px}.set .setcont.visible{display:block}.set .setcont .settitle{color:var(--clr-b);display:block;text-align:center;font-size:16px;text-transform:uppercase;font-weight:500;padding:16px}.set .setcont .sitem{padding:8px 16px;border-top:1px solid var(--clr-b1);display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;color:var(--clr-03);-webkit-box-align:center;-ms-flex-align:center;align-items:center;min-height:44px}.set .setcont .sitem .ititle{font-size:14px}.set .setcont .sitem .ititle:before{margin-right:8px}.set .setcont .sitem select{padding:4px;border-radius:6px;background:var(--clr-06);color:var(--clr-b)}.set .setcont .sitem select:hover{background:var(--clr-05);color:var(--clr-b)}.mq{border-top:1px solid var(--clr-b05);border-bottom:1px solid var(--clr-b05);background:var(--clr-06);background-clip:padding-box;position:relative}.ff{background:var(--clr-06);display:block;position:absolute;left:0;top:1px;height:calc(100% - 2px);padding:6px 6px 6px 6px}.ff img{height:22px;width:auto;-o-object-fit:cover;object-fit:cover;-o-object-position:left;object-position:left}.sidebar{width:280px;-webkit-transform:translateX(-300px);transform:translateX(-300px);-webkit-transition:visibility 0s linear 0s,-webkit-transform .25s cubic-bezier(.4,0,.2,1);transition:visibility 0s linear 0s,-webkit-transform .25s cubic-bezier(.4,0,.2,1);transition:transform .25s cubic-bezier(.4,0,.2,1),visibility 0s linear 0s;transition:transform .25s cubic-bezier(.4,0,.2,1),visibility 0s linear 0s,-webkit-transform .25s cubic-bezier(.4,0,.2,1);-webkit-box-shadow:0 0 16px rgba(0,0,0,.3);box-shadow:0 0 16px rgba(0,0,0,.3);position:absolute;top:0;background:var(--clr-06);left:0;bottom:0;z-index:990}.sidebar.visible{-webkit-transform:translateX(0);transform:translateX(0)}.sidebar .search{padding:16px;display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;border-bottom:1px solid var(--clr-05)}.sidebar .cats{padding:16px;border-bottom:1px solid var(--clr-05)}.sidebar .search .gc{display:-webkit-box;display:-ms-flexbox;display:flex}.sidebar .search .gc input{padding:6px;line-height:24px;border-radius:6px 0 0 6px;width:100%;outline-color:var(--clr-03);background:var(--clr-06);color:var(--clr-b)}.sidebar .search .gc button{-webkit-transition:all .2s;transition:all .2s;background:var(--clr-06);padding:6px;border-radius:0 6px 6px 0}.sidebar .search .gc button svg{-webkit-transition:all .2s;transition:all .2s;color:var(--clr-03);height:24px;display:block}.sidebar .search .gc button:hover{cursor:pointer}.sidebar .search .gc button:hover svg{-webkit-transform:scale(1.1);transform:scale(1.1)}.sidebar .cats .gt{font-size:14px;opacity:.75;display:block;margin-bottom:8px;color:var(--clr-b)}.sidebar .cats .gl{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-orient:vertical;-webkit-box-direction:normal;-ms-flex-direction:column;flex-direction:column}.sidebar .cats a{display:block;font-size:16px;line-height:24px;font-weight:500;padding:8px 16px;margin-bottom:8px;position:relative;color:var(--clr-03)}.sidebar .cats a:before{opacity:.5;position:absolute;left:4px;top:11px;width:20px;height:20px}.sidebar .cats a:last-child{margin-bottom:0}.sidebar .head{display:-webkit-box;display:-ms-flexbox;display:flex;-webkit-box-pack:justify;-ms-flex-pack:justify;justify-content:space-between;padding:14px 16px;background:var(--clr-05);-webkit-box-align:center;-ms-flex-align:center;align-items:center;color:var(--clr-03)}.sidebar .head .logo{display:block;line-height:28px;font-weight:600;font-size:32px}.sidebar .head .close{height:28px;background:var(--clr-06);border-radius:6px;padding:2px;display:block}.sidebar .body{height:calc(100% - 56px);overflow-y:auto;overflow-x:hidden;border-bottom:20px solid var(--clr-05)}@media (min-width:1024px) and (max-width:3280px){.ham{display:none!important}.wrapper{margin:0 auto;width:100%;min-width:988px;max-width:1200px}.hd .logo{padding:17px 16px 17px 32px;position:relative}.hd .logo svg{height:46px;position:absolute;top:12px}.set{padding-right:32px}.set .seticon{padding:16px 0;display:block}.set .seticon svg{height:38px;width:38px;padding:8px;border:1px solid var(--clr-b05);background:var(--clr-06);border-radius:6px;background-clip:padding-box}.set .setcont{right:32px;top:60px;z-index:9;width:280px;border-radius:6px}.sidebar{width:auto;-webkit-box-shadow:none;box-shadow:none;position:static;-webkit-transform:none!important;transform:none!important;background:0 0}.sidebar .head{display:none}.sidebar .body{border:none;overflow:inherit;height:auto}.sidebar .search{position:absolute;top:-106px;left:216px;width:100%;max-width:calc(100% - 302px);border:none}.sidebar .search .gc{border:1px solid var(--clr-b05);border-radius:6px}.sidebar .search .gc input{padding-left:16px}.sidebar .cats{background:0 0;padding:16px 32px;position:relative;border:0}.sidebar .cats .gt{display:none}.sidebar .cats .gl{white-space:nowrap;overflow-y:auto;display:block;text-align:center}.sidebar .cats .gl::-webkit-scrollbar{width:0;height:0;background:0 0}.sidebar .cats .arrleft{-webkit-transition:all .2s;transition:all .2s;display:none;content:'';color:var(--clr-03);position:absolute;left:24px;top:16px;width:20px;height:34px;z-index:1;border-radius:6px 0 0 6px;background-color:var(--clr-06);-webkit-box-shadow:0 3px 6px rgba(14,21,47,.1),0 2px 15px rgba(14,21,47,.15);box-shadow:0 3px 6px rgba(14,21,47,.1),0 2px 15px rgba(14,21,47,.15)}.sidebar .cats .arrright{-webkit-transition:all .2s;transition:all .2s;display:none;content:'';color:var(--clr-03);position:absolute;right:24px;top:16px;width:20px;height:34px;z-index:1;border-radius:0 6px 6px 0;background-color:var(--clr-06);-webkit-box-shadow:0 3px 6px rgba(14,21,47,.1),0 2px 15px rgba(14,21,47,.15);box-shadow:0 3px 6px rgba(14,21,47,.1),0 2px 15px rgba(14,21,47,.15)}.sidebar .cats .arrleft:before,.sidebar .cats .arrright:before{line-height:34px;text-align:center;display:inline-block;width:100%}.sidebar .cats .arrleft:hover,.sidebar .cats .arrright:hover{background-color:var(--clr-03);color:var(--clr-06)}.sidebar .cats a{-webkit-transition:all .2s;transition:all .2s;margin:0 16px 0 0;background:var(--clr-06);border-radius:6px;display:inline-block;padding:4px 16px;background-clip:padding-box;border:1px solid var(--clr-b05)}.sidebar .cats a:last-child{margin-right:0}.sidebar .cats a:before{display:none}.sidebar .cats a:hover{color:var(--clr-05);background:var(--clr-03)}.set .seticon:hover svg{color:var(--clr-05);background:var(--clr-03)}.ff{padding:6px 16px 6px 16px}.ff img{width:auto}}.mainnews{padding:16px}.mainnews a{display:block;position:relative;overflow:hidden;margin-bottom:8px;border-bottom:1px solid var(--clr-b05);padding-bottom:8px}.mainnews a img{width:100px;height:85px;float:right;-o-object-fit:cover;object-fit:cover;margin-left:8px;display:block;border-radius:6px;background:var(--clr-b1)}.mainnews a span{font-size:16px;color:var(--clr-b);opacity:.85;line-height:19px;font-weight:700;display:block;height:57px;overflow:hidden;margin-bottom:6px;text-overflow:ellipsis;display:-webkit-box!important;-webkit-line-clamp:3;-webkit-box-orient:vertical}.mainnews a time{font-size:12px;color:var(--clr-b);opacity:.5;border-right:1px solid var(--clr-b1);display:inline-block;padding-right:8px;margin-right:8px;line-height:12px}.mainnews a i{font-size:12px;color:var(--clr-b);font-style:normal;opacity:.5}.mainnews a i:before{margin-right:3px;position:relative;top:3px;font-size:16px}.mainnews a:first-child{padding-bottom:25px}.mainnews a:first-child div{padding-top:56.25%;position:relative}.mainnews a:first-child img{width:100%;display:block;float:none;height:100%;position:absolute;top:0;left:0;margin:0}.mainnews a:first-child span{margin:8px 0;font-size:20px;line-height:26px;font-weight:700;height:auto;-webkit-line-clamp:5}.mainnews a:first-child i{right:0}.mainnews a:first-child time{position:absolute;left:0;bottom:8px;border:0}.mainnews a:first-child i{position:absolute;right:0;bottom:8px}.mainnews a:last-child{border:none;margin:0}body.dark img{-webkit-filter:brightness(.75);filter:brightness(.75)}body.dark .hd .logo{color:#fff}body.dark .hd .logo svg path:first-child{fill:#fff}

	</style>
    @if(isIndexPage())
        <title>@lang('list.Деловой Казахстан - новости РК и мира на сегодня')</title>
        <meta name="description" content="@lang('list.Последние новости, авторские статьи и аналитические материалы от международного информационного агентства DKnews.kz')">
		<link rel="alternate" href="https://dknews.kz" hreflang="ru" />
		<link rel="alternate" href="https://dknews.kz/en" hreflang="en" />
		<link rel="alternate" href="https://dknews.kz/cn" hreflang="zh" />
		<link rel="alternate" href="https://dknews.kz/kz" hreflang="kk" />
        <meta property="og:type" content="website">
        <meta property="og:title" content="@lang('list.Деловой Казахстан - новости РК и мира на сегодня')">
        <meta property="og:description" content="@lang('list.Последние новости, авторские статьи и аналитические материалы от международного информационного агентства DKnews.kz')">
        <meta property="og:image" content="{{asset('newSite/images/dknews_poster.jpg')}}">
        <meta property="og:image:width" content="1280">
        <meta property="og:image:height" content="720">
        <link rel="stylesheet" href="{{asset('newSite/css/main.min.css?v=12')}}">
		<script async src="https://pagead2.googlesyndication.com/pagead/js/adsbygoogle.js?client=ca-pub-1716974016020876" crossorigin="anonymous"></script>
    @elseif(isCategoryPage())
        <title>{{$category->name}} - @lang('list.Деловой Казахстан')</title>
        <meta name="description" content="@lang('list.Последние новости из категории') - {{$category->name}}.">
        <meta property="og:type" content="website">
        <meta property="og:title" content="{{$category->name}}">
        <meta property="og:description" content="@lang('list.Последние новости из категории') - {{$category->name}}.">
        <meta property="og:image" content="{{asset('newSite/images/dknews_poster.jpg')}}">
        <meta property="og:image:width" content="1280">
        <meta property="og:image:height" content="720">

	@elseif(isSearchPage() || isSiteInfoPage() || isJournalsPage() || isNewspapersPage())
		<title>{{$title}} - @lang('list.Деловой Казахстан')</title>

    @elseif(isNewsPage())
		<title>{{$innerNews->title}}</title>
		@php
			$truncatedText=getTruncatedTextForMetaTags($innerNews->text);
		@endphp
		<meta name="description" content="{{$truncatedText}}">
		<meta property="og:type" content="article">
		<meta property="og:url" content='{{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'>
		<meta property="og:locale" content="{{getOgLocaleForMetaTagsFor($locale)}}">
		<meta property="article:published_time" content="{{date_format(date_create($innerNews->date_st),'c')}}" />
		@if(strtotime($innerNews->created_at)!==strtotime($innerNews->updated_at))
		<meta property="article:modified_time" content="{{date_format(date_create($innerNews->updated_at),'c')}}">
		@endif
		<meta property="og:title" content="{{$innerNews->title}}">
		<meta property="aiturec:title" content="{{$innerNews->title}}">
		<meta property="og:description" content="{{$truncatedText}}">
		<meta property="aiturec:description" content="{{$truncatedText}}">
		<meta property="og:image" content="{{showCover($innerNews->cover_initial)}}">
		<meta property="aiturec:item_id" content="{{$innerNews->id}}">
		<meta property="aiturec:image" content="{{showCover($innerNews->cover2)}}">
		<meta property="aiturec:datetime" content="{{date_format(date_create($innerNews->date_st),'c')}}">
		<meta property="aiturec:is_article" content="true">
		@if($innerNews->id>190272)
		<meta property="og:image:type" content="image/jpg" />
		@else
		<meta property="og:image:type" content="image/jpg" />
		@endif

		<meta name="twitter:card" content="summary_large_image">
		<meta name="twitter:url" content='{{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'>
		<meta name="twitter:image" content="{{showCover($innerNews->cover2)}}">
		<meta name="twitter:title" content="{{$innerNews->title}}">
		<meta name="twitter:description" content="{{$truncatedText}}">
		<meta name="robots" content="max-image-preview:large">
		<meta property="yandex_recommendations_tag" content='{{$locale."_news"}}'/>
    @endif
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<link rel="canonical" href="{{url()->current()}}">
	<meta name="theme-color" content="#243754">
	<link rel="icon" href="/favicon.svg" type="image/svg+xml">
	<link rel="apple-touch-icon" href="{{asset('newSite/images/icons/apple-icon-180x180.png')}}">
	<link rel="alternate icon" href="/favicon.ico">
	<link rel="manifest" href="/manifest.json">
	<link rel="preconnect dns-prefetch" href="https://s3.tradingview.com" />
	<link rel="preconnect dns-prefetch" href="https://www.googletagmanager.com" />

	<link rel="stylesheet" href="{{asset('newSite/css/style.min.css?v=1')}}">

	@if(!isIndexPage())
	<link rel="stylesheet" href="{{asset('newSite/css/notmain.min.css?v=8')}}">
	@endif

	<script>window.yaContextCb = window.yaContextCb || []</script>
	<meta name="google-site-verification" content="8htGHvtD1NkY6LqfMDiwiIdDFgnF1SNV2pjLrUI_4bI" />
</head>
<body>
	<script>const prefersDarkScheme=window.matchMedia("(prefers-color-scheme: dark)"),currentTheme=localStorage.getItem("theme"),metaThemeColor=document.querySelector("meta[name=theme-color]");null===currentTheme?prefersDarkScheme.matches&&(document.body.classList.toggle("dark"),metaThemeColor.setAttribute("content","#202124")):"dark"==currentTheme?(document.body.classList.toggle("dark"),metaThemeColor.setAttribute("content","#202124")):(document.body.classList.toggle("light"),metaThemeColor.setAttribute("content","#243754"));</script>

	<div class="wrap {{getAdditionalClassForWrapClassDependingOnLocalization()}}">
		<header>
			<div class=hd style="position:relative;">
				<div class="wrapper">
					<div class=ham>
						<svg viewBox="0 0 24 24"><path fill="currentColor" d="M3 18h18v-2H3v2zm0-5h18v-2H3v2zm0-7v2h18V6H3z"></path></svg>
					</div>
					@if($locale==='ru')
						<a class=logo href="https://dknews.kz">
					@else
						<a class=logo href="https://dknews.kz/{{$locale}}">
					@endif
						<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 5651.95 1544.23">
							<g>
							<path fill="#243754" fill-rule="nonzero" d="M3793.36 292.54c-3.31 19.25-11.12 52.81-23.41 100.81l-65 248.87H3653l-128.39-418.84h51.31l71.84 245.77a3763.93 3763.93 0 0 1 29.29 106.36h1.18a1337.5 1337.5 0 0 1 13.57-56.66c4.92-18.38 9.2-34.74 12.94-49.06l63.6-246.41h51.32l63.07 246.41c15.5 59.22 24.27 94.5 26.3 105.72h1.28c7.16-29.18 16.89-64.67 29.18-106.36l71.95-245.77h51.31l-128.49 418.84h-51.74l-64.57-248.87c-11.87-46.29-19.57-79.96-23.31-100.81h-1.28zm661.19 140.26c0-28.22-3.74-53.02-11.12-74.51-7.38-21.49-17.53-39.45-30.47-53.88a127.6 127.6 0 0 0-45.97-32.71c-17.53-7.38-36.45-11.12-56.76-11.12-20.21 0-39.23 3.74-56.77 11.12a127.65 127.65 0 0 0-45.96 32.71c-12.94 14.43-23.09 32.39-30.47 53.88-7.38 21.49-11.12 46.29-11.12 74.51 0 28.22 3.74 52.91 11.23 74.4 7.48 21.38 17.74 39.23 30.68 53.67a125.86 125.86 0 0 0 45.97 32.5c17.53 7.37 36.56 11.01 57.08 11.01 20.21 0 39.13-3.64 56.44-11.01 17.43-7.27 32.61-18.07 45.65-32.5 12.94-14.44 23.09-32.29 30.47-53.67 7.38-21.49 11.12-46.18 11.12-74.4zm50.67 0c0 31.75-4.6 60.82-13.68 87.44-9.09 26.52-22.13 49.39-39.13 68.53-17 19.24-37.42 34.21-61.26 45-23.94 10.8-50.67 16.15-80.28 16.15-30.68 0-58.05-5.35-82.31-16.15-24.16-10.79-44.69-25.76-61.47-45-16.79-19.14-29.61-42.01-38.48-68.53-8.88-26.62-13.37-55.69-13.37-87.44 0-31.96 4.6-61.26 13.79-87.87 9.2-26.62 22.24-49.61 39.13-68.85 16.89-19.13 37.31-34.1 61.36-44.9 23.94-10.8 50.88-16.14 80.71-16.14 30.47 0 57.73 5.34 81.78 16.14 24.16 10.8 44.58 25.77 61.36 44.9 16.78 19.24 29.61 42.23 38.49 68.85 8.87 26.61 13.36 55.91 13.36 87.87zm145.28 36.24v173.18h-51.31V223.38h108.71c18.39 0 34 .64 46.83 2.03a227.87 227.87 0 0 1 35.17 6.41c29.29 7.91 51.63 21.49 67.03 40.63 15.5 19.03 23.19 42.97 23.19 71.51 0 17-2.67 32.07-8.12 45.44-5.45 13.36-13.04 25.01-22.88 34.85-9.83 9.83-21.59 17.85-35.27 24.05-13.69 6.31-28.87 10.9-45.55 13.79v1.28l124.01 178.85H4841l-128.93-173.18h-61.57zm0-199.48v153.3h50.46c15.6 0 28.97-.54 40.08-1.61a144.88 144.88 0 0 0 29.72-5.56c17.75-5.45 31.43-14.11 41.05-25.97 9.62-11.87 14.43-27.48 14.43-46.61-.21-17.96-4.81-32.39-13.79-43.4-8.98-10.91-21.37-18.82-37.3-23.63-7.49-2.24-16.47-3.96-26.94-4.92-10.37-1.07-23.63-1.6-39.77-1.6h-57.94zm379.6-46.18v372.66h204.51v46.18h-255.82V223.38h51.31zm621.85 207.49c0 24.48-2.99 47.47-9.08 68.96a186.12 186.12 0 0 1-27.37 58.04c-12.19 17.21-27.47 32.07-45.75 44.58-18.18 12.51-39.56 22.24-63.93 29.08a263.27 263.27 0 0 1-45.43 8.34 542.78 542.78 0 0 1-52.92 2.35h-94.82V223.38h95.78c19.03 0 36.67.75 52.92 2.35s31.43 4.28 45.32 8.34c24.48 6.84 45.76 16.46 64.04 28.75 18.28 12.3 33.46 26.84 45.43 43.62 11.97 16.89 20.95 35.71 26.94 56.66 5.88 21.06 8.87 43.61 8.87 67.77zm-50.67 0c0-40.19-8.87-72.79-26.62-97.81-17.74-25.02-43.19-42.76-76.33-53.13-12.72-4.06-26.83-6.74-42.43-8.23a604.14 604.14 0 0 0-52.92-2.14h-39.02v326.48h39.02c19.56 0 37.2-.75 52.92-2.14 15.6-1.5 29.71-4.28 42.43-8.23 33.14-10.37 58.59-28.65 76.33-54.63 17.75-26.08 26.62-59.44 26.62-100.17zm-1794.65 611.18c37.2 53.08 67.52 100.08 90.82 141.12h2.25c-3.05-67.38-4.64-116.5-4.64-147.34V800.98h95.32v518.67h-99.69l-169.31-238.81c-29.79-41.31-60.5-89.23-92.41-143.77h-2.25c3.05 63.54 4.64 112.79 4.64 147.61v234.97h-95.32V800.98h99.69l170.9 241.07zm402.58 198.18h255.23v79.42h-350.55V800.98h336.52v79.43h-241.2v134.24h207.17v79.43h-207.17v146.15zm654.1-302.76a3286.62 3286.62 0 0 1-34.95 149.59l-58.12 232.59h-94.65l-164.82-518.67h101.14l62.49 206.65c18.93 64.87 34.15 123.51 45.8 175.94h2.25a3715.14 3715.14 0 0 1 39.58-173.29l53.49-209.3h97.83l53.48 209.3a3419.2 3419.2 0 0 1 39.58 173.29h2.25c14.3-61.96 29.52-120.6 45.81-175.94l62.48-206.65h101.14l-164.82 518.67h-94.65l-58.11-232.59a4088.5 4088.5 0 0 1-34.95-149.59h-2.25zm679.52 232.99c0-13.11-3.18-23.83-9.67-31.9-6.48-8.21-15.22-14.83-26.34-19.99-11.12-5.3-23.57-9.4-37.33-12.71a1573.25 1573.25 0 0 0-43.43-9.4c-20.12-4.5-39.45-9.66-57.71-15.75-18.27-6.09-34.42-14.57-48.32-25.29-13.91-10.72-25.02-24.36-33.23-40.91-8.34-16.54-12.45-37.2-12.45-62.08 0-27.41 4.77-51.24 14.43-71.62 9.54-20.26 22.64-37.07 39.06-50.44 16.54-13.24 35.74-23.17 57.98-29.78 22.11-6.62 47-9.93 74.66-9.93 27.67 0 55.47 2.64 83.41 8.07 27.93 5.43 51.89 12.44 72.14 20.92v81.41c-26.87-10.59-52.69-18.27-77.44-23.03-24.62-4.77-47.92-7.15-69.64-7.15-31.24 0-55.33 5.69-72.27 17.08-16.95 11.38-25.42 28.46-25.42 51.23 0 13.24 2.78 24.09 8.34 32.7 5.56 8.47 12.97 15.49 22.5 21.05 9.53 5.56 20.52 10.06 32.97 13.5a720.75 720.75 0 0 0 39.31 9.26 723.23 723.23 0 0 1 62.75 16.16c19.99 5.95 37.73 14.43 53.22 25.28a117.68 117.68 0 0 1 36.67 42.5c9 17.47 13.5 39.84 13.5 66.98 0 27.93-5.16 52.16-15.49 72.55a136.49 136.49 0 0 1-44.08 50.7c-18.93 13.24-41.96 23.17-69.1 29.65-27.27 6.49-56.93 9.67-89.23 9.67-28.2 0-56-2.78-83.26-8.34-27.28-5.56-49.91-13.37-68.05-23.44v-80.22c25.68 11.12 50.57 19.2 74.93 24.23a369.56 369.56 0 0 0 75.19 7.54c14.96 0 29.79-1.19 44.22-3.7 14.43-2.39 27.4-6.62 38.92-12.58 11.51-5.96 20.78-14.03 27.8-24.36 7.01-10.19 10.46-22.77 10.46-37.86z"></path>
							<rect width="3238.26" height="1544.23" fill="#243754" rx="242.61" ry="163.02"></rect>
							<path d="M485.64 1204.03H327.86l178.8-863.83h157.79l-55.2 266.69-96.63 464.85h.41l-27.39 132.29zM764.27 340.2c44.31 0 83.12 2.65 116.41 8.16 33.07 5.29 63.05 13.45 89.73 24.03 31.75 13.01 59.31 29.1 82.68 48.51 23.15 19.4 42.33 41.45 57.55 66.58 14.99 24.91 26.23 52.25 33.51 82.24 7.27 29.98 11.02 61.73 11.02 95.24 0 21.17-1.98 45.64-5.51 73.64-3.75 28-10.14 57.33-19.18 88.41-9.04 30.87-21.17 62.4-36.38 94.59-15.21 31.97-34.62 62.83-58.21 92.6-23.37 29.76-51.37 57.32-84 82.68-32.41 25.35-70.33 46.74-113.98 63.93-33.96 13.23-72.1 23.81-114.21 31.53-42.33 7.72-91.94 11.69-149.26 11.69h-89.46l155.74-749.19 23.73-114.64h99.82zm-251.79 731.54h97.45c40.57 0 76.07-3.53 106.49-10.58 30.65-7.28 58.43-17.2 83.34-30.21 32.86-16.75 61.3-37.7 85.33-63.27 24.25-25.36 44.31-53.58 60.85-84.45a423.43 423.43 0 0 0 37.04-99.43 516.93 516.93 0 0 0 13.89-107.37c.88-47.19-6.61-85.99-22.71-116.19-15.87-29.99-41.23-52.48-76.06-67.03-16.76-7.27-36.38-12.56-58.87-15.87-22.27-3.31-49.61-4.85-82.02-4.85H637.05l-124.57 599.25zm704.64 132.29 178.8-863.83h157.64l-79.37 384.07h2.65l357.83-384.07h194.9l-412.73 434.56 274.49 429.27h-181.45l-250.02-399.06h-2.43l-82.67 399.06z" fill="#4b75b8" fill-rule="nonzero"></path>
							<path d="m1217.12 1204.03 178.8-863.83h157.64l-28.71 138.93-99.07 478.62-51.02 246.28z" fill="#4b75b8" fill-rule="nonzero"></path>
							<path fill="#fefefe" fill-rule="nonzero" d="M2495.53 1204.03c-16.97-72.6-83.42-343.77-155.96-631.45-47.02 207.21-99.89 426.28-146.75 631.45h-174.63l225.53-863.83h197.83c24.83 58.85 149.88 581.75 160.21 631.44 45.14-201.22 83.9-371.59 138.26-631.44h170.38l-219.16 863.83h-195.71z"></path>
							</g>
						</svg>
					</a>
					<style>
					.lngtop div {margin:16px;}
					.lngtop select {display: block;background-color: var(--clr-05);height: 24px;margin-left:-25px;color: var(--clr-03);text-align:right}
					@media (min-width: 1024px) and (max-width: 3280px){
						.lngtop {margin-right: 32px;}
						.lngtop div {margin: 16px 0;border-radius: 6px;overflow:hidden;border: 1px solid var(--clr-b05)}
						.lngtop select {background: var(--clr-06);height:36px;font-size:14px;margin:0;padding-right:4px;}
					}
					</style>
					<div class=lngtop>
						<div>
							<select id="lang" onchange="changeLngTo(this.value)">
								<option value="ru" @if($locale==='ru') selected @endif>RU</option>
								<option value="kz" @if($locale==='kz') selected @endif>KZ</option>
								<option value="cn" @if($locale==='cn') selected @endif>中文</option>
								<option value="en" @if($locale==='en') selected @endif>EN</option>
							</select>
						</div>
					</div>
				</div>
			</div>
			<div class=mq>
				<a target=_blank class="ff" href="https://ffin.kz/ipoairastana?utm_source=dknews&utm_medium=banner&utm_campaign=global_mkting_pr" >
					<img class='lazy' data-src="https://dknews.kz/newSite/images/fflogo_new.svg" src='data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7'>
				</a>
				<!-- TradingView Widget BEGIN -->
				<div class="tradingview-widget-container">
					<div class="tradingview-widget-container__widget"></div>
					<style>
					.mq {padding-bottom:5px;}
					.tradingview-widget-container__widget {margin-top:-5px;}
					.tradingview-widget-container {margin-left:85px;height:34px!important}
					.tradingview-widget-container iframe {height:34px!important;}
					</style>
				</div>
				<!-- TradingView Widget END -->
			</div>
			<div class=sidebar>
				<div class=head>
				<span class=logo>DKNEWS.KZ</span>
					<svg class=close viewBox="0 0 24 24"><path fill="currentColor" d="M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z"></path></svg>
				</div>
				<div class=body>
					<div class=wrapper style='position:relative;'>
						<div class=search>
							<script>
								function GoogleCSE() {
									var gsceEl = document.getElementById("GoogleCSE");
									if (!gsceEl) {
										var gcse = document.createElement("script");
										gcse.id = "GoogleCSE";
										gcse.src = "https://cse.google.com/cse.js?cx=d706682b651374711";
										gcse.async = true;
										document.body.appendChild(gcse);
									}
								}
							</script>
							<style>
							#___gcse_0 {width:100%;}
							#___gcse_0 * {color:var(--clr-03)!important}
							.gsc-control-cse {background:var(--clr-06)!important;border:0!important;padding:0!important;}
							.gsc-input-box {padding:0!important}
							.gsc-input, .gsc-input-box {border: none!important;background: var(--clr-06)!important;border-radius: 6px 0 0 6px;}
							td.gsc-input {padding: 9px 0px 9px 24px!important;}
							.search-box input[type=text] {background:none!important;display:block;}
							.gsib_b {display:none;}
							.gsc-search-button {}
							.gsc-search-button-v2 {margin:0;border:0!important;border-radius: 0 6px 6px 0;background: var(--clr-06)!important;padding: 8px 16px 8px 8px!important;}
							.gsc-search-button-v2 svg {height:22px;width:16px;fill:var(--clr-03)!important;}
							.gsc-clear-button {display:none!important}
							td.gssb_a {border:none!important}
							.gsib_a {padding:0!important;}
							@media screen and (max-width: 1023px) {
								form.gsc-search-box {border: 1px solid var(--clr-b1);border-radius: 6px;}
							}
							.gsc-completion-container {background: var(--clr-06)!important;border: 0!important;box-shadow: 0 2px 4px var(--clr-b10)!important;color: var(--clr-03);}
							.gsc-completion-selected {background:var(--clr-05)!important}
							.gssb_a img {background:none!important;}
							.gssb_c {z-index:9999!important;}
							</style>
							<div id="___gcse_0" class="gcse-searchbox-only"></div>
							<!--<div class=gc>
								<input type="text" placeholder="@lang('list.Поиск')..." name="search" data-locale="{{$locale}}">
								<button name=search type="submit" onclick="search()">
									<svg viewBox="0 0 24 24">
										<path fill="currentColor" d="M20.49,19l-5.73-5.73C15.53,12.2,16,10.91,16,9.5C16,5.91,13.09,3,9.5,3S3,5.91,3,9.5C3,13.09,5.91,16,9.5,16 c1.41,0,2.7-0.47,3.77-1.24L19,20.49L20.49,19z M5,9.5C5,7.01,7.01,5,9.5,5S14,7.01,14,9.5S11.99,14,9.5,14S5,11.99,5,9.5z"></path>
										<path d="M0,0h24v24H0V0z" fill="none"></path>
									</svg>
								</button>
							</div>-->
						</div>
					</div>
					<div class=cats>
						<span class=gt>@lang('list.Новостные разделы')</span>
						<span class='arrleft icon-angle-left'></span>
						<div class=gl>
							@foreach($headerCategories as $category)
                                @if($category->id===85)
                                    <a class=icon-caret-right href="/{{"$locale/$category->slug"}}">Freedom Broker</a>
                                @else
                                    <a class=icon-caret-right href="/{{"$locale/$category->slug"}}">{{$category->name}}</a>
                                @endif
							@endforeach
						</div>
						<span class='arrright icon-angle-right'></span>
					</div>
				</div>
			</div>
		</header>

        @yield('main')

        <div class=ft>
			<div class=wrapper>
				@if($locale==='ru')
					<a href="https://dknews.kz"><img class="flogo lazy" data-src="https://dknews.kz/newSite/images/dknews_logo_f.svg" src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAsAAAADCAQAAADv9j3AAAAAEUlEQVR42mNk4GLAAhhJEgYABfcAIs9+nW8AAAAASUVORK5CYII='></a>
				@else
					<a href="https://dknews.kz/{{$locale}}"><img class="flogo lazy" data-src="https://dknews.kz/newSite/images/dknews_logo_f.svg" src='data:image/png;base64,iVBORw0KGgoAAAANSUhEUgAAAAsAAAADCAQAAADv9j3AAAAAEUlEQVR42mNk4GLAAhhJEgYABfcAIs9+nW8AAAAASUVORK5CYII='></a>
				@endif
				<span class=about>
					<p>@lang('list.Международное информационное агентство «DKnews.kz» зарегистрировано в Министерстве культуры и информации Республики Казахстан. Свидетельство о постановке на учет № 10484-АА выдано 20 января 2010 года.')</p>
				</span>
				<div class=social>
					<a style='background: rgb(24 119 242 / 50%);' href='https://www.facebook.com/dknews.kz/'><img class='lazy' data-src="{{asset('newSite/images/icons/fb_icon.svg')}}"/></a>
					<a style='background: rgb(193 53 132 / 50%);' href='https://www.instagram.com/dknews.kz/'><img class='lazy' data-src="{{asset('newSite/images/icons/ig_icon.svg')}}"/></a>
					<a style='background: rgb(44 165 224 / 50%);' href='https://t.me/dknews_kz'><img class='lazy' data-src="{{asset('newSite/images/icons/tg_icon.svg')}}"/></a>
					<a style='background: rgb(74 118 168 / 50%);' href='https://vk.com/dknews_kz'><img class='lazy' data-src="{{asset('newSite/images/icons/vk_icon.svg')}}"/></a>
					<a style='background: rgb(29 161 242 / 50%);' href='https://twitter.com/dknewskz'><img class='lazy' data-src="{{asset('newSite/images/icons/tw_icon.svg')}}"/></a>
					<a style='background: rgb(255 0 0 / 50%);' href='https://www.youtube.com/channel/UCBk7JM0aO1u_soOX0ASSAGQ?view_as=subscriber'><img class='lazy' data-src="{{asset('newSite/images/icons/yt_icon.svg')}}"/></a>
				</div>
				<div class=mobapp>
					<style>
					@media (max-width: 1023px){.sitem {text-align:center;}.sitem select {margin-top:8px;}}
					.ititle {color: var(--clr-05);text-transform: uppercase;font-size: 14px;font-weight: bold;margin-right: 8px;}
					.dark .ititle {color: var(--clr-b);}
					.ititle:before {margin-right:2px;}
					.sitem select {font-size: 14px;border-radius: 6px;padding: 0 4px;}
					</style>
					<div class="sitem">
						<span class="ititle icon-theme">@lang('list.Тема')</span>
						<select id="theme">
							<option selected value="default">@lang('list.По умолчанию')</option>
							<option value="dark">@lang('list.Тёмная')</option>
							<option value="light">@lang('list.Светлая')</option>
						</select>
					</div>
					<div class="sitem">
						<span class="ititle icon-autorenew">@lang('list.Обновление')</span>
						<select id="renew">
							<option selected value="on">@lang('list.Вкл')</option>
							<option value="off">@lang('list.Откл')</option>
						</select>
					</div>
				</div>
				<div class='links'>
					<a href='/about-us'>@lang('list.О проекте')</a>
					<a href='/advertising'>@lang('list.Реклама')</a>
					<a href='/contacts'>@lang('list.Контакты')</a>
				</div>
			</div>
			<div class=bline>
				<div class=wrapper>
					<div class=bbox>
					<div class=info>
						<div>
							<span>@lang('list.МИА «DKnews.kz»')</span>
							<span>© 2006 - <b></b></span>
						</div>
					</div>
						<div class=counters>
							<div class=li>
								<!--LiveInternet logo-->
								<a rel="noopener noreferrer" href="https://www.liveinternet.ru/click"	target="_blank">
									<img class=lazy data-src="https://counter.yadro.ru/logo?17.6" title="LiveInternet: за 24 часа" alt="" style="border:0" width="88" height="31"/>
								</a>
								<!--/LiveInternet-->
							</div>
							<div id=zero class=zero_counter>
								<!-- ZERO.kz -->
								<span id="_zero_52144">
								  <noscript>
									<a rel="noopener noreferrer" href="https://zero.kz/?s=52144" target="_blank">
									  <img src="https://c.zero.kz/z.png?u=52144" width="88" height="31" alt="ZERO.kz" />
									</a>
								  </noscript>
								</span>
								<script>
								  var _zero_kz_ = _zero_kz_ || [];
								  _zero_kz_.push(["id", 52144]);
								  // Цвет кнопки
								  _zero_kz_.push(["type", 1]);
								  // Проверять url каждые 200 мс, при изменении перегружать код счётчика
								  // _zero_kz_.push(["url_watcher", 200]);
								</script>
								<!-- End ZERO.kz -->
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>
	<script defer src="{{asset('newSite/js/global.min.js?v=49')}}"></script>
	<!-- <script defer src="{{asset('newSite/js/global.js')}}"></script> -->
    @if(isIndexPage())
    <script defer src="{{asset('newSite/js/main.min.js?v=2')}}"></script>
	<script type="application/ld+json">
		{
			 "@context":"http://schema.org",
			 "@type":"Organization",
			 "name":"DKnews.kz",
			 "url":"https://dknews.kz",
			 "image":"https://dknews.kz/newSite/images/dknews_poster.jpg",
			 "telephone": "+77272507268",
			 "email": "info@dknews.kz",
			 "address": [{
			   "@type": "PostalAddress",
			   "streetAddress": "площадь Республики 13, офис 619",
			   "postalCode": "050013",
			   "addressLocality": "Алматы"
			 }],
			 "logo":"favicon.svg",
			 "sameAs": [
				"https://www.facebook.com/dknews.kz/",
				"https://www.instagram.com/dknews.kz/",
				"https://www.youtube.com/channel/UCBk7JM0aO1u_soOX0ASSAGQ"
			 ]
		 }
	 </script>
    @endif

	@if(isNewsPage())
	<script defer src="{{asset('newSite/js/fullstory.js?v=1')}}"></script>
	<script type="application/ld+json">
		{
			"@context": "http://schema.org",
			"@type": "NewsArticle",
			"headline": "{{$innerNews->title}}",
			"url": "{{asset('/'.$locale.'/'.$innerNews->category->slug.'/'.$innerNews->slug)}}",
			"image":[
			  "{{$innerNews->cover2}}"
			],
			"datePublished": "{{date_format(date_create($innerNews->date_st),'c')}}",
			@if(strtotime($innerNews->created_at)!==strtotime($innerNews->updated_at))
			"dateModified": "{{date_format(date_create($innerNews->updated_at),'c')}}",
			@endif
			"thumbnailUrl": "{{showCover($innerNews->cover1)}}",
			"publisher": {
				"@type": "Organization",
				"url": "https://dknews.kz",
				"name": "DKnews.kz",
				"logo": [
					{
						"@type": "ImageObject",
						"url": "{{asset('newSite/images/dk_logo_ld.png')}}",
						"width": 175,
						"height": 60
					}
				],
				"foundingDate": "2006"
			},
			"isAccessibleForFree": true
		}
	</script>
	@endif

	<script>
		function changeLngTo(lng){
			if(lng==='ru'){
				window.location.href = '/';
			}else{
				window.location.href = '/'+lng;
			}
		}
	</script>
<div style='width: 100%; position: fixed; bottom: 0; left: 0; display: flex; justify-content: center; z-index: 98;padding-top:1px;box-shadow: var(--b-10) 0px 0px 16px 4px;background:var(--clr-05)' id='closing'>
	<div style='position: relative;width:100%;text-align:center;'>
		<div id="adfox_16626362903703536"></div>
		<style>
			#close {box-shadow: 0 8px 16px 0 var(--b-10);background: var(--clr-2); width: 40px; height: 24px; color: #fff; display: none; align-items: center; justify-content: center; position: absolute; top: -24px; right: 0px; z-index: 98;background: var(--clr-05); font-size: 25px;background-image:url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 24 24'%3E%3Cpath fill='%234b75b8' d='M19 6.41L17.59 5 12 10.59 6.41 5 5 6.41 10.59 12 5 17.59 6.41 19 12 13.41 17.59 19 19 17.59 13.41 12z'%3E%3C/path%3E%3C/svg%3E");background-repeat: no-repeat;
    background-position: center;
    border-radius: 6px 6px 0 0;
    background-size: 45%;}
			@media (min-width: 480px) {
			  #close {display:none!important;}
			}
		</style>
		<span id='close'></span>
	</div>
</div>
<script>
if (window.innerWidth < 480) {
	setTimeout(function () {
		window.yaContextCb.push(()=>{
			Ya.adfoxCode.createAdaptive({
				ownerId: 392397,
				containerId: 'adfox_16626362903703536',
				params: {
					pp: 'i',
					ps: 'fftk',
					p2: 'hvft'
				}
			}, ['phone'], {
				tabletWidth: 830,
				phoneWidth: 480,
				isAutoReloads: false
			})
		})

		const websitebody = document.querySelector('body');
		websitebody.addEventListener('click', event => {
			if (event.target.id === 'close') {
				document.getElementById('closing').style.display = 'none';
			}
		})
		setTimeout(() => document.querySelector('#close').style.display = "flex", 1000);
	}, 4000);
}
</script>
</body>
</html>

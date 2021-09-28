<!DOCTYPE html>
<html lang="en">

<head>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-52882819-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){window.dataLayer.push(arguments);}
      gtag('js', new Date());

      gtag('config', 'UA-52882819-1');
    </script>
	<meta charset="UTF-8">
	@isset($pageTitle)
	<title>{{$pageTitle}}</title>
	@endisset
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<link rel="stylesheet" href="{{asset('css/bootstrap.css')}}">
	<link rel="stylesheet" href="{{asset('css/animate.css')}}">
	<link rel="stylesheet" href="{{asset('css/style.css?v=17')}}">
	<link rel="stylesheet" href="{{asset('css/main.css?v=18')}}">
	<link rel="stylesheet" href="{{asset('css/smoothbox.css')}}">
	<link rel="stylesheet" href="{{asset('css/hc-offcanvas-nav.css')}}">
	<link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.7.1/css/all.css">
	<link rel="shortcut icon" href="images/dk_icon.png" type="image/png">

	@isset($currentNewsLink)
	<link rel="canonical" href="{{asset($currentNewsLink)}}">

	<meta property="og:url" content="{{asset($currentNewsLink)}}" />
    <meta property="og:type" content="article" />
    <meta property="og:title" content="{{$innerNews->title}}" />

    <meta property="og:image" content="{{$innerNews->cover_initial}}" />

    @if($innerNews->id>190272)
    <meta property="og:image:type" content="image/webp" />
    <meta property="og:image:width" content="1280" />
    <meta property="og:image:height" content="720" />
    @else
    <meta property="og:image:type" content="image/jpg" />
    @endif

	@endisset

	<meta name="google" content="notranslate">

	<!-- BACKEND DEVELOPER STYLES -->
	<style type="text/css">
		.container {
			max-width: 1154px !important;
		}

		.video_cover iframe {
			width: 100%;
			height: 200px;
		}

		@media screen and (max-width: 415px) {
			.search_lenta {
				display: none !important;
				visibility: hidden !important;
			}
		}

		/*iframe{
			height: 100% !important;
			width: 210px !important;
		}*/
		.inner-text iframe {
			max-width: 100% !important;
			/*height: 350px !important;*/
		}

		.inner-text blockquote {
			margin: 0 0 1rem;
			margin-left: 25px;
			border-left: 4px solid #0000003d;
			padding-left: 21px;
			padding-top: 12px;
			padding-bottom: 18.5px;
			font-family: 'Times New Roman', Times, serif;
			font-style: italic;
		}

		.inner-text blockquote > p {
			font-family: 'Times New Roman', Times, serif;
			font-style: italic;
			font-size: 16px;
			margin-bottom: 2px;
		}

		.info-img > img {
			height: auto;
			width: 170px;
		}

		.inner-text blockquote a {
			/* color: #2c6cc2;*/
			font-family: 'Times New Roman', Times, serif;
			font-style: italic;
			font-size: 16px;
		}

		strong a {
			font-weight: bolder !important;
		}

		/*картинки категории после главные новости сегодня на главной странице */
		.category-img img {
			width: 100%;
			height: 180px;
			max-height: 183.61px;
			display: block;
			margin: inherit;
			object-fit: fill;
		}

		/*картинки шелкового пути и окно в китай на главной странице*/

		/*для переноса текста вво внутренней странице новостей*/
		.inner-text,
		.main-white-section {
			word-wrap: break-word;
		}

		.inner-text img {
			width: 100% !important;
			height: auto !important;
		}

		/*шрифт валюты*/
		.kurs p {
			font-size: 10px;
		}

		/*картинки баннеров на главной странице в разделе категории после главные новости сегодня*/
		.banner-m img {
			display: block;
			margin: auto;
			height: 100%;
			max-height: 241px;
		}

		@media (min-width: 1200px) {
			#ban-13 img {
				width: 300px;
				position: absolute;
				display: block;
				/* margin: auto; */
				height: 600px;
				max-height: 600px;
				margin-left: -14px;
			}

			.main-banner-img {
				margin-bottom: 1.4rem
			}

			.main-banner-img .big-img-news {
				height: 100%;
			}

			.small-img-news {
				height: 160px;
			}
		}

		.inner-text p img {
			margin: 3px 0;
		}

		.inner-text td {
			border: 1px solid black;
			padding: 10px;
		}

		.inner-text td > p {
			margin: 0px !important;
		}

		.inner-text table {
			width: 100%;
			margin-bottom: 20px;
		}

		.inner-text em a {
			font-style: italic;
		}
	</style>

<script type="text/javascript" src="https://vk.com/js/api/share.js?93" charset="windows-1251"></script>

<!--LiveInternet counter-->
<script type="text/javascript">
        new Image().src = "//counter.yadro.ru/hit?r" +
            escape(document.referrer) + ((typeof(screen) == "undefined") ? "" :
                ";s" + screen.width + "*" + screen.height + "*" + (screen.colorDepth ?
                    screen.colorDepth : screen.pixelDepth)) + ";u" + escape(document.URL) +
            ";h" + escape(document.title.substring(0, 150)) +
            ";" + Math.random();
    </script>
    <!--/LiveInternet-->

    <script type="text/javascript">
        var _zero_kz_ = _zero_kz_ || [];
        _zero_kz_.push(["id", 52144]);
        // Цвет кнопки
        _zero_kz_.push(["type", 1]);
        // Проверять url каждые 200 мс, при изменении перегружать код счётчика
        // _zero_kz_.push(["url_watcher", 200]);

        (function() {
            var a = document.getElementsByTagName("script")[0],
                s = document.createElement("script");
            s.type = "text/javascript";
            s.async = true;
            s.src = (document.location.protocol == "https:" ? "https:" : "http:") +
                "//c.zero.kz/z.js";
            a.parentNode.insertBefore(s, a);
        })(); //
    </script>
    <!-- End ZERO.kz -->
	
</head>
<body>
<div class="content">

	<!--    header-->
	@if(!empty(bannerBySerialNumber(1)))
	<div class="pre-header">
		<div class="container bannerBlock"
		     data-id='{{bannerBySerialNumber(1)->id}}'
		>
			<a href="{{bannerBySerialNumber(1)->link}}"><img src="{{bannerBySerialNumber(1)->cover}}"
			                                                 style="height: 49px;width: 100%" class="img-fluid" alt=""></a>
		</div>
	</div>
	@endif
	<div class="blue-bg" data-wow-delay="0.1s">
		<div class="container">
			<div class="blue bg-mob">
				<div class="row">
					<div class="col-6">
						<div class="logo-mob">
							<a href="/"><img src="{{asset('images/logo.png')}}" alt=""></a>
						</div>
					</div>
					<div class="col-6">
						<select name="" id="localizationListOnMobile">
							@foreach($languages as $lng)
							@if($locale===strtolower($lng->name))
							<option selected value="{{strtolower($lng->name)}}">{{$lng->name}}</option>
							@else
							<option value="{{strtolower($lng->name)}}">{{$lng->name}}</option>
							@endif
							@endforeach
						</select>
					</div>
				</div>
			</div>
			<div class="row">
				<div class="col-sm-3">
					<div class="socials">
						@foreach($links as $item)
						@if(!in_array($item->link_type_id,[15,16]))
						<a href="{{$item->link}}"><i class="fab fa-{{$item->linkTypes->name}}"></i></a>
						@endif
						@endforeach
					</div>
				</div>
				<div class="col-sm-3">
					<div class="weather-wrap weather-desctop">
						<div class="weather">
							<i class="fas fa-temperature-high"></i>
							<p>@lang('list.Нур-Султан')</p>
							<div class="weather-icon" id="weat_icon_nur">
								{!! $parsedData['weather']['nurSultan']['svg'] !!}
							</div>
							<p id="weat_nur">
								{{$parsedData['weather']['nurSultan']['degree']}}
							</p>
						</div>
					</div>
				</div>
				<div class="col-sm-3">
					<div class="weather-wrap weather-desctop">
						<div class="weather">
							<i class="fas fa-temperature-high"></i>
							<p>@lang('list.Алматы')</p>
							<div class="weather-icon" id="weat_icon_ala">
								{!! $parsedData['weather']['almaty']['svg'] !!}
							</div>
							<p id="weat_ala">
								{{$parsedData['weather']['almaty']['degree']}}
							</p>
						</div>
					</div>
				</div>
				<div class="col-sm-3">
					<div class="lang">
						<ul class='localizationList'>
							@foreach($languages as $lng)
							@if($locale===$lng->id)
							<li><a
									href="/{{strtolower($lng->name)}}"
									class='active'
									data-id='{{$lng->id}}'
							>
								{{$lng->name}}
							</a>
							</li>
							@else
							<li><a
									href="/{{strtolower($lng->name)}}"
									data-id='{{$lng->id}}'
							>
								{{$lng->name}}
							</a>
							</li>
							@endif
							@endforeach
						</ul>
					</div>
				</div>
			</div>
		</div>
	</div>
	<div class="white-bg" data-wow-delay="0.2">
		<div class="container">
			<div class="row">
				<div class="col-xl-3 col-sm-2">
					<div class="logo">
						<a href="/"><img src="{{asset('images/logo.png')}}" alt=""></a>
					</div>
					<div class="app-btn">
						@foreach($links as $item)
						@if(in_array($item->link_type_id,[15,16]))
						<a href="{{$item->link}}" target="_blank">
							<img style="height:44px !important;width:118px !important"
							     src="{{asset('images/'.$item->linkTypes->name)}}.png" alt="">
						</a>
						@endif
						@endforeach
					</div>
				</div>
				<div class="col-xl-2 col-sm-2">
					<div class="currency currency-desktop kurs kurs-2">
						<p id="hang">
							<img src="{{ $parsedData['stockIndices']['sse']['index'] }}" />
							SSE
							{{ $parsedData['stockIndices']['sse']['value'] }}
						</p>
						<p id="ftse">
							<img src="{{ $parsedData['stockIndices']['ftse']['index'] }}" />
							FTSE 100
							{{ $parsedData['stockIndices']['ftse']['value'] }}
						</p>
						<p id="dow">
							<img src="{{ $parsedData['stockIndices']['dow']['index'] }}" />
							Dow Jones
							{{ $parsedData['stockIndices']['dow']['value'] }}
						</p>
						<p id="kase">
							<img src="{{ $parsedData['stockIndices']['kase']['index'] }}" />
							KASE
							{{ $parsedData['stockIndices']['kase']['value'] }}
						</p>
					</div>
				</div>
				<div class="col-xl-2 col-sm-2 p-0" style='padding:0px !important'>
					<div class="currency currency-desktop kurs-2">
						<p id="brent">
							<img src="{{ $parsedData['oil']['brent']['index'] }}" />
							Brent
							{{ $parsedData['oil']['brent']['value'] }}
						</p>
						<p id="wti">
							<img src="{{ $parsedData['oil']['wti']['index'] }}" />
							WTI
							{{ $parsedData['oil']['wti']['value'] }}
						</p>
						<p id="gold">
							<img src="{{ $parsedData['gold']['index'] }}" />
							Золото
							{{ $parsedData['gold']['value'] }}
						</p>
						<p id="ptc">
							<img src="{{ $parsedData['stockIndices']['ptc']['index'] }}" />
							PTC
							{{ $parsedData['stockIndices']['ptc']['value'] }}
						</p>
					</div>
				</div>
				<div class="col-sm-1 p-0">
					<div class="currency currency-desktop kurs-2">
						<p id="usa">
							<img src="{{ $parsedData['currency']['USD']['index'] }}" />
							USD
							{{ $parsedData['currency']['USD']['description'] }}
						</p>
						<p id="rub">
							<img src="{{ $parsedData['currency']['RUB']['index'] }}" />
							RUB
							{{ $parsedData['currency']['RUB']['description'] }}
						</p>
						<p id="eur">
							<img src="{{ $parsedData['currency']['EUR']['index'] }}" />
							EUR
							{{ $parsedData['currency']['EUR']['description'] }}
						</p>
						<p id="cny">
							<img src="{{ $parsedData['currency']['CNY']['index'] }}" />
							CNY
							{{ $parsedData['currency']['CNY']['description'] }}
						</p>
					</div>
				</div>
				<div class="col-xl-4 col-sm-4">
					<div class="semi-logo">
						<a href="/"><img src="{{asset('images/dk_logo.jpg')}}" class="img-fluid" alt=""></a>
					</div>
					<div class="row">
						<div class="col-xl-4">
							<div class="dropdown">
								<button class="dropdown-toggle" data-toggle="dropdown">@lang('list.Газета')
									<span class="caret"></span></button>
								<ul class="dropdown-menu">
									<li><a href="{{$readInIssueLink}}">@lang('list.Читайте в номере')</a></li>
									<li><a  target='_blank'
									        href="/{{$locale}}/{{$lastNewspaperLink}}"
									       style="color: white;cursor: pointer;">@lang('list.Свежий выпуск ДК')</a></li>
									<li><a href="/{{$locale}}/newspapers-archive">@lang('list.Архив газеты')</a></li>
								</ul>
							</div>
						</div>
						<div class="col-xl-8">
							<div class="search">
								<input type="text" id="searched" name="search">
								<a style="margin-left: 10px;cursor: pointer;" id="searchBtn"><img
										src="{{asset('images/search.png')}}"></a>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="blue-line"></div>
		<div class="container">
			<div class="menu">
				<ul>
					@foreach($headerCategories->take(7) as $category)
					<li><a href="/{{"$locale/$category->slug"}}">{{$category->name}}</a></li>
					@endforeach
					<li>
						<div class="dropdown show">
							<button class="btn btn-secondary dropdown-toggle" href="#" role="button"
							        id="dropdownMenuLink" data-toggle="dropdown" aria-haspopup="true"
							        aria-expanded="false"
							        style="background-color: #172f47;font:15px 'RCB',sans-serif;margin-top: 6px;">
								@lang('list.Ещё')
							</button>
							<div class="dropdown-menu dropdown-right" aria-labelledby="dropdownMenuLink">
								@foreach($headerCategories->skip(7) as $category)
								<a class="dropdown-item"
								   href="/{{"$locale/$category->slug"}}"
								style="color: white">{{$category->name}}</a>
								@endforeach
							</div>
						</div>
					</li>
				</ul>
			</div>
			<div class="col-sm-7">
				<nav id="main-nav">
					<ul>
						<li>
							<div class="row weather-mob">
								<div class="col-6">
									<div class="weather">
										<p>@lang('list.Нур-Султан')</p>
										<div class="weather-icon weat_icon_nur-mob">
											{!! $parsedData['weather']['nurSultan']['svg'] !!}
										</div>
										<p class="weat_nur_mob">
											{{$parsedData['weather']['nurSultan']['degree']}}
										</p>
									</div>
								</div>

								<div class="col-6">
									<div class="weather">
										<p>@lang('list.Алматы')</p>
										<div class="weather-icon weat_icon_ala-mob">
											{!! $parsedData['weather']['almaty']['svg'] !!}
										</div>
										<p class="weat_ala_mob">
											{{$parsedData['weather']['almaty']['degree']}}
										</p>
									</div>
								</div>

							</div>
							<div class="row d-flex currency-mob-bg">
								<div class="col-6">
									<div class="currency currency-mob kurs-2">
										<p class="usa-mob">
											<img src="{{ $parsedData['currency']['USD']['index'] }}" />
											USD
											{{ $parsedData['currency']['USD']['description'] }}
										</p>
										<p class="rub-mob">
											<img src="{{ $parsedData['currency']['RUB']['index'] }}" />
											RUB
											{{ $parsedData['currency']['RUB']['description'] }}
										</p>
										<p class="eur-mob">
											<img src="{{ $parsedData['currency']['EUR']['index'] }}" />
											EUR
											{{ $parsedData['currency']['EUR']['description'] }}
										</p>
										<p class="cny-mob">
											<img src="{{ $parsedData['currency']['CNY']['index'] }}" />
											CNY
											{{ $parsedData['currency']['CNY']['description'] }}
										</p>
									</div>
									<br>
									<div class="currency currency-mob kurs-2">
										<p class="brent-mob">
											<img src="{{ $parsedData['oil']['brent']['index'] }}" />
											Brent
											{{ $parsedData['oil']['brent']['value'] }}
										</p>
										<p class="wti-mob">
											<img src="{{ $parsedData['oil']['wti']['index'] }}" />
											WTI
											{{ $parsedData['oil']['wti']['value'] }}
										</p>
										<p class="gold-mob">
											<img src="{{ $parsedData['gold']['index'] }}" />
											Золото
											{{ $parsedData['gold']['value'] }}
										</p>
									</div>
								</div>
								<div class="col-6">
									<div class="currency currency-mob kurs">
										<p class="kase-mob">
											<img src="{{ $parsedData['stockIndices']['kase']['index'] }}" />
											KASE
											{{ $parsedData['stockIndices']['kase']['value'] }}
										</p>
										<p class="dow-mob">
											<img src="{{ $parsedData['stockIndices']['dow']['index'] }}" />
											Dow Jones
											{{ $parsedData['stockIndices']['dow']['value'] }}
										</p>
										<p class="ptc-mob">
											<img src="{{ $parsedData['stockIndices']['ptc']['index'] }}" />
											PTC
											{{ $parsedData['stockIndices']['ptc']['value'] }}
										</p>
										<p class="ftse-mob">
											<img src="{{ $parsedData['stockIndices']['ftse']['index'] }}" />
											FTSE 100
											{{ $parsedData['stockIndices']['ftse']['value'] }}
										</p>
										<p class="hang-mob">
											<img src="{{ $parsedData['stockIndices']['sse']['index'] }}" />
											SSE
											{{ $parsedData['stockIndices']['sse']['value'] }}
										</p>
									</div>
								</div>
							</div>
						</li>
						@foreach($headerCategories as $category)
                        					<li><a href="/{{"$locale/$category->slug"}}">{{$category->name}}</a></li>
                        					@endforeach
					</ul>
				</nav>

			</div>
		</div>
	</div>
	<!--    end header-->
	@yield('main')
	<footer class="footer">
		<div class="container">
			<div class="row wow fadeInUp">
				<div class="col-sm-3">
					<div class="fot-logo">
						<a href=""><img src="{{asset('images/logo.png')}}" alt=""></a>
					</div>
					<div class="app-btn">

					</div>
					<div class="fot-socials">
					</div>
				</div>
				<div class="col-sm-3">
					<div class="fot-menu">
						<ul>
							<li><a href="/about-us">@lang('list.О нас')</a></li>
							<li><a href="/advertising">@lang('list.Реклама')</a></li>
							<li><a href="/legal-information">@lang('list.Правовая информация')</a></li>
							<li><a href="/contacts">@lang('list.Контакты')</a></li>
							<li><a href="#">@lang('list.Карта сайта')</a></li>
						</ul>
					</div>
				</div>
				<div class="col-sm-3">
					<div class="fot-title">
						<h6>@lang('list.ПОДПИСКА НА НОВОСТИ')</h6>
					</div>
					<div class="fot-text">
						<p>@lang('list.Подписывайтесь на наши новости и оставайтесь в курсе последних событий')</p>
					</div>
					<span id="_zero_52144">
                            <noscript>
                                <a href="http://zero.kz/?s=52144" target="_blank">
                                    <img src="http://c.zero.kz/z.png?u=52144" width="88" height="31" alt="ZERO.kz" />
                                </a>
                            </noscript>
                        </span>
					<!--LiveInternet logo--><a href="//www.liveinternet.ru/click" target="_blank"><img
						src="//counter.yadro.ru/logo?14.11"
						title="LiveInternet: показано число просмотров за 24 часа, посетителей за 24 часа и за сегодня"
						alt="" border="0" width="88" height="31" /></a>
					<!--/LiveInternet-->
				</div>
			</div>

		</div>
</div>
<div class="fot-line"></div>
<div class="container">
	<div class="row wow fadeInUp">
		<div class="col-sm-6">
			<div class="rights">
				<p>2006 - 2021 © @lang('list.Ваша почта'). 16+</p>
			</div>
		</div>
		<div class="col-sm-6">
			<div class="rights">

			</div>
		</div>
	</div>
</div>

</footer>

</body>

<script src="{{asset('js/jquery-3.2.1.min.js')}}"></script>
<script src="{{asset('js/category.js')}}?v=1"></script>
<script src="{{asset('js/layout.js')}}?v=1"></script>
<script src="{{asset('js/index.js')}}"></script>
<script src="{{asset('js/news.js')}}"></script>

<script src="https://cdn.jsdelivr.net/npm/js-cookie@rc/dist/js.cookie.min.js"></script>

<script src="{{asset('js/hc-offcanvas-nav.js')}}"></script>

<script>
    Cookies.set('localization', "{{$locale}}", {expires: 100});
    console.log('locale');
    function changeLngTo(lng){
        Cookies.set('localization', lng, {expires: 100});
        window.location.href = '/'+lng;
    }
    $(document).ready(function () {
        $('#main-nav').hcOffcanvasNav({
            maxWidth: 980
        });
        $('.localizationList a').on('click', function (e) {
            e.preventDefault();
            let lng = $(this).attr('data-id');
            changeLngTo(lng);
        });

        $('#localizationListOnMobile').on('change',function(e){
            e.preventDefault();
            let lng=$(this).val();
            changeLngTo(lng);
        });
    });
</script>

<script src="{{asset('js/smoothbox.min.js')}}"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.11.0/umd/popper.min.js"></script>
<script src="{{asset('js/bootstrap.min.js')}}"></script>
<script src="{{asset('js/wow.min.js')}}"></script>

<script src="{{asset('js/main.js')}}"></script>
<script>
    new WOW().init();
</script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/iScroll/5.2.0/iscroll-infinite.min.js"></script>

<script src="{{asset('js/wow.min.js')}}"></script>
<script src="{{asset('js/main.js')}}"></script>
</html>
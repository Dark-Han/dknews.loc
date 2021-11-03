@extends('newSite.layout')
@section('main')
<div class=bd>
			<div class='wrapper col2grid'>
				<div class=r1>
					<img src="https://storage.mds.yandex.net/get-canvas-html5/2978047/932e9b49-3aea-49a4-9680-0487932ea305/image.gif" style="display: block;margin: auto;">
				</div>
				<div class="newsline">
					<div class=newsitem>
						<div class="postIntro">
							<div class="speedbar">
								<div class="over">
									<span itemscope="" itemtype="https://schema.org/BreadcrumbList">
										<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="1">
											<a href="https://dknews.kz/ru" itemprop="item">
												<span itemprop="name">@lang('list.Главная')</span>
											</a>
										</span> » 
										<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
											<a href="https://dknews.kz/ru/news/" itemprop="item">
												<span itemprop="name">@lang('list.Новости')</span>
											</a>
										</span> » 
										<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="3">
											<a href="{{asset("$locale/".$innerNews->category->slug)}}" itemprop="item">
												<span itemprop="name">{{$innerNews->category->name}}</span>
											</a>
										</span>
									</span>
								</div>
							</div>
							<h1>{{$innerNews->title}}</h1>
						</div>
						<div class="divider">
							<div class="postBody">
								<div class='newsInfo'>
									<time class='icon-time'>{{formatDate($innerNews->date_st)}}</time>
									@if(!is_null($innerNews->author))
									<div class='author icon-user'><a href=''>{{$innerNews->author->name}}</a></div>
									@endif
								</div>
								<figure class='mainpic'>
									<picture>
										<source srcset="{{$innerNews->cover2}}" media="(min-width: 651px)"></source>
										<source srcset="{{$innerNews->cover1}}" media="(max-width: 650px)"></source>
										<img src='{{$innerNews->cover2}}' alt=''/>
									</picture>
									<figcaption>Фото: Ye Pingfan/Xinhua/Global Look Press</figcaption>
								</figure>
								<div class=text>
									@if(is_null($innerNews->text_without_cover))
										{!!$innerNews->text!!}
									@else
										{!!$innerNews->text_without_cover!!}
									@endif
								</div>
								<div class='tags'>
									<a href="">КасымЖомартТокаев</a>
									<a href="">НефтеГаз</a>
								</div>
								<div class="readBlock">
									@foreach($mostPopularNews as $news)
									<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
										<img class='lazy' data-src='{{$news->cover2}}'/>
										<span>{{$news->title}}</span>
									</a>
									@endforeach
								</div>
							</div>
							<div class='aside'>
								<div class='sticky'>
									<div class='share'>
										<span class='icon-shortcut'>Поделиться новостью</span>
										<div>
											<a href='http://www.facebook.com/sharer/sharer.php?u={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-fb"></a>
											<a href='whatsapp://send?text={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-wa"></a>
											<a href='http://twitter.com/share?text={{$innerNews->title}}&url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-tw"></a>
											<a href='https://t.me/share/url?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-tg"></a>
											<a href='http://vk.com/share.php?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}' class="icon-vk"></a>
											<a target="popup" onclick="window.open('https://api.qrserver.com/v1/create-qr-code/?size=154x154&amp;data={URL}','popup','width=600,height=600')" class="icon-we"></a>
										</div>
									</div>
									<div class="r2">
										<img class='lazy' data-src="https://storage.mds.yandex.net/get-canvas-html5/2994751/7e9b0ffc-4d4f-417a-94a8-e1f47aafba6f/image.jpg" style="display: block;margin:auto;">
									</div>
									<div class="rnews">
										<span class=bname>Сейчас читают</span>
										<ul>
											@foreach($mostPopularNews as $news)
											<li>
												<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
													<div><img class="" data-src="{{$news->cover2}}" src="{{$news->cover2}}"></div>
													<span>{{$news->title}}</span>
													<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
												</a>
											</li>
											@endforeach
										</ul>
									</div>
								</div>
							</div>
						</div>
						<div class=r3>
							<img class='lazy' data-src='https://www.buhsoft.ru/images/pw/yg970x250.jpg' style='display:block;margin:auto;'/>
						</div>
						<div class=rm3>
							<img class='lazy' data-src='https://storage.mds.yandex.net/get-canvas-html5/895207/3d17785f-f1fe-4238-a809-b7a2912b356e/image.jpg' style='display:block;margin:auto;'/>
						</div>
					</div>
				</div>
			</div>
		</div>
@endsection
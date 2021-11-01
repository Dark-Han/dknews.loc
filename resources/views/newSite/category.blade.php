@extends('newSite.layout')
@section('main')
		<div class=bd>
			<div class='wrapper col2grid'>
				<div class=r1>
					<img src="https://storage.mds.yandex.net/get-canvas-html5/2978047/932e9b49-3aea-49a4-9680-0487932ea305/image.gif" style="display: block;margin: auto;">
				</div>
				<div class=content>
					<div class=divider>
						<div class="common">
							<div class="speedbar">
								<div class="over">
									<span itemscope itemtype="https://schema.org/BreadcrumbList">
										<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="1">
											<a href="https://dknews.kz/ru" itemprop="item">
												<span itemprop="name">Главная</span>
											</a>
										</span> » 
										<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
											<a href="https://dknews.kz/ru/news/" itemprop="item">
												<span itemprop="name">Новости</span>
											</a>
										</span> » 
										<span itemprop="itemListElement" itemscope itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="3">
												<span itemprop="name">{{$category->name}}</span>
										</span>
									</span>
								</div>	
							</div>
							<h1>{{$category->name}}</h1>
							<div class="items">
								@foreach($categoryNews as $news)
								<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}' class=item>
									<div><img class="" data-src="{{showCover($news->cover2)}}" src="{{showCover($news->cover2)}}"></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
								@endforeach
							</div>
							<div class=more><span>Показать еще</span></div>
						</div>
						<div class="aside">
							<div class='sticky'>
								<div class="r2">
									<img class='lazy' data-src="https://storage.mds.yandex.net/get-canvas-html5/2994751/7e9b0ffc-4d4f-417a-94a8-e1f47aafba6f/image.jpg" style="display: block;margin:auto;">
								</div>
								<div class="rnews">
									<span class=bname>Сейчас читают</span>
									<ul>
										@foreach($categoryTopNews as $news)
										<li>
											<a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
												<div><img class="" data-src="{{showCover($news->cover2)}}" src="{{showCover($news->cover2)}}"></div>
												<span>{{$news->title}}</span>
												<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
											</a>
										</li>
										@endforeach
									</ul>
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
@extends('layout')

@section('main')
<div class="container">
	<div class="row">
		<div class="col-sm-12">
			<div class="breadcrumbs wow fadeInLeft" style="visibility: visible;">
				<ul>
					<li><a href="/">@lang('list.Главная')</a></li>
					<li>/</li>
					<li>@lang('list.Результаты поиска')</li>
				</ul>
			</div>
			<div class="main-title">
				<h4>@lang('list.Результаты поиска по запросу'): {{$searched}}</h4>
			</div>
		</div>
		<div class="col-sm-12">
			<div class="main-white-section wow fadeIn" style="visibility: visible;">
				<div class="row">
					<div class="col-sm-3">
						<div class="news-lent-title">
							<h6>@lang('list.Популярное в рубрике')</h6>
						</div>
						<div class="side-bar-scroll">
							@foreach($topNews as $news)
							<div class="news-lent-item">
								<div class="date">
									<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span>
									</p>
								</div>
								<a href="{{"/$locale/$news->categorySlug/$news->slug"}}">{{$news->title}}</a>
							</div>
							@endforeach
						</div>

					</div>
					<div class="col-sm-9">
						<div class="row">
							@foreach($findedNews->take(6) as $i=>$news)
							<div class="col-sm-4">
								<div class="inner-lang-news">
									<a href='{{"/$locale/$news->categorySlug/$news->slug"}}'>
										<div class="category-img">
											<img src='{{showCover($news->cover2)}}' class="img-fluid" alt="">
										</div>
										<div class="date">
											<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}"
											                                            alt="">{{$news->seen}}</span>
											</p>
										</div>
										<h6>{{$news->title}}</h6>
									</a>
								</div>
							</div>
							@endforeach
						</div>
					</div>
					@foreach($findedNews->skip(6) as $news)
					<div class="col-sm-3" style="margin-top: 20px;">
						<div class="inner-lang-news">
							<a href="{{"/$locale/".$news->categorySlug."/".$news->slug}}">
							<div class="category-img">
								<img src='{{showCover($news->cover2)}}' class="img-fluid" alt="">
							</div>
							<div class="date">
								<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}"
								                                                        alt="">{{$news->seen}}</span>
								</p>
							</div>
							<h6>{{$news->title}}</h6>
							</a>
						</div>
					</div>
					@endforeach
					<div id="moreNewsBlock" class="row">

					</div>
					<div
							class="col-sm-12"
							id="showMoreNewsBtnBySearched"
							data-searched="{{$searched}}"
							data-page="-1"
					>
						<div class="show-more" data-toggle="collapse" data-target="#demo45">
							<p id="sh_hi">@lang('list.Показать ещё')</p>
						</div>
					</div>

				</div>
			</div>
		</div>
		<div class="col-sm-12">
			<div class="main-title wow fadeInUp" style="visibility: visible;">
				<h4>@lang('list.ВЫБОР ЧИТАТЕЛЕЙ')</h4>
			</div>
		</div>
		<div class="col-sm-12" id="readersChoiceBlock">
			<div class="main-white-section wow fadeIn" style="visibility: visible;">
				<div class="row">
					@include('categoriesWithMostPopularNews',['categories'=>$categoriesWithMostPopularNews->take(4)])
					<div class="col-sm-12">
						<div id='hiddenByDefaultBlock' style='display:none'>
							<div class="row">
								@include('categoriesWithMostPopularNews',['categories'=>$categoriesWithMostPopularNews->skip(4)->take(4)])
							</div>
						</div>
						<div class="show-more"
						    id="showMoreNewsBtn"
						>
							<p data-type='show'>@lang('list.Показать ещё')</p>
							<p data-type='hide' style='display:none'>@lang('list.Свернуть')</p>
						</div>
					</div>
				</div>
			</div>
		</div>
		<div class="col-sm-12">
			<div class="top-btn" style="display: none;">
				<a onclick="topFunction()"><img src="images/scroll-top.png" alt=""></a>
			</div>
		</div>
	</div>
</div>

@endsection
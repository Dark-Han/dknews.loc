@extends('layout')

@section('main')
<div class="main">

	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="main-title wow slideInUp">
					<h4>@lang('list.Главные новости сегодня')</h4>
				</div>
				<div class="main-white-section wow fadeIn">
					<div class="row">
						<div class="col-xl-9 col-md-9 col-sm-9">
							<div class="row">
								@include('indexPageBlocks.topNews',['topNews'=>$topNews,'locale'=>$locale])
							</div>
						</div>

						<div class="col-sm-3">
							<div class="news-lent-title">
								<h6>
									<a href="/" style="color:#172f47"
									   target="_blank">
										@lang('list.Лента новостей')
									</a>
								</h6>
							</div>
							<div class="side-bar-scroll">
								@foreach ($newsFeedSectionNews as $news)
								<div class="news-lent-item">
									<div class="date">
										<p>{{formatDate($news->date_st)}}<span><img
												src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span>
										</p>
									</div>
									<a href="/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}">{{$news->title}}</a>
								</div>
								@endforeach
							</div>
						</div>
						<div class="col-sm-12">
							<div class="all-lent">
								<a href="/{{$locale}}/all">@lang('list.Все последние новости')</a>
							</div>
						</div>
					</div>
				</div>
			</div>
			<!-- @if(!empty(bannerBySerialNumber(2)))
			<div class="col-sm-12">
				<div class="banner-img wow slideInUp bannerBlock"
				     data-id='{{bannerBySerialNumber(2)->id}}'
				     style="visibility: visible;"
				>
					<a href="{{bannerBySerialNumber(2)->link}}"
					   target="_blank">
						<img src="{{bannerBySerialNumber(2)->cover}}"
						     style="height: 90px;"
						     class="img-fluid"
						     alt=""
						>
					</a>
				</div>
			</div>
			@endif -->

			@include('indexPageBlocks.banners.traurBanners')


			<div class="col-sm-12">
				<div class="main-white-section wow fadeIn popular_sections">
					<div class="row">
						<div class="col-sm-12">
							<div class="row">
								@include('indexPageBlocks.categoriesWithNews',['categories'=>$categories->take(4)])
							</div>
						</div>
						@if(!is_null($categories->skip(4)->first()) AND !$categories->skip(4)->first()->news->isEmpty())
						<div class="col-sm-12">
							<div id="demo" class="collapse">
								<div class="row">
									@include('indexPageBlocks.categoriesWithNews',['categories'=>$categories->skip(4)])
								</div>
							</div>
						</div>
						<div class="col-sm-12" onclick="show_hide('sh_hi')">
							<div class="show-more" data-toggle="collapse" data-target="#demo">
								<p id="sh_hi">@lang('list.Показать ещё')</p>
							</div>
						</div>
						@endif
					</div>
				</div>
			</div>

			@foreach($specificCategories as $i=>$category)
			@include('indexPageBlocks.specificCategory',['category'=>$category])
			@if($specificCategories->first()->id===$category->id)
			@if(!empty(bannerBySerialNumber(6)))
			<div class="col-sm-12">
				<div class="banner-img wow slideInUp bannerBlock"
				     data-id='{{bannerBySerialNumber(6)->id}}'
				     style="visibility: visible;">
					<a href="{{bannerBySerialNumber(6)->link}}"
					   target="_blank">
						<img src="{{bannerBySerialNumber(6)->cover}}"
						     style="height: 90px;"
						     class="img-fluid"
						     alt=""
						>
					</a>
				</div>
			</div>
			@endif
			@endif
			@endforeach

            @if(!is_null($silkAndRoadNews))
			    @include('indexPageBlocks.silkRoadWithJournals')
            @endif

            @if(!is_null($mediaCategories))
			    @include('indexPageBlocks.mediaCategory',['categories'=>$mediaCategories])
            @endif

            @if(!is_null($infographicsNews))
			    @include('indexPageBlocks.infographicsNews',['category'=>$infographicsNews])
            @endif

			@include('indexPageBlocks.mediaPartners')


			<div class="col-sm-12">
				<div class="top-btn" style="display: block;">
					<a onclick="topFunction()"><img src="images/scroll-top.png" alt=""></a>
				</div>
			</div>
			@endsection
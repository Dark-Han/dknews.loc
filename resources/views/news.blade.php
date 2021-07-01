@extends('layout')
@section('main')

<div class="main">
	<div class="container">
		<div class="row">
			<div class="col-sm-12">
				<div class="breadcrumbs wow fadeInLeft">
					<ul>
						<li><a href="/{{$locale}}">Главная</a></li>
						<li>/</li>
						<li><a href="/{{"$locale/$category->slug"}}">{{$category->name}}</a></li>
						<li>/</li>
						<li>{{$innerNews->title}}</li>
					</ul>
				</div>
			</div>
			<div class="col-lg-9  col-sm-8 wow fadeIn" id='newsBlocks'>
				<div class="row"
				    data-date-st="{{$innerNews->date_st}}"
				    data-category-id="{{$innerNews->category->id}}"
				>
                    <div class="main-white-section">
                    					<div class="thin-title">
                    						<h4>{{$innerNews->title}}</h4>
                    					</div>
                    					<div class="inner-news">
                    						<div class="date">
                    							<p>{{formatDate($innerNews->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$innerNews->seen}}</span></p>
                    						</div>
                    					</div>
                    					<div class="inner-text" id='innerNewsText'>
                    						<p>{!!$innerNews->text!!}</p>
                    					</div>
                    				</div>
				</div>
			</div>
			<div class="col-sm-4 wow fadeIn col-lg-3" style="visibility: visible;">
				<div class="main-white-section fixed-block">
					<div class="sidebar-title">
						<h6>Выбор читателей</h6>
					</div>
					<div class="side-bar-scroll">
						@foreach($mostPopularNews as $news)
						<div class="news-lent-item">
							<div class="date">
								<p>{{formatDate($news->date_st)}}<span><img src="{{asset('images/view-icon.png')}}" alt="">{{$news->seen}}</span>
								</p>
							</div>
							<a href="{{"/$locale/$news->categorySlug/".$news->slug}}"
							target="_blank">{{$news->title}}</a>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>

		<script>
		ga( 'set', 'page', location.pathname );
        ga( 'send', 'pageview' );
        //LiveInternet counter
        new Image().src = "//counter.yadro.ru/hit?r"+
        escape(document.referrer)+((typeof(screen)=="undefined")?"":
        ";s"+screen.width+""+screen.height+""+(screen.colorDepth?
        screen.colorDepth:screen.pixelDepth))+";u"+escape(document.URL)+
        ";h"+escape(document.title.substring(0,150))+
        ";"+Math.random();
        //LiveInternet
		</script>
		@endsection
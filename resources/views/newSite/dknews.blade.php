@extends('newSite.layout')
@section('main')
<div class=bd>
			<div class='wrapper maingrid'>
				<div class=r1>
					<img class='lazy' data-src="https://storage.mds.yandex.net/get-canvas-html5/2978047/932e9b49-3aea-49a4-9680-0487932ea305/image.gif" style="display: block;margin: auto;">
				</div>
				<div class=cont1>
					<div class=mainnews>
						@foreach($topNews->take(5) as $news)
						<a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
							<div><img class='lazy' data-src='{{showCover($news->cover2)}}' src='data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7' alt='Картинка'/></div>
							<span>{{$news->title}}</span>
							<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
						</a>
						@endforeach
					</div>
				</div><!--Главные новости-->
				<div class="rm1">
					<img class='lazy' data-src="https://tpc.googlesyndication.com/daca_images/simgad/9661506666447471122" style="display: block;margin:auto;">
				</div>
				<div class=cont2>
					<div class=lasttop>
						<div class=feedtabs>
							<button class='active tab' >ПОСЛЕДНЕЕ</button>
							<button class='tab' >ПОПУЛЯРНОЕ</button>
						</div>
						<ul class=lastfeed>
							@foreach($newsFeedSectionNews as $news)
							<li>
								<a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
							</li>
							@endforeach
						</ul>
						<ul class='hidden topfeed'>
							@foreach($newsFeedSectionNews as $news)
							<li>
								<a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
							</li>
							@endforeach						
						</ul>
						<div class=more>
							<span>Больше новостей</span>
							<a href=''>все последние новости</a>
						</div>
					</div>
					<div class="r2">
						<img class='lazy' data-src="https://storage.mds.yandex.net/get-canvas-html5/2994751/7e9b0ffc-4d4f-417a-94a8-e1f47aafba6f/image.jpg" style="display: block;margin:auto;">
					</div>
				</div><!--Лента новостей-->
				<div class=cont3>
					<div class=dkpaper>
						<img class='dklogo lazy' data-src="{{asset('newSite/images/dk_gazeta_logo.svg')}}" alt='Деловой Казахстан'/>
						<p>Республиканская экономическая газета</p>
						<ul>
							@foreach($readInTheIssueCategory->news as $news)
							<li>
								<a href=''>
									<div><img class='lazy' data-src='{{showCover($news->cover2)}}'/></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
							</li>
							@endforeach						
						</ul>
						<div class=btns>
							<a class="icon-file" href='/{{$locale}}/{{$lastNewspaperLink}}'>Свежий выпуск</a>
							<a class="icon-archive" href='/{{$locale}}/newspapers-archive'>Архив газеты</a>
						</div>
					</div>
				</div><!--Деловой Казахстан-->
				<div class=cont4>
					<div class=silkway>
						<h2>Шёлковый путь</h2>
						<ul>
							@foreach($silkAndRoadNews->news as $news)
							<li>
								<a href='{{"/$locale/$silkAndRoadNews->slug/$news->slug"}}'>
									<div><img class='lazy' data-src='{{showCover($news->cover2)}}'/></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
							</li>	
							@endforeach				
						</ul>
					</div>
						<div class=jblock>
							<h3>Ежемесячные журналы</h3>
							<div class=journals>
								<div class=sr_journals>
									<a class=poster href='/{{$locale}}/journals/silk-and-road/{{$silkAndRoadJournal->for_all_time_serial_number}}/{{$silkAndRoadJournal->for_year_serial_number}}'>
										<img class='lazy' data-src='{{showCover($silkAndRoadJournal->cover)}}' alt='Обложка журнала'/>
									</a>
									<div class=info>
										<img class='jlogo lazy' data-src="{{asset('newSite/images/silk-and-road_logo.svg')}}" alt='Шелковый путь: здоровье'/>
										<div class=btns>
											<a class="icon-file" href='/{{$locale}}/journals/silk-and-road/{{$silkAndRoadJournal->for_all_time_serial_number}}/{{$silkAndRoadJournal->for_year_serial_number}}'>
												Свежий выпуск
											</a>
											<a class="icon-archive" href='{{"/$locale/journals/silk-and-road"}}'>Архив газеты</a>
										</div>
									</div>
								</div>
								<div class=sr_journals>
									<a class=poster href='/{{$locale}}/journals/belt-and-road/{{$beltAndRoadJournal->for_all_time_serial_number}}/{{$beltAndRoadJournal->for_year_serial_number}}'>
										<img class='lazy' data-src='{{showCover($beltAndRoadJournal->cover)}}' alt='Обложка журнала'/>
									</a>
									<div class=info>
										<img class='jlogo lazy' data-src="{{asset('newSite/images/belt-and-road_logo.svg')}}" alt='Belt & Road: на шелковом пути'/>
										<div class=btns>
											<a class=icon-file href='/{{$locale}}/journals/belt-and-road/{{$beltAndRoadJournal->for_all_time_serial_number}}/{{$beltAndRoadJournal->for_year_serial_number}}'>
												Свежий выпуск
											</a>
											<a class=icon-archive href='{{"/$locale/journals/belt-and-road"}}'>Архив газеты</a>
										</div>
									</div>
								</div>
							</div>
						</div>
				</div><!--Шелковый путь-->
				<div class=cont5>
					<div class=hline>
						<h2>Окно в Китай</h2>
						<ul>
							@foreach($windowToChinaCategory->news as $news)
							<li>
								<a href=''>
									<div><img class='lazy' data-src='{{showCover($news->cover2)}}'/></div>
									<span>{{$news->title}}</span>
									<time>{{formatDate($news->date_st)}}</time><i class="icon-eye">{{$news->seen}}</i>
								</a>
							</li>
							@endforeach
						</ul>
					</div>
				</div><!--Окно в Китай-->
				<div class=r3>
					<img class='lazy' data-src='https://www.buhsoft.ru/images/pw/yg970x250.jpg' style='display:block;margin:auto;'/>
				</div>
				<div class=rm3>
					<img class='lazy' data-src='https://storage.mds.yandex.net/get-canvas-html5/895207/3d17785f-f1fe-4238-a809-b7a2912b356e/image.jpg' style='display:block;margin:auto;'/>
				</div>
				<div class=cont6>
					<div class=hline>
						<a class=hlogo href='https://www.chinadaily.com.cn/'><img class='lazy' data-src='{{asset("newSite/images/china_daily_logo.svg")}}' alt='China Daily'/></a>
						<ul class=chinadaily>
							@foreach($chinaDayliRss['news'] as $news)
							<li>
								<a href="{{$news['link']}}">
									<div><img class='lazy' data-src="{{$news['image']}}"/></div>
									<span>{{$news['title']}}</span>
								</a>
							</li>
							@endforeach
						</ul>
					</div>
				</div><!--China Daily-->
				<div class=cont7>
					<div class=partners>
						<span class=btitle><span>МЕДИА</span><i>ПАРТНЕРЫ</i></span>
						<div class=plinks>
							@foreach($mediaPartnersForNewSite as $media)
							<a href='{{$media->link1}}'><img class='lazy' data-src='{{showCover($media->cover)}}'/></a>
							@endforeach
						</div>
					</div>
				</div><!--Медиа партнеры-->
				<div class=cont8></div><!--Фото-->
				<div class=cont9></div><!--Видео-->
				<div class=cont10></div><!--Фондовый рынок-->
			</div>
		</div>	
		@endsection	
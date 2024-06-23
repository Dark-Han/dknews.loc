@extends('newSite.layout')
@section('main')
    <div class=bd>
        <div class='wrapper maingrid'>
            <div class=r1>
                <div id="adfox_163583973105498134">
                </div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.adfoxCode.createAdaptive({
                            ownerId: 392397,
                            containerId: 'adfox_163583973105498134',
                            params: {
                                pp: 'btuu',
                                ps: 'fftk',
                                p2: 'hkau'
                            }
                        }, ['desktop'], {
                            tabletWidth: 1024,
                            phoneWidth: 650,
                            isAutoReloads: false
                        })
                    })
                </script>
            </div>
            <div class=cont1>
                <div class=mainnews>
                    @php
                        if($locale==='ru' OR $locale==='kz'){
                            $topNews=$topNews->take(5);
                        }
                    @endphp

                    @foreach($topNews as $news)
                        <a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
                            <div><img class='lazy' data-src='{{showCover($news->cover1)}}'
                                      src='data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7'
                                      alt='Картинка'/></div>
                            <span>{{$news->title}}</span>
                            <time>{{formatDate($news->date_st)}}</time>
                            <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                        </a>
                    @endforeach
                </div>
            </div><!--Главные новости-->
            <div class="rm1">
                <div id="adfox_16358395880225478"></div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.adfoxCode.createScroll({
                                ownerId: 392397,
                                containerId: 'adfox_16358395880225478',
                                params: {
                                    pp: 'btuv',
                                    ps: 'fftk',
                                    p2: 'hkaw'
                                }
                            },
                            ['tablet', 'phone'], // states
                            {
                                tabletWidth: 1024,
                                phoneWidth: 650,
                                isAutoReloads: false
                            })
                    })
                </script>
            </div>
            <div class=cont2>
                <div class=lasttop>
                    <div class=feedtabs>
                        <button class='active tab'>@lang('list.ПОСЛЕДНЕЕ')</button>
                        <button class='tab'>@lang('list.ПОПУЛЯРНОЕ')</button>
                    </div>
                    <ul class=lastfeed>
                        @foreach($newsFeedSectionNews as $news)
                            <li>
                                <a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
                                    <span>{{$news->title}}</span>
                                    <time>{{formatDate($news->date_st)}}</time>
                                    <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <ul class='hidden topfeed'>
                        @foreach($mostPopularNewsForLastThreeDays as $news)
                            <li>
                                <a href='/{{$locale}}/{{$news->categorySlug}}/{{$news->slug}}'>
                                    <span>{{$news->title}}</span>
                                    <time>{{formatDate($news->date_st)}}</time>
                                    <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <div class=more>
                        <span>@lang('list.Больше новостей')</span>
                        <a href="/{{$locale}}/all">@lang('list.Все последние новости')</a>
                    </div>
                </div>
                <div class="r2">
                    <div id="adfox_163583996710997574"></div>
                    <script>
                        window.yaContextCb.push(() => {
                            Ya.adfoxCode.createScroll({
                                ownerId: 392397,
                                containerId: 'adfox_163583996710997574',
                                params: {
                                    pp: 'btuw',
                                    ps: 'fftk',
                                    p2: 'hkav'
                                }
                            })
                        })
                    </script>
                </div>
            </div><!--Лента новостей-->
            @if($locale==='ru')
                <div class=cont3>
                    <div class=dkpaper>
                        <img class='dklogo lazy' data-src="{{asset('newSite/images/dk_gazeta_logo.svg')}}"
                             alt='Деловой Казахстан'/>
                        <p>@lang('list.Республиканская экономическая газета')</p>
                        <ul>
                            @foreach($readInTheIssueCategory->news as $news)
                                <li>
                                    <a href='/{{$locale}}/{{$readInTheIssueCategory->slug}}/{{$news->slug}}'>
                                        <div><img class='lazy' data-src='{{showCover($news->cover1)}}'/></div>
                                        <span>{{$news->title}}</span>
                                        <time>{{formatDate($news->date_st)}}</time>
                                        <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                        <div class=btns>
                            <a class="icon-file"
                               href='/{{$locale}}/{{$lastNewspaperLink}}'>@lang('list.Свежий выпуск')</a>
                            <a class="icon-archive"
                               href='/{{$locale}}/newspapers-archive'>@lang('list.Архив газеты')</a>
                        </div>
                    </div>
                </div><!--Деловой Казахстан-->
                <div class=cont4>
                    <div class=silkway>
                        <h2>@lang('list.Шёлковый путь')</h2>
                        <ul>
                            @foreach($silkAndRoadNews->news as $news)
                                <li>
                                    <a href='{{"/$locale/$silkAndRoadNews->slug/$news->slug"}}'>
                                        <div><img class='lazy' data-src='{{showCover($news->cover1)}}'/></div>
                                        <span>{{$news->title}}</span>
                                        <time>{{formatDate($news->date_st)}}</time>
                                        <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                    <div class=jblock style="display: flex;flex-direction: column;justify-content: center;">
                        <h3>@lang('list.Ежемесячный журнал')</h3>
                        @if(!is_null($oneBeltOneWay))
                            <div class=journals>
                                <div class=sr_journals>
                                    <a class=poster
                                       href='/{{$locale}}/journals/one-belt-one-way/{{$oneBeltOneWay->for_all_time_serial_number}}/{{$oneBeltOneWay->for_year_serial_number}}'>
                                        <img class='lazy' data-src='{{showCover($oneBeltOneWay->cover)}}'
                                             alt='@lang("list.Обложка журнала")'/>
                                    </a>
                                    <div class=info>
                                        <img class='jlogo lazy' data-src="{{asset('newSite/images/obow.png')}}?v=2"
                                             alt='@lang("list.Один пояс - Один путь")'/>
                                        <div class=btns>
                                            <a class="icon-file"
                                               href='/{{$locale}}/journals/one-belt-one-way/{{$oneBeltOneWay->for_all_time_serial_number}}/{{$oneBeltOneWay->for_year_serial_number}}'>
                                                @lang('list.Свежий выпуск')
                                            </a>
                                            <a class="icon-archive"
                                               href='{{"/$locale/journals/one-belt-one-way"}}'>@lang('list.Архив')</a>
                                        </div>
                                    </div>
                                </div>
                                <!--<style>
                                @media (min-width: 1023px) {
                                    .afr {display: flex;}
                                }
                                </style>
                                <div class=afr >
                                    <a href="https://rus.yidaiyilu.gov.cn/sinosure.htm" style="display: block;margin: auto;width: fit-content;"><img class="lazy" data-src="https://dknews.kz/images/banner4.jpg" src="" style="width: 300px;"></a>
                                    <a target="_blank" class="xian" href="https://dknews.kz/special/0922.pdf" style="margin: 0 16px;display:block;">
                                        <img class="lazy" data-src="https://dknews.kz/special/logo.jpeg" style="width: 100%;" src="">
                                        <span style="color: var(--clr-01);font-weight: bold;text-align: center;display: block;">Спецвыпуск газеты «Деловой Казахстан» Медиакорпорации Китая</span>
                                    </a>
                                </div>-->

                                {{--								<a href="https://rus.yidaiyilu.gov.cn/zgnj.htm" style="display: block;margin: auto;">--}}
                                {{--									<img class="lazy" data-src="https://dknews.kz/images/banner6.jpg" src="" style="width: 100%;display:block;height:auto;">--}}
                                {{--								</a>--}}
                                {{--                                <div>--}}
                                {{--                                    <a target="_blank" href="{{asset('special/xian2023.pdf')}}" style="display: block;width: 100%;padding: 16px;"><img class="lazy" data-src="{{asset('special/logo.jpeg')}}" style="width: 100%;"></a>--}}
                                {{--                                    <a target="_blank" class="xian" href="{{asset('special/dyhanie-kitaya.pdf')}}"><h3>Спецвыпуск</h3></a>--}}
                                {{--                                    <h3 style="font-size: 16px;margin-bottom: 0px">газеты «Деловой Казахстан»</h3>--}}
                                {{--                                    <h3 style="font-size: 16px;margin-bottom: 0px">и</h3>--}}
                                {{--                                    <h3 style="font-size: 16px">Медиакорпорации Китая</h3>--}}
                                {{--									<style>.xian:hover h3{text-decoration: underline;}</style>--}}
                                {{--                                </div>--}}


                                <div class=sr_journals>
                                    <a class=poster href='{{asset('special/dyhanie-kitaya.pdf')}}' target="_blank">
                                        <img class='lazy' data-src='https://dknews.kz/special/dyhanie_kitaya_cover.jpg'
                                             alt='@lang("list.Обложка журнала")'/>
                                    </a>
                                    <div class=info>
                                        <img class='jlogo lazy' data-src="https://dknews.kz/special/logo.jpeg"
                                             alt='@lang("list.Шелковый путь: здоровье")'/>
                                        <div class=btns>
                                            <a class="icon-file" href='{{asset('special/dyhanie-kitaya.pdf')}}'
                                               target="_blank">
                                                Спецвыпуск газеты «Деловой Казахстан» и Медиакорпорации Китая
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                {{--								<div class=sr_journals>--}}
                                {{--									<a class=poster href='/{{$locale}}/journals/belt-and-road/{{$beltAndRoadJournal->for_all_time_serial_number}}/{{$beltAndRoadJournal->for_year_serial_number}}'>--}}
                                {{--										<img class='lazy' data-src='{{showCover($beltAndRoadJournal->cover)}}' alt='@lang("list.Обложка журнала")'/>--}}
                                {{--									</a>--}}
                                {{--									<div class=info>--}}
                                {{--										<img class='jlogo lazy' data-src="{{asset('newSite/images/belt-and-road_logo.svg')}}" alt='@lang("list.Belt & Road: на шелковом пути")'/>--}}
                                {{--										<div class=btns>--}}
                                {{--											<a class=icon-file href='/{{$locale}}/journals/belt-and-road/{{$beltAndRoadJournal->for_all_time_serial_number}}/{{$beltAndRoadJournal->for_year_serial_number}}'>--}}
                                {{--												@lang('list.Свежий выпуск')--}}
                                {{--											</a>--}}
                                {{--											<a class=icon-archive href='{{"/$locale/journals/belt-and-road"}}'>@lang('list.Архив')</a>--}}
                                {{--										</div>--}}
                                {{--									</div>--}}
                                {{--								</div>--}}
                            </div>
                        @endif
                    </div>
                </div><!--Шелковый путь-->
                <div class=cont5>
                    <div class=hline>
                        <h2>@lang('list.Окно в Китай')</h2>
                        <ul>
                            @foreach($windowToChinaCategory->news as $news)
                                <li>
                                    <a href='/{{$locale}}/{{$windowToChinaCategory->slug}}/{{$news->slug}}'>
                                        <div><img class='lazy' data-src='{{showCover($news->cover1)}}'/></div>
                                        <span>{{$news->title}}</span>
                                        <time>{{formatDate($news->date_st)}}</time>
                                        <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div><!--Окно в Китай-->
            @endif

            @if($locale==='kz')
                <div class=cont3>
                    <div class=dkpaper>
                        <h2 style="text-align: center;">{{$xinhuaInKazakh->name}}</h2>
                        <ul>
                            @foreach($xinhuaInKazakh->news as $news)
                                <li>
                                    <a href='/{{$locale}}/{{$xinhuaInKazakh->slug}}/{{$news->slug}}'>
                                        <div><img class='lazy' data-src='{{showCover($news->cover1)}}'/></div>
                                        <span>{{$news->title}}</span>
                                        <time>{{formatDate($news->date_st)}}</time>
                                        <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div><!--Деловой Казахстан-->
                <div class=cont5>
                    <div class=hline>
                        <h2>{{$worldsNews->name}}</h2>
                        <ul>
                            @foreach($worldsNews->news as $news)
                                <li>
                                    <a href='/{{$locale}}/{{$worldsNews->slug}}/{{$news->slug}}'>
                                        <div><img class='lazy' data-src='{{showCover($news->cover1)}}'/></div>
                                        <span>{{$news->title}}</span>
                                        <time>{{formatDate($news->date_st)}}</time>
                                        <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <div class=r3>
                <div id="adfox_163584003853345921"></div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.adfoxCode.createScroll({
                                ownerId: 392397,
                                containerId: 'adfox_163584003853345921',
                                params: {
                                    pp: 'btux',
                                    ps: 'fftk',
                                    p2: 'hkax'
                                }
                            },
                            ['desktop'], // states
                            {
                                tabletWidth: 1024,
                                phoneWidth: 650,
                                isAutoReloads: false
                            })
                    })
                </script>
            </div>
            <div class=rm3>
                <!--DK RM3 300x250-->
                <div id="adfox_163584015916899117"></div>
                <script>
                    window.yaContextCb.push(() => {
                        Ya.adfoxCode.createScroll({
                                ownerId: 392397,
                                containerId: 'adfox_163584015916899117',
                                params: {
                                    pp: 'btuy',
                                    ps: 'fftk',
                                    p2: 'hkay'
                                }
                            },
                            ['tablet', 'phone'], // states
                            {
                                tabletWidth: 1024,
                                phoneWidth: 650,
                                isAutoReloads: false
                            })
                    })
                </script>
            </div>
            <div class=cont6>
                <!--

				<style>
				.bricks_logo .logo_w {display:none;}
				.bricks_logo .logo_b {display:block;}
				.dark .bricks_logo .logo_b {display:none!important;}
				.dark .bricks_logo .logo_w {display:block!important;}
				</style>
					<div class=cont6>
						<div class=hline>
							<a class='hlogo bricks_logo' href='https://tvbrics.com/'>
								<img class='logo_b lazy' data-src='https://dknews.kz/newSite/images/brics_b.svg' alt='China Daily'/>
								<img class='logo_w lazy' style="display:none;" data-src='https://dknews.kz/newSite/images/brics_w.svg' alt='China Daily'/>
							</a>
							<ul class=chinadaily>
                                @foreach($tvbricksNews as $tvNews)
                    <li>
                        <a target="_blank" href="{{$tvNews['link']}}">
										<div><img class='lazy' data-src="{{$tvNews['image']}}"/></div>
										<span>{{$tvNews['title']}}</span>
									</a>
								</li>

                @endforeach
                </ul>
            </div>
        </div>-->
                <div class=hline>
                    <a class=hlogo href='https://www.chinadaily.com.cn/'><img class='lazy'
                                                                              data-src='{{asset("newSite/images/china_daily_logo.svg")}}'
                                                                              alt='China Daily'/></a>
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
                    <span class=btitle><span>@lang('list.МЕДИА')</span><i>@lang('list.ПАРТНЕРЫ')</i></span>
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

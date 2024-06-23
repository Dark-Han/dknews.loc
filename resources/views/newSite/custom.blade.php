@extends('newSite.layout')
@section('main')
    <div class=bd>
        <div class='wrapper col2grid'>
            <div class=r1>
                <div id="adfox_163583973105498134"></div>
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
            <div class=content>
                <div class=divider>
                    <div class="common">
                        <div class="speedbar">
                            <div class="over">
									<span itemscope itemtype="https://schema.org/BreadcrumbList">
										<span itemprop="itemListElement" itemscope
                                              itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="1">
											@if($locale==='ru')
                                                <a href="https://dknews.kz" itemprop="item">
											@else
                                                        <a href="https://dknews.kz/{{$locale}}" itemprop="item">
											@endif
												<span itemprop="name">@lang('list.Главная')</span>
											</a>
										</span> »
										<span itemprop="itemListElement" itemscope
                                              itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
												<span itemprop="name">{{$title}}</span>
										</span>
									</span>
                            </div>
                        </div>
                        <div class=cpage>
                            {!!$text!!}
                        </div>
                    </div>
                    <div class="aside">
                        <div class='sticky'>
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
                            <div class="rnews">
                                <span class=bname>@lang('list.Сейчас читают')</span>
                                <ul>
                                    @foreach($mostPopularNews->take(5) as $news)
                                        <li>
                                            <a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
                                                <div><img class="lazy" data-src="{{$news->cover1}}"
                                                          src="data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7">
                                                </div>
                                                <span>{{$news->title}}</span>
                                                <time>{{formatDate($news->date_st)}}</time>
                                                <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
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
                </div>
            </div>
        </div>
    </div>
@endsection

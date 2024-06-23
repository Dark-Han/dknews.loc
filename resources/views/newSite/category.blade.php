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
												<span itemprop="name">@lang('list.Новости')</span>
											</a>
										</span> »
										<span itemprop="itemListElement" itemscope
                                              itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
												<span itemprop="name">{{$category->name}}</span>
										</span>
									</span>
                            </div>
                        </div>
                        <h1>{{$category->name}}</h1>
                        <div class="items">
                            @foreach($categoryNews as $news)

                                @php
                                    if(in_array($news->id,[235223,235224])){
                                        continue;
                                    }
                                @endphp



                                <a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}' class=item>
                                    <div><img class="" data-src="{{showCover($news->cover1)}}"
                                              src="{{showCover($news->cover1)}}"></div>
                                    <span>{{$news->title}}</span>
                                    <time>{{formatDate($news->date_st)}}</time>
                                    <i class="icon-eye">{{increaseNewsSeenForNTimes($news->seen)}}</i>
                                </a>
                            @endforeach
                        </div>
                        @if($category->name==='Фондовый рынок')
                            <style>
                                .more {
                                    display: none !important;
                                }
                            </style>
                        @endif
                        <div class=more>
								<span data-page="0" data-category-slug='{{$category->slug}}' onclick='showMoreNews()'>
									@lang('list.Показать ещё')
								</span>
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
                                    @foreach($categoryTopNews->take(5) as $news)
                                        <li>
                                            <a href='{{"/$locale/".$news->categorySlug."/".$news->slug}}'>
                                                <div><img class="" data-src="{{showCover($news->cover1)}}"
                                                          src="{{showCover($news->cover1)}}"></div>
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

    <script>
        async function showMoreNews() {
            let showMoreButton = event.target
            let page = Number(event.target.getAttribute('data-page'))

            let categorySlug = event.target.getAttribute('data-category-slug')

            let locale = "{{$locale}}";
            let params = new URLSearchParams({
                page: page,
                perPage: 18,
                categorySlug: categorySlug,
                localization: locale
            })

            let response = await fetch('/category/getNewsByPage?' + params)

            if (response.ok) {
                let json = await response.json()
                showMoreButton.setAttribute('data-page', page + 1)
                document.getElementsByClassName('items')[0].innerHTML += json.view
            } else {
                alert("Ошибка HTTP: " + response.status);
            }

        }
    </script>
@endsection

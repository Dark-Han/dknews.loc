@extends('newSite.layout')
@section('main')
    <style>
        .gsc-above-wrapper-area {
            border-bottom: none !important;
        }

        .gsc-webResult.gsc-result {
            border: none !important;
        }

        #___gcse_0 .gs-visibleUrl-breadcrumb {
            color: var(--clr-04) !important;
            margin: 4px 0px;
        }

        #___gcse_0 .gs-visibleUrl-breadcrumb span {
            color: var(--clr-04) !important;
        }

        .gs-web-image-box, .gs-promotion-image-box {
            padding: 3px 0 0 0;
            margin-right: 16px;
            width: 90px !important;
        }

        img.gs-image {
            border: 1px solid var(--b-10) !important;
            max-width: 90px !important;
        }

        .gs-result .gs-image, .gs-result .gs-promotion-image {
            border: none !important;
        }

        .gsc-webResult.gsc-result {
            border: none !important;
            border-bottom: 2px dotted var(--clr-b1) !important;
            padding: 8px 0 16px 0 !important;
        }

        .gs-webResult .gs-snippet, .gs-fileFormatType {
            opacity: 0.75;
            font-size: 14px;
        }

        .gs-title:hover {
            text-decoration: underline;
        }

        #___gcse_0 .gsc-control-cse .gsc-option-menu-container div {
            color: #000 !important;
        }

        #___gcse_0 .gs-no-results-result .gs-snippet, .gs-error-result .gs-snippet {
            color: #000 !important;
        }
    </style>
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
											<a href="https://dknews.kz/ru" itemprop="item">
												<span itemprop="name">@lang('list.Новости')</span>
											</a>
										</span> »
										<span itemprop="itemListElement" itemscope
                                              itemtype="https://schema.org/ListItem">
											<meta itemprop="position" content="2">
												<span itemprop="name">@lang('list.Поиск')</span>
										</span>
									</span>
                            </div>
                        </div>
                        <h1>@lang('list.Результаты поиска:') {{$searched}}</h1>
                        <p>
                            <script async="" src="https://cse.google.com/cse.js?cx=d706682b651374711">
                            </script>
                        </p>
                        <div class="gcse-searchresults-only"></div>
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
                                    @foreach($topNews as $news)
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

            let searched = event.target.getAttribute('data-searched')

            let locale = "{{$locale}}";
            let params = new URLSearchParams({
                page: page,
                searched: searched
            })

            let response = await fetch('/' + locale + '/search/getNewsByPage?' + params)

            if (response.ok) {
                let json = await response.json()
                if (json.view !== "") {
                    showMoreButton.setAttribute('data-page', page + 1)
                    document.getElementsByClassName('items')[0].innerHTML += json.view
                    return
                }
                showMoreButton.style.display = "none"
            } else {
                alert("Ошибка HTTP: " + response.status);
            }

        }
    </script>
@endsection

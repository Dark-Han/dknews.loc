@extends('newSite.layout')
<style>
    .author-list-item {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        padding: 32px 16px;
        border-bottom: 1px solid rgba(41, 45, 57, 0.1);
    }
    .author-list-item_image {
        width: 124px;
        height: 124px;
        margin: 0 24px 0 0;
        border-radius: 50%;
        background: no-repeat 50% / cover;
        overflow: hidden;
        background-position: 0 0;
    }
    .author-list_data {
        width: auto;
    }

    .author-list_name,
    .job-item_title a {
        display: block;
        margin: 0 0 16px;
        color: #000;
        font-size: 24px;
        text-decoration: none;
        font-weight: bold;
    }

    .author-list_pos{
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        font-size: 16px;
        color: #000;
    }

    .author-list_pos{
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        font-size: 16px;
    }

    .author-list-desc_itm summary {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        margin: 0 0 12px;
        color: rgba(41, 45, 57, 0.7);
    }

    .author-list-desc_itm summary img{
        width: 100%;
        height: 100%;
        max-width: 24px;
        max-height: 24px;
    }

    .author-list-desc_itm {
        padding: 16px;
        border-bottom: 1px solid rgba(41, 45, 57, 0.1);
    }

    .subhead {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        -webkit-box-align: center;
        -ms-flex-align: center;
        align-items: center;
        margin: 20px 0;
    }

    @media screen and (max-width: 640px) {
        .author-list-item_image {
            width: 60px;
            height: 60px;
            margin-right: 10px;
        }
    }
</style>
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
												<span itemprop="name">{{$author->full_name}}</span>
										</span>
									</span>
                            </div>
                        </div>
                        <div class="author-list-item male">
                            <div class="author-list-item_image" style="background-image: url({{asset('storage/'.$author->avatar)}})" ;="">
                            </div>

                            <div class="author-list_data">
                                <a class="author-list_name" href="#">
                                    {{$author->full_name}}
                                </a>


                                <div class="author-list_meta">
                                    <a href="#" class="author-list_title">
                                        <span class="author-list_pos">Корреспондент</span></a>
                                </div>
                            </div>
                        </div>
                        <div class="author-list-desc">
                            <details class="author-list-desc_itm" open="">
                                <summary><img src="/newSite/images/author-bio.svg">&nbsp;Биография автора</summary>
                                <p>{{$author->biography}}</p>
                            </details>
                            <details class="author-list-desc_itm" open="">
                                <summary><img src="/newSite/images/author-edu.svg">&nbsp;Образование</summary>
                                <p>{{$author->education}}</p>
                            </details>
                            <details class="author-list-desc_itm" open="">
                                <summary><img src="/newSite/images/author-awards.svg">&nbsp;Сертификаты и награды</summary>
                                <p>{{$author->certificates_and_awards}}</p>
                            </details>
                        </div>
                        <h2 class="subhead">
                            Статьи
                        </h2>
                        <div class="items">
                            @foreach($authorNews as $news)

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
                        @if($showMoreNewsButton)
                            <div class=more>
								<span data-page="0" data-author-id='{{$author->id}}' onclick='showMoreNews()'>
									@lang('list.Показать ещё')
								</span>
                            </div>
                        @endif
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
                                    @foreach($topNews->take(5) as $news)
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

            let authorId = event.target.getAttribute('data-author-id')

            let locale = "{{$locale}}";
            let params = new URLSearchParams({
                page: page,
                perPage: 18,
                authorId: authorId,
                localization: locale
            })

            let response = await fetch('/author/getNewsByPage?' + params)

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

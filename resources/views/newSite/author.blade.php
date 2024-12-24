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

    .author-list_pos {
        display: -webkit-box;
        display: -ms-flexbox;
        display: flex;
        font-size: 16px;
        color: #000;
    }

    .author-list_pos {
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

    .author-list-desc_itm summary img {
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

    .dark a, p, summary, span, h2 {
        color: var(--clr-03) !important;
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
                            <div class="author-list-item_image"
                                 style="background-image: url({{asset('storage/'.$author->avatar)}})" ;="">
                            </div>

                            <div class="author-list_data">
                                <a class="author-list_name" href="#">
                                    {{$author->full_name}}
                                </a>
                                @if(!empty($author->position_id))
                                    <div class="author-list_meta">
                                        <a href="#" class="author-list_title">
                                            <span class="author-list_pos">{{$author->position->name}}</span></a>
                                    </div>
                                @endif
                            </div>
                        </div>
                        <div class="author-list-desc">
                            @if(!empty($author->biography))
                                <div class="author-list-desc_itm">
                                    <summary>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <rect width="24" height="24" fill="white" fill-opacity="0.01"
                                                  style="mix-blend-mode:multiply"/>
                                            <path
                                                d="M12 6C11.2583 6 10.5333 6.21993 9.91662 6.63199C9.29993 7.04404 8.81928 7.62971 8.53546 8.31494C8.25163 9.00016 8.17736 9.75416 8.32206 10.4816C8.46675 11.209 8.82391 11.8772 9.34835 12.4017C9.8728 12.9261 10.541 13.2833 11.2684 13.4279C11.9958 13.5726 12.7498 13.4984 13.4351 13.2145C14.1203 12.9307 14.706 12.4501 15.118 11.8334C15.5301 11.2167 15.75 10.4917 15.75 9.75C15.75 8.75544 15.3549 7.80161 14.6517 7.09835C13.9484 6.39509 12.9946 6 12 6ZM12 12C11.555 12 11.12 11.868 10.75 11.6208C10.38 11.3736 10.0916 11.0222 9.92128 10.611C9.75098 10.1999 9.70642 9.7475 9.79324 9.31105C9.88005 8.87459 10.0943 8.47368 10.409 8.15901C10.7237 7.84434 11.1246 7.63005 11.5611 7.54323C11.9975 7.45642 12.4499 7.50097 12.861 7.67127C13.2722 7.84157 13.6236 8.12996 13.8708 8.49997C14.118 8.86998 14.25 9.30499 14.25 9.75C14.2493 10.3465 14.0121 10.9184 13.5903 11.3402C13.1684 11.7621 12.5965 11.9993 12 12Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                            <path
                                                d="M12 1.5C9.9233 1.5 7.89323 2.11581 6.16652 3.26957C4.4398 4.42332 3.09399 6.0632 2.29927 7.98182C1.50455 9.90045 1.29661 12.0116 1.70176 14.0484C2.1069 16.0852 3.10693 17.9562 4.57538 19.4246C6.04383 20.8931 7.91476 21.8931 9.95156 22.2982C11.9884 22.7034 14.0996 22.4955 16.0182 21.7007C17.9368 20.906 19.5767 19.5602 20.7304 17.8335C21.8842 16.1068 22.5 14.0767 22.5 12C22.4969 9.21619 21.3896 6.5473 19.4212 4.57884C17.4527 2.61039 14.7838 1.50314 12 1.5ZM7.5 19.7824V18.75C7.50066 18.1535 7.73792 17.5815 8.15974 17.1597C8.58155 16.7379 9.15347 16.5007 9.75 16.5H14.25C14.8465 16.5007 15.4185 16.7379 15.8403 17.1597C16.2621 17.5815 16.4993 18.1535 16.5 18.75V19.7824C15.1344 20.5798 13.5814 21 12 21C10.4186 21 8.86563 20.5798 7.5 19.7824ZM17.9944 18.6944C17.9795 17.7105 17.5786 16.772 16.8782 16.0809C16.1778 15.3899 15.2339 15.0017 14.25 15H9.75C8.76608 15.0017 7.8222 15.3899 7.1218 16.0809C6.42139 16.772 6.02054 17.7105 6.00563 18.6944C4.64555 17.4799 3.68643 15.881 3.25526 14.1093C2.82408 12.3377 2.9412 10.4769 3.59111 8.77324C4.24101 7.06963 5.39304 5.6036 6.89466 4.56927C8.39627 3.53495 10.1766 2.98112 12 2.98112C13.8234 2.98112 15.6037 3.53495 17.1054 4.56927C18.607 5.6036 19.759 7.06963 20.4089 8.77324C21.0588 10.4769 21.1759 12.3377 20.7448 14.1093C20.3136 15.881 19.3545 17.4799 17.9944 18.6944Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                        </svg>
                                        &nbsp;Биография автора
                                    </summary>
                                    <p>{{$author->biography}}</p>
                                </div>
                            @endif
                            @if(!empty($author->education))
                                <div class="author-list-desc_itm">
                                    <summary>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="none"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <rect width="24" height="24" fill="currentColor" fill-opacity="0.01"
                                                  style="mix-blend-mode:multiply"/>
                                            <path
                                                d="M19.5 22.5H18V20.25C17.9988 19.2558 17.6034 18.3027 16.9004 17.5996C16.1973 16.8966 15.2442 16.5012 14.25 16.5H9.75C8.7558 16.5012 7.80265 16.8966 7.09964 17.5996C6.39664 18.3027 6.00117 19.2558 6 20.25V22.5H4.5V20.25C4.50163 18.8581 5.05527 17.5237 6.03949 16.5395C7.0237 15.5553 8.35811 15.0016 9.75 15H14.25C15.6419 15.0016 16.9763 15.5553 17.9605 16.5395C18.9447 17.5237 19.4984 18.8581 19.5 20.25V22.5Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                            <path
                                                d="M3.75 4.5C3.55109 4.5 3.36032 4.57902 3.21967 4.71967C3.07902 4.86032 3 5.05109 3 5.25V12H4.5V5.25C4.5 5.05109 4.42098 4.86032 4.28033 4.71967C4.13968 4.57902 3.94891 4.5 3.75 4.5Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                            <path
                                                d="M3 1.5V3H6.75V8.25C6.75 9.64239 7.30312 10.9777 8.28769 11.9623C9.27226 12.9469 10.6076 13.5 12 13.5C13.3924 13.5 14.7277 12.9469 15.7123 11.9623C16.6969 10.9777 17.25 9.64239 17.25 8.25V3H21V1.5H3ZM8.25 3H15.75V5.25H8.25V3ZM12 12C11.0054 12 10.0516 11.6049 9.34835 10.9017C8.64509 10.1984 8.25 9.24456 8.25 8.25V6.75H15.75V8.25C15.75 9.24456 15.3549 10.1984 14.6517 10.9017C13.9484 11.6049 12.9946 12 12 12Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                        </svg>&nbsp;Образование
                                    </summary>
                                    <p>{{$author->education}}</p>
                                </div>
                            @endif
                            @if(!empty($author->certificates_and_awards))
                                <div class="author-list-desc_itm">
                                    <summary>
                                        <svg width="24" height="24" viewBox="0 0 24 24" fill="currentColor"
                                             xmlns="http://www.w3.org/2000/svg">
                                            <rect width="24" height="24" fill="currentColor" fill-opacity="0.01"
                                                  style="mix-blend-mode:multiply"/>
                                            <path
                                                d="M19.5 5.25H18V4.5C17.9995 4.10232 17.8414 3.72105 17.5602 3.43984C17.279 3.15864 16.8977 3.00046 16.5 3H7.5C7.10232 3.00046 6.72105 3.15864 6.43984 3.43984C6.15864 3.72105 6.00046 4.10232 6 4.5V5.25H4.5C4.10232 5.25046 3.72105 5.40864 3.43984 5.68984C3.15864 5.97105 3.00046 6.35232 3 6.75V9C3.00089 9.79538 3.31725 10.5579 3.87967 11.1203C4.44208 11.6827 5.20462 11.9991 6 12H6.2415C6.55401 13.1481 7.19405 14.1803 8.08346 14.9706C8.97287 15.7609 10.0732 16.2752 11.25 16.4506V19.5H7.5V21H16.5V19.5H12.75V16.4483C13.9421 16.3009 15.0621 15.7976 15.9639 15.0041C16.8656 14.2106 17.5072 13.1637 17.805 12H18C18.7954 11.9991 19.5579 11.6827 20.1203 11.1203C20.6828 10.5579 20.9991 9.79538 21 9V6.75C20.9995 6.35232 20.8414 5.97105 20.5602 5.68984C20.2789 5.40864 19.8977 5.25046 19.5 5.25ZM6 10.5C5.60232 10.4995 5.22105 10.3414 4.93984 10.0602C4.65864 9.77895 4.50046 9.39768 4.5 9V6.75H6V10.5ZM16.5 10.5C16.5 11.1027 16.3789 11.6992 16.144 12.2542C15.9091 12.8091 15.5651 13.3113 15.1324 13.7308C14.6997 14.1503 14.1872 14.4786 13.6252 14.6963C13.0632 14.9139 12.4632 15.0165 11.8609 14.9978C10.6665 14.9237 9.5467 14.392 8.73445 13.5132C7.92219 12.6345 7.48004 11.4764 7.5 10.2799V4.5H16.5V10.5ZM19.5 9C19.4995 9.39768 19.3414 9.77895 19.0602 10.0602C18.779 10.3414 18.3977 10.4995 18 10.5V6.75H19.5V9Z"
                                                fill="currentColor" fill-opacity="0.5"/>
                                        </svg>
                                        &nbsp;Сертификаты и награды
                                    </summary>
                                    <p>{{$author->certificates_and_awards}}</p>
                                </div>
                            @endif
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

@extends('newSite.layout')

@section('main')
    <style>
        .main_author {
            -webkit-box-align: center;
            -ms-flex-align: center;
            align-items: center;
        }

        .main_author_item {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            margin: 0 50px 0 0;
        }

        .main_author_item_photo {
            width: 56px;
            height: 56px;
            margin: 0 16px 0 0;
            border-radius: 50%;
            overflow: hidden;
        }

        .main_author_item_photo img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        .main_author_item_name {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            -webkit-box-orient: vertical;
            -webkit-box-direction: normal;
            -ms-flex-direction: column;
            flex-direction: column;
            -webkit-box-pack: center;
            -ms-flex-pack: center;
            /*justify-content: center;*/
            line-height: 1.5;
            color: #000000;
        }

        .main_author_item_name a {
            color: #000 !important;
            font-weight: 700;
        }

        .main_author_item_name a:hover {
            text-decoration: underline;
            border: none !important;
            text-decoration: none;
        }

        .content_tags {
            display: -webkit-box;
            display: -ms-flexbox;
            display: flex;
            margin: 36px 0;
            font-family: Inter Medium;
            font-size: 14px;
            -ms-flex-wrap: wrap;
            flex-wrap: wrap;
        }

        .content_tags span {
            margin: 0 12px 12px 0;
            padding: 6px 14px;
            border-radius: 5px;
            background: #f2fbf2;
        }

        .content_tags span a {
            border: none;
            color: #000 !important;
        }

        .content_tags span a:hover {
            text-decoration: none;
            border: none;
        }

        .dark .newsInfo .icon-eye {
            color: #fff;
        }

        .dark .main_author_item_name a {
            color: #fff !important;
        }

        .dark .main_author_item_name {
            color: #fff !important;
        }

        @media screen and (max-width: 640px) {
            .main_author_item_photo {
                min-width: 36px;
                min-height: 36px;
                max-width: 36px;
                max-height: 36px;
            }

            .main_author_item {
                margin: 0
            }
        }
    </style>
    <div class=bd>
        <div class='wrapper col2grid'>
            <!--<div class=r1>
                        <div id="adfox_163583973105498134"></div>
                        <script>
                            window.yaContextCb.push(()=>{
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
                    </div>-->
            <style>
                .rm1 a {
                    border: none;
                }

                .rm1 a img {
                    margin: auto;
                }
            </style>
            <div class="newsline">
                <script>
                    let rectheme = localStorage.getItem("theme");
                    if (rectheme === null && document.body.classList.contains("dark")) rectheme = "dark";
                </script>
                <div class=newsitem id="news_{{$innerNews->id}}">
                    <div class="postIntro" style="overflow:hidden;">
                        <div class="speedbar">
                            <div class="over">
							<span itemscope="" itemtype="https://schema.org/BreadcrumbList">
								<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
									<meta itemprop="position" content="1">
									@if($locale==='ru')
                                        <a href="https://dknews.kz" itemprop="item">
										@else
                                                <a href="https://dknews.kz/{{$locale}}" itemprop="item">
											@endif
											<span itemprop="name">@lang('list.Новости')</span>
										</a>
								</span> »
								<span itemprop="itemListElement" itemscope="" itemtype="https://schema.org/ListItem">
									<meta itemprop="position" content="2">
									<a href="{{asset("$locale/".$innerNews->category->slug)}}" itemprop="item">
										<span itemprop="name">{{$innerNews->category->name}}</span>
									</a>
								</span>
							</span>
                            </div>
                        </div>
                        @if($innerNews->category->id===85)
                            <style>
                                .ffpl {
                                    width: 200px;
                                    margin-top: 12px;
                                    display: block;
                                }

                                .ffpl img {
                                }

                                @media (min-width: 1023px) {
                                    .ffpl {
                                        width: 300px;
                                        float: right;
                                        margin-top: 16px;
                                    }

                                    .ffpl img {
                                    }
                                }
                            </style>
                            <a target=_blank class="ffpl"
                               href="https://ffin.kz/?utm_source=delovoi_kazakhstan&utm_medium=widget&utm_campaign=Global_mkting_2022_widget_delovoi_kazakhstan">
                                <img class='lazy' data-src="https://dknews.kz/newSite/images/fflogo_new.svg"
                                     src='data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7'>
                            </a>
                        @endif
                        <h1>{{$innerNews->title}}</h1>
                    </div>
                    <div class="divider">
                        <div class="postBody">
                            <div class='newsInfo'>
                                <div>
                                    <time class='icon-time'
                                          datetime="{{date_format(date_create($innerNews->date_st),'c')}}">{{formatDate($innerNews->date_st)}}</time>
                                    <span class="icon-eye">{{increaseNewsSeenForNTimes($innerNews->seen)}}</span>
                                </div>
                                @if(!is_null($innerNews->author))
                                    <div class="main_author">
                                        <div class="main_author_item">
                                            <div class="main_author_item_photo">
                                                <img src="{{asset('storage/'.$innerNews->author->avatar)}}">
                                            </div>
                                            <span class="main_author_item_name">
                                            <a href="/{{$locale}}/authors/{{$innerNews->author->full_name}}">{{$innerNews->author->full_name}}</a>
                                                @if(!is_null($innerNews->author->position))
                                                    {{$innerNews->author->position->name}}
                                                @endif
                                        </span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                            @if($innerNews->category->id===69)
                                <div class="mainpic" style="display: none;">
                                    @else
                                        <div class="mainpic">
                                            @endif
                                            <picture>
                                                <source srcset="{{$innerNews->cover2}}" media="(min-width: 651px)">
                                                </source>
                                                <source srcset="{{$innerNews->cover1}}" media="(max-width: 650px)">
                                                </source>
                                                <img src="{{$innerNews->cover_initial}}" alt=''/>
                                            </picture>
                                            @if(!is_null($innerNews->cover_signature))
                                                <span>@lang('list.Фото'): {{$innerNews->cover_signature}}</span>
                                            @endif
                                        </div>
                                        <div class=text>
                                            @if(is_null($innerNews->text_without_cover))
                                                {!!$innerNews->text!!}
                                            @else
                                                {!!$innerNews->text_without_cover!!}
                                            @endif
                                            @if($innerNews->tags->isNotEmpty())
                                                <div id="comm" class="content_tags">
                                                    @foreach($innerNews->tags as $tag)
                                                        <span><a
                                                                href="/{{$locale}}/tags/{{$tag->tag}}">{{$tag->tag}}</a></span>
                                                    @endforeach
                                                </div>
                                            @endif
                                        </div>
                                        @if($locale==='ru')
                                            <div class="subscribe-dk">
                                                <a target="_blank"
                                                   href="https://news.google.com/publications/CAAqBwgKMK66rQswu8XFAw?hl=ru&gl=RU&ceid=RU%3Aru">
                                                    <span>Подписывайтесь на нас в Google News</span><img class=lazy
                                                                                                         data-src="/newSite/images/Google_News_icon.svg"
                                                                                                         src="data:image/gif;base64,R0lGODlhEAAJAIAAAP///wAAACH5BAEAAAEALAAAAAAQAAkAAAIKjI+py+0Po5yUFQA7"
                                                                                                         alt="Google news icon">
                                                </a>
                                            </div>
                                        @endif
                                        <div class="readBlock">
                                            <div id="adfox_163613062109763358_{{$innerNews->id}}"></div>
                                            <script>
                                                window.yaContextCb.push(() => {
                                                    Ya.adfoxCode.createScroll({
                                                        ownerId: 392397,
                                                        containerId: 'adfox_163613062109763358_{{$innerNews->id}}',
                                                        params: {
                                                            pp: 'btxy',
                                                            ps: 'fftk',
                                                            p2: 'gqqu'
                                                        },
                                                        insertionCodeParams: {
                                                            additionalClasses: [rectheme]
                                                        }
                                                    })
                                                })
                                            </script>
                                        </div>
                                        <script>
                                            function loadComm() {
                                                var aiscr = document.getElementById("ainewsVoice");
                                                if (typeof (aiscr) == 'undefined' || aiscr == null) {
                                                    const ainewsVoice = document.createElement("script");
                                                    ainewsVoice.src = "https://voice.b2b.ainews.kz/widget/build/bundle.js";
                                                    ainewsVoice.async = true;
                                                    ainewsVoice.id = "ainewsVoice";
                                                    document.body.appendChild(ainewsVoice);
                                                }

                                                if (currentTheme === null) {
                                                    if (prefersDarkScheme.matches) {
                                                        window.ainews_voice_color_theme = window.ainews_voice_color_theme || [];
                                                        window.ainews_voice_color_theme.push('dark');
                                                    }
                                                } else {
                                                    if (currentTheme == "dark") {
                                                        window.ainews_voice_color_theme = window.ainews_voice_color_theme || [];
                                                        window.ainews_voice_color_theme.push('dark');
                                                    } else {
                                                        window.ainews_voice_color_theme = window.ainews_voice_color_theme || [];
                                                        window.ainews_voice_color_theme.push('light');
                                                    }
                                                }


                                                window.ainews_voice_settings = window.ainews_voice_settings || [];
                                                @if($locale==='kz')
                                                window.ainews_voice_settings.push({
                                                    page_id: '{{$innerNews->id}}',
                                                    widget_id: '87acc4d8-31eb-41d8-b9f3-e81ee8b2dd5b',
                                                    targetElement: '#voice_div_{{$innerNews->id}}',
                                                });
                                                @endif
                                                @if($locale==='ru')
                                                window.ainews_voice_settings.push({
                                                    page_id: '{{$innerNews->id}}',
                                                    widget_id: 'eebf0b48-1eaa-48e1-931b-b33b692e127b',
                                                    targetElement: '#voice_div_{{$innerNews->id}}',
                                                });
                                                @endif

                                            }
                                        </script>
                                        <div class="ainewsComm" id='voice_div_{{$innerNews->id}}'></div>
                                </div>
                                <div class='aside'>
                                    <div class='sticky'>
                                        <div class='share'>
                                            <span class='icon-shortcut'>@lang('list.Поделиться новостью')</span>
                                            <div>
                                                @php
                                                    $shareLink=asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug);
                                                @endphp
                                                <a href='http://www.facebook.com/sharer/sharer.php?u={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'
                                                   class="icon-fb"></a>
                                                <a href='whatsapp://send?text={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'
                                                   class="icon-wa"></a>
                                                <a href='http://twitter.com/share?text={{$innerNews->title}}&url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'
                                                   class="icon-tw"></a>
                                                <a href='https://t.me/share/url?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'
                                                   class="icon-tg"></a>
                                                <a href='http://vk.com/share.php?url={{asset("/$locale/".$innerNews->category->slug."/".$innerNews->slug)}}'
                                                   class="icon-vk"></a>
                                                <a target="popup"
                                                   onclick="window.open('https://api.qrserver.com/v1/create-qr-code/?size=154x154&amp;data={{$shareLink}}','popup','width=600,height=600')"
                                                   class="icon-we"></a>
                                            </div>
                                        </div>
                                        <div class="r2">
                                            <div id="adfox_163583996710997574_{{$innerNews->id}}"></div>
                                            <script>
                                                window.yaContextCb.push(() => {
                                                    Ya.adfoxCode.createScroll({
                                                        ownerId: 392397,
                                                        containerId: 'adfox_163583996710997574_{{$innerNews->id}}',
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
                        </div>
                        <div class=r3>
                            <div id="adfox_163584003853345921_{{$innerNews->id}}"></div>
                            <script>
                                window.yaContextCb.push(() => {
                                    Ya.adfoxCode.createScroll({
                                            ownerId: 392397,
                                            containerId: 'adfox_163584003853345921_{{$innerNews->id}}',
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
                            <div id="adfox_163584015916899117_{{$innerNews->id}}"></div>
                            <script>
                                window.yaContextCb.push(() => {
                                    Ya.adfoxCode.createScroll({
                                            ownerId: 392397,
                                            containerId: 'adfox_163584015916899117_{{$innerNews->id}}',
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
                        <div id="ainews-click-id-62bedaab-3418-4702-a661-49779bc6ccf4"
                             data-ainews-click-widget-id="62bedaab-3418-4702-a661-49779bc6ccf4">
                            <!-- Виджет будет вставлен внутрь данного контейнера -->
                        </div>
                    </div>
                    <script>
                        function loadNext() {
                            var nextPages = [];
                            fetch("/storage/nextNews/{{$locale}}.json").then(function (response) {
                                return response.json();
                            }).then(function (data) {
                                for (var i = 1; i < 5; i++) {
                                    console.log(data[i].link)
                                    nextPages.push(data[i].link)
                                }
                                var elem = document.querySelector('.newsline');
                                var infScroll = new InfiniteScroll(elem, {
                                    // options
                                    path: function () {
                                        return nextPages[this.loadCount];
                                    },
                                    append: '.newsitem',
                                    historyTitle: true,
                                    debug: true
                                });
                                infScroll.on('append', function (response, path, items) {
                                    console.log(items);
                                    loadComm();
                                    let arrLazy = document.querySelectorAll('.lazy')
                                    arrLazy.forEach((v) => {
                                        if (v.tagName != 'IMG') {
                                            v.style.backgroundImage = 'url(' + v.dataset.src + ')'
                                            v.style.backgroundSize = 'cover'
                                            v.classList.remove("lazy");
                                        } else {
                                            v.src = v.dataset.src
                                            v.classList.remove("lazy");
                                        }
                                    })
                                    if (items[0].querySelector('.twitter-tweet')) {
                                        if (document.getElementById('twitScript')) {
                                            window.twttr.widgets.load();
                                        } else {
                                            let twt = document.createElement('script');
                                            twt.charset = 'utf-8';
                                            twt.async = true;
                                            twt.id = 'twitScript';
                                            twt.src = 'https://platform.twitter.com/widgets.js';
                                            let div = document.getElementById('embed_scripts');
                                            div.insertBefore(twt, null);
                                        }
                                    }
                                    if (items[0].querySelector('.instagram-media')) {
                                        if (document.getElementById('instScript')) {
                                            window.instgrm.Embeds.process();
                                        } else {
                                            let inst = document.createElement('script');
                                            inst.async = true;
                                            inst.id = 'instScript';
                                            inst.src = '//www.instagram.com/embed.js';
                                            let div = document.getElementById('embed_scripts');
                                            div.insertBefore(inst, null);
                                        }
                                    }
                                });
                                infScroll.on('history', function () {
                                    ga('set', 'page', location.pathname);
                                    ga('send', 'pageview');
                                    yaCounter86238202.hit(location.pathname);
                                    //LiveInternet counter
                                    new Image().src = "//counter.yadro.ru/hit?r" +
                                        escape(document.referrer) + ((typeof (screen) == "undefined") ? "" :
                                            ";s" + screen.width + "*" + screen.height + "*" + (screen.colorDepth ?
                                                screen.colorDepth : screen.pixelDepth)) + ";u" + escape(document.URL) +
                                        ";h" + escape(document.title.substring(0, 150)) +
                                        ";" + Math.random();
                                    //LiveInternet
                                });
                            });
                        }

                        loadNext();
                    </script>
                </div>
            </div>
        </div>
@endsection

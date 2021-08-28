@if($locale==='ru')
<div class="col-sm-12">
				<div class="banner-img wow slideInUp bannerBlock"
				     data-id='traur_ru'
				     style="visibility: visible;"
				>
					<a href="https://dknews.kz/ru/proisshestviya/198136-chislo-pogibshih-pri-vzryvah-v-zhambylskoy-oblasti"
					   target="_blank">
						<img src="{{asset('images/banner_traur_ru.jpg')}}"
						     style="height: 90px;"
						     class="img-fluid"
						     alt=""
						>
					</a>
				</div>
			</div>
@elseif($locale==='kz')
<div class="col-sm-12">
				<div class="banner-img wow slideInUp bannerBlock"
				     data-id='traur_ru'
				     style="visibility: visible;"
				>
					<a href="https://dknews.kz/kz/aza-tilindegi-ma-alalar/198023-memleket-basshysy-zhambyl-oblysynda-bolgan"
					   target="_blank">
						<img src="{{asset('images/banner_traur_kz.jpg')}}"
						     style="height: 90px;"
						     class="img-fluid"
						     alt=""
						>
					</a>
				</div>
			</div>
@elseif($locale==='en')
<div class="col-sm-12">
				<div class="banner-img wow slideInUp bannerBlock"
				     data-id='traur_ru'
				     style="visibility: visible;"
				>
					<a href="#"
					   target="_blank">
						<img src="{{asset('images/banner_traur_en.jpg')}}"
						     style="height: 90px;"
						     class="img-fluid"
						     alt=""
						>
					</a>
				</div>
			</div>
@endif
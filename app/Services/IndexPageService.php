<?php

namespace App\Services;

use App\Models\Newspaper;
use App\Repositories\IndexPageRepository;
use App\Services\tvbricks\TvbricksService;

class IndexPageService{

    private $indexPageRepository;
    private $tvbricksService;

    public function __construct(IndexPageRepository $indexPageRepository,TvbricksService $tvbricksService)
    {
        $this->indexPageRepository=$indexPageRepository;
        $this->tvbricksService=$tvbricksService;
    }

    public function getAllViewData():array {
        $data['topNews'] = $this->indexPageRepository->getTopNews();
        $data['newsFeedSectionNews'] = $this->indexPageRepository->getNewsFeedSectionNews();
        $data['mostPopularNewsForLastThreeDays'] = $this->indexPageRepository->getMostPopularNewsForLastThreeDays();
        $data['mediaPartnersForNewSite'] = $this->indexPageRepository->mediaPartners();

        $data['silkAndRoadNews'] = $this->indexPageRepository->getSilkRoadNews();
        $data['silkAndRoadJournal'] = $this->indexPageRepository->getSilkAndRoadJournal();
        $data['beltAndRoadJournal'] = $this->indexPageRepository->getBeltAndRoadJournal();
        $data['oneBeltOneWay']=$this->indexPageRepository->getOneBeltOneWayJournal();

        $data['windowToChinaCategory'] = $this->indexPageRepository->getWindowToChinaCategory();
        $data['readInTheIssueCategory'] = $this->indexPageRepository->getReadInTheIssueCategory();

        $data['chinaDayliRss']=empty(cache('china_dayli_rss_parsed_news'))?['news'=>[]]:cache('china_dayli_rss_parsed_news');
        $data['tvbricksNews']=$this->tvbricksService->parse();

        $data['lastNewsPaper'] = Newspaper::orderByDesc('id')->first();

        $data['pageTitle'] = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return $data;
    }

    public function getAllViewDataInKazakhLanguage(){
        $data['topNews'] = $this->indexPageRepository->getTopNews();
        $data['newsFeedSectionNews'] = $this->indexPageRepository->getNewsFeedSectionNews();
        $data['mostPopularNewsForLastThreeDays'] = $this->indexPageRepository->getMostPopularNewsForLastThreeDays();
        $data['xinhuaInKazakh']=$this->indexPageRepository->getXinhuaInKazakh();
        $data['worldsNews']=$this->indexPageRepository->worldsNews();
        $data['chinaDayliRss']=empty(cache('china_dayli_rss_parsed_news'))?['news'=>[]]:cache('china_dayli_rss_parsed_news');
        $data['tvbricksNews']=$this->tvbricksService->parse();
        $data['mediaPartnersForNewSite'] = $this->indexPageRepository->mediaPartners();

        $data['pageTitle'] = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return $data;
    }

    public function getAllViewDataInEnglishLanguage(){
        $data['topNews'] = $this->indexPageRepository->getTopNews();
        $data['newsFeedSectionNews'] = $this->indexPageRepository->getNewsFeedSectionNews();
        $data['mostPopularNewsForLastThreeDays'] = $this->indexPageRepository->getMostPopularNewsForLastThreeDays();

        $data['chinaDayliRss']=empty(cache('china_dayli_rss_parsed_news'))?['news'=>[]]:cache('china_dayli_rss_parsed_news');
        $data['tvbricksNews']=$this->tvbricksService->parse();
        $data['mediaPartnersForNewSite'] = $this->indexPageRepository->mediaPartners();

        $data['pageTitle'] = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return $data;
    }

    public function getAllViewDataInChineseLanguage(){
        $data['topNews'] = $this->indexPageRepository->getTopNews();
        $data['newsFeedSectionNews'] = $this->indexPageRepository->getNewsFeedSectionNews();
        $data['mostPopularNewsForLastThreeDays'] = $this->indexPageRepository->getMostPopularNewsForLastThreeDays();

        $data['chinaDayliRss']=empty(cache('china_dayli_rss_parsed_news'))?['news'=>[]]:cache('china_dayli_rss_parsed_news');
        $data['tvbricksNews']=$this->tvbricksService->parse();
        $data['mediaPartnersForNewSite'] = $this->indexPageRepository->mediaPartners();

        $data['pageTitle'] = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return $data;
    }

}

?>

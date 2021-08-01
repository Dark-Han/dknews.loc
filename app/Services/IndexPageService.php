<?php

namespace App\Services;

use App\Repositories\IndexPageRepository;

class IndexPageService{

    private $indexPageRepository;

    public function __construct()
    {
        $this->indexPageRepository=new IndexPageRepository();
    }

    public function getAllViewData():array {
        $data['topNews'] = $this->indexPageRepository->getTopNews();
        $data['newsFeedSectionNews'] = $this->indexPageRepository->getNewsFeedSectionNews();
        $data['categories'] = $this->indexPageRepository->getAllCategories();
        $data['specificCategories'] = $this->indexPageRepository->getSpecificCategories();
        $data['mediaCategories'] = $this->indexPageRepository->getMediaCategoriesWithNews();
        $data['infographicsNews'] = $this->indexPageRepository->getInfographicsNews();
        $data['mediaPartners'] = $this->indexPageRepository->getMediaPartners();
        $data['silkAndRoadNews'] = $this->indexPageRepository->getSilkRoadNews();
        $data['silkAndRoadJournal'] = $this->indexPageRepository->getSilkAndRoadJournal();
        $data['beltAndRoadJournal'] = $this->indexPageRepository->getBeltAndRoadJournal();

        $data['pageTitle'] = trans('list.Новости Казахстана и мира, экономики и политики, бизнеса и финансов | DKNews');

        return $data;
    }

}

?>
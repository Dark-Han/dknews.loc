<?php
namespace App\Http\Controllers;

use App\Models\BannerDisposition;
use App\Models\BannerWeb;
use App\Models\Category;
use App\Models\Disposition;
use App\Models\Journal;
use App\Models\JournalType;
use App\Models\Link;
use App\Models\LinkType;
use App\Models\News;
use App\Models\Newspaper;
use Illuminate\Support\Facades\DB;

class RealDataTransferController extends Controller
{

    private $imgBasePath = "https://dknews.kz/admin/img/";
    private $newsPapersBasePath = "https://dknews.kz/admin/arh/";
    private $categoryImgBasePath = "https://dknews.kz/admin/mob_img/";

    public function transfer()
    {
//        $this->transferNews();
//        $this->transferCategories();
//        $this->transferDispositions();
//        $this->transferJournals();
//        $this->transferJournalTypes();
//        $this->transferBanners();
//        $this->transferBannerDispositions();
        //    $this->transferLinkTypes();
        //    $this->transferLinks();
       // $this->transferNewsPapers();
    }

    private function transferNews()
    {
        $oldNews = DB::connection('old_db')
            ->table('news')
            ->orderBy('id', 'DESC')
//            ->offset(20000)
            ->limit(10000)
            ->get();
        //Переносим старые новости в новую базу
        // DB::beginTransaction();
        foreach ($oldNews as $news) {
            News::updateOrCreate(
                ['id' => $news->id],
                [
                    'id' => $news->id,
                    'title' => $news->title,
                    'text' => str_replace('/admin/img/', $this->imgBasePath, $news->text),
                    'language_id' => "ru",
                    'disposition_id' => $news->disposition,
                    'limit_id' => $news->lim_type,
                    'seen' => $news->seen,
                    'must_seen' => is_null($news->must_seen) ? -1 : $news->must_seen,
                    'category_id' => $news->category_id,
                    'forever' => is_null($news->forever) || $news->forever === 'Нет' ? false : true,
                    'cover1' => $this->imgBasePath . $news->cover,
                    'cover2' => $this->imgBasePath . $news->cover,
                    'date_st' => $news->date_st,
                    'date_en' => is_null($news->date_en) ? $news->date_st : $news->date_en,
                    'created_at' => $news->ins_date,
                    'old' => true
                ]
            );
        }
        // DB::commit();
    }

    private function transferCategories()
    {
        $oldCategories = DB::connection('old_db')
            ->table('categories')
            ->get();

        foreach ($oldCategories as $category) {
            Category::create([
                'id' => $category->id,
                'name_ru' => $category->name,
                'name_kz' => '',
                'name_en' => '',
                'name_cn' => '',
                'serial_number_web' => is_null($category->num) ? 100 : $category->num,
                'serial_number_mob' => is_null($category->num_mob) ? 100 : $category->num,
                'cover' => $this->categoryImgBasePath . $category->img
            ]);
        }
    }

    private function transferDispositions()
    {
        $oldDispositions = DB::connection('old_db')
            ->table('disposition')
            ->get();

        foreach ($oldDispositions as $disposition) {
            Disposition::create([
                'id' => $disposition->id,
                'name' => $disposition->name
            ]);
        }

    }

    private function transferJournals()
    {
        $oldJournals = DB::connection('old_db')
            ->table('journals')
            ->get();

        foreach ($oldJournals as $journal) {
            Journal::create([
                'id' => $journal->id,
                'name' => $journal->name,
                'journal_type_id' => $journal->type,
                'release_date' => $journal->ins_date,
                'cover' => $this->imgBasePath . $journal->img,
                'journal' => "https://dknews.kz/admin/arh/" . $journal->file,
                'for_year_serial_number' => $journal->nom_god,
                'for_all_time_serial_number' => $journal->nom_vse,
                'old' => true
            ]);
        }
    }

    private function transferJournalTypes()
    {
        $oldJournalTypes = DB::connection('old_db')
            ->table('journal_types')
            ->get();

        foreach ($oldJournalTypes as $oldJournalType) {
            JournalType::create([
                'id' => $oldJournalType->id,
                'name' => $oldJournalType->name
            ]);
        }
    }

    private function transferBanners()
    {
        $oldBanners = DB::connection('old_db')
            ->table('banners')
            ->get();

        foreach ($oldBanners as $banner) {
            BannerWeb::create([
                'name' => $banner->title,
                'link' => $banner->link,
                'disposition_id' => $banner->dis,
                'serial_number_id' => $banner->num,
                'limit_id' => $banner->lim_type,
                'must_seen' => $banner->must_seen,
                'seen' => $banner->seen,
                'category_id' => $banner->cat_type,
                'date_st' => $banner->date_st,
                'date_en' => $banner->date_en,
                'cover' => $this->imgBasePath . $banner->img,
                'old' => true
            ]);
        }
    }

    private function transferBannerDispositions()
    {
        $oldBannerDispositions = DB::connection('old_db')
            ->table('dis_ban')
            ->get();
        foreach ($oldBannerDispositions as $disposition) {
            BannerDisposition::create([
                'id' => $disposition->id,
                'name' => $disposition->name
            ]);
        }
    }

    private function transferLinks()
    {
        $oldLinks = DB::connection('old_db')
            ->table('links')
            ->get();

        foreach ($oldLinks as $oldLink) {
            Link::create([
                'id' => $oldLink->id,
                'link_type_id' => $oldLink->type,
                'link' => $oldLink->link
            ]);
        }
    }

    private function transferLinkTypes()
    {
        $oldTypes = DB::connection('old_db')
            ->table('lin_type')
            ->get();

        foreach ($oldTypes as $oldType) {
            LinkType::create([
                'id' => $oldType->id,
                'name' => $oldType->name
            ]);
        }
    }

    public function transferNewsPapers()
    {
        $oldNewsPapers = DB::connection('old_db')
            ->table('arh')
            ->get();

        foreach ($oldNewsPapers as $oldNewsPaper) {
            Newspaper::create([
                'id' => $oldNewsPaper->id,
                'name' => $oldNewsPaper->name,
                'for_all_time_serial_number' => $oldNewsPaper->nom_vse,
                'for_year_serial_number' => $oldNewsPaper->nom_god,
                'cover' => $this->imgBasePath . $oldNewsPaper->img,
                'newspaper' => $this->newsPapersBasePath . $oldNewsPaper->file,
                'release_date' => $oldNewsPaper->ins_date
            ]);
        }
    }

}

?>
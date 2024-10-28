<?php

namespace App\Exports;

use App\Models\News;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;

class WindowToChina2024 implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize
{
    public function collection()
    {
        return News::select(['title', 'slug', 'seen', 'date_st', 'language_id', 'category_id'])
            ->with([
                'category' => function ($query) {
                    $query->select('id', 'slug_ru as slug');
                }
            ])
            ->where('category_id', 19)
            ->whereYear('date_st', 2024)
            ->orderBy('seen', 'DESC')
            ->get();
    }

    public function headings(): array
    {
        return [
            'Title',
            'Link',
            'Number of views',
            'Published date'
        ];
    }

    public function map($news): array
    {
        $baseUrl = 'https://dknews.kz';
        $categorySlug = optional($news->category)->slug;
        $newsSlug = $news->slug;
        $locale = $news->language_id;
        $link = $categorySlug ? "$baseUrl/$locale/$categorySlug/$newsSlug" : null;

        return [
            $news->title,
            $link ? "=HYPERLINK(\"$link\", \"$link\")" : null,
            increaseNewsSeenForNTimes($news->seen),
            $news->date_st
        ];
    }
}

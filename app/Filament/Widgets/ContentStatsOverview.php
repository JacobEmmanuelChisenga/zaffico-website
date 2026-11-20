<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Documents\DocumentResource;
use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Filament\Resources\NewsPosts\NewsPostResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\TeamMember;
use Filament\Support\Icons\Heroicon;
use Filament\Widgets\StatsOverviewWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class ContentStatsOverview extends StatsOverviewWidget
{
    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $drafts = NewsPost::where('is_published', false)->count();

        return [
            Stat::make('Published news', NewsPost::published()->count())
                ->description($drafts.' '.str('draft')->plural($drafts))
                ->icon(Heroicon::OutlinedNewspaper)
                ->url(NewsPostResource::getUrl()),
            Stat::make('Gallery albums', GalleryAlbum::count())
                ->description(GalleryItem::count().' photos and videos')
                ->icon(Heroicon::OutlinedPhoto)
                ->url(GalleryAlbumResource::getUrl()),
            Stat::make('Team members', TeamMember::active()->count())
                ->description('Shown on the website')
                ->icon(Heroicon::OutlinedUserGroup)
                ->url(TeamMemberResource::getUrl()),
            Stat::make('Documents', Document::published()->count())
                ->description('Available to download')
                ->icon(Heroicon::OutlinedDocumentText)
                ->url(DocumentResource::getUrl()),
        ];
    }
}

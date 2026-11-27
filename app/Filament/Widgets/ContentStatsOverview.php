<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\CsrInitiatives\CsrInitiativeResource;
use App\Filament\Resources\Documents\DocumentResource;
use App\Filament\Resources\GalleryAlbums\GalleryAlbumResource;
use App\Filament\Resources\NewsPosts\NewsPostResource;
use App\Filament\Resources\Plantations\PlantationResource;
use App\Filament\Resources\TeamMembers\TeamMemberResource;
use App\Models\CsrInitiative;
use App\Models\Document;
use App\Models\GalleryAlbum;
use App\Models\GalleryItem;
use App\Models\NewsPost;
use App\Models\Plantation;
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
            Stat::make('Corporate announcements', Document::published()->count())
                ->description('Published on the website')
                ->icon(Heroicon::OutlinedDocumentText)
                ->url(DocumentResource::getUrl()),
            Stat::make('Plantations', Plantation::published()->count())
                ->description('Published plantation pages')
                ->icon(Heroicon::OutlinedMap)
                ->url(PlantationResource::getUrl()),
            Stat::make('CSR programmes', CsrInitiative::published()->count())
                ->description('Published on the CSR page')
                ->icon(Heroicon::OutlinedHeart)
                ->url(CsrInitiativeResource::getUrl()),
        ];
    }
}

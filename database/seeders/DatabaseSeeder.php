<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(AdminUserSeeder::class);
        $this->call(SiteSettingSeeder::class);
        $this->call(HeaderLinkSeeder::class);
        $this->call(HomeHeroSeeder::class);
        $this->call(HomeCollectionSeeder::class);
        $this->call(CollectionPageSeeder::class);
        $this->call(CollectionPageGalleryItemSeeder::class);
        $this->call(CollectionPageItemSeeder::class);
        $this->call(CollectionSpecificationItemSeeder::class);
        $this->call(CollectionPageFaqItemSeeder::class);
        $this->call(CollectionSeeder::class);
        $this->call(CollectionFaqItemSeeder::class);
        $this->call(CollectionDetailSpecificationSeeder::class);
        $this->call(CollectionGalleryItemSeeder::class);
        $this->call(CollectionFinishSeeder::class);
        $this->call(HomeFinishSeeder::class);
        $this->call(HomeMaterialSeeder::class);
        $this->call(HomeMaterialItemSeeder::class);
        $this->call(HomeApplicationSeeder::class);
        $this->call(HomeApplicationItemSeeder::class);
        $this->call(HomePhraseSeeder::class);
        $this->call(HomeForWhoSeeder::class);
        $this->call(HomeForWhoItemSeeder::class);
        $this->call(HomeGalleryItemSeeder::class);
        $this->call(HomeTradeAccessSeeder::class);
        $this->call(HomeFooterLinkSeeder::class);
        $this->call(AboutHeroSeeder::class);
        $this->call(AboutStorySeeder::class);
        $this->call(AboutStoryParagraphSeeder::class);
        $this->call(AboutQuoteSeeder::class);
        $this->call(AboutSystemSeeder::class);
        $this->call(AboutSystemItemSeeder::class);
        $this->call(AboutProcessSeeder::class);
        $this->call(AboutProcessItemSeeder::class);
        $this->call(AboutCertificationSeeder::class);
        $this->call(AboutCertificationItemSeeder::class);
        $this->call(TradeHeroSeeder::class);
        $this->call(TradeStorySeeder::class);
        $this->call(TradeStoryParagraphSeeder::class);
        $this->call(TradeSystemSeeder::class);
        $this->call(TradeSystemItemSeeder::class);
        $this->call(TradeAccessSeeder::class);
        $this->call(TradeOfferItemSeeder::class);
        $this->call(TradeHowItWorksSeeder::class);
        $this->call(TradeHowItWorksItemSeeder::class);
        $this->call(TradeClosingSeeder::class);
        $this->call(TradeClosingLinkSeeder::class);
        $this->call(ContactPageSeeder::class);
    }
}

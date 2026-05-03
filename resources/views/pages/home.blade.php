<x-layouts.site
    :title="$title"
    :description="$description"
    :canonical="$canonical"
    :alternates="$alternates"
    :x-default="$xDefault"
    :og-image="$ogImage"
    :site-settings="$siteSettings"
    :header-links="$headerLinks"
    :home-footer-links="$homeFooterLinks"
>
    <x-site.hero :hero="$homeHero" />
    @if ($homePhrases->has('intro'))
        <x-site.phrase :phrase="$homePhrases->get('intro')" />
    @endif
    <x-site.collections :collection="$homeCollection" :items="$homeCollectionItems" />
    <x-site.finish :finish="$homeFinish" />
    <x-site.materials :material="$homeMaterial" :items="$homeMaterialItems" />
    <x-site.applications :application="$homeApplication" :items="$homeApplicationItems" />
    <x-site.for-who :section="$homeForWho" :items="$homeForWhoItems" />
    <x-site.images :items="$homeGalleryItems" />
    <x-site.trade-access :trade-access="$homeTradeAccess" />
    @if ($homePhrases->has('closing'))
        <x-site.phrase-two :phrase="$homePhrases->get('closing')" />
    @endif
</x-layouts.site>

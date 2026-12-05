{{-- The download wait page. Each site theme lays it out differently (App\Support\Themes). --}}
<x-layout :title="'Downloading '.$item->title" :noindex="true" :sidebar="false" :header-ad="false" :category="$item->category_id">
    @include('items.countdown.'.\App\Support\Themes::current())
    @include('items._report-dialog', ['link' => $link])
</x-layout>

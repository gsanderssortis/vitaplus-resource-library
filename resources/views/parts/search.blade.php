<div class="simplesearch">
    <form id="simplesearch" name="simplesearch" method="get" action="{{route('search')}}" onsubmit="return checkSearchForm(this);">
        <input type="hidden" id="search" name="search" value="simple" />
        <input type="text" name="q" id="searchkeyword" placeholder="Search" class="simplesearch-input" required />
        <button type="submit" form="simplesearch" value="submit"><i class="fa fa-search"></i></button>
    </form>
</div>

<x-layouts.site
    title="Service unavailable"
    :description="config('zaffico.legal_name').' is temporarily unavailable. Please try again shortly.'"
    noindex>
    <x-site.error-state
        code="503"
        title="Service unavailable"
        message="We are carrying out brief maintenance or experiencing heavy load. Please check back in a few minutes." />
</x-layouts.site>
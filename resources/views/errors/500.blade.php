<x-layouts.site
    title="Something went wrong"
    :description="'A temporary error occurred on '.config('zaffico.legal_name').'.'"
    noindex>
    <x-site.error-state
        code="500"
        title="Something went wrong"
        message="We could not complete your request. Please try again in a few moments, or return to the home page." />
</x-layouts.site>
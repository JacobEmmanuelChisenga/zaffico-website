<x-layouts.site
    title="Page not found"
    :description="'The page you requested is not available on '.config('zaffico.legal_name').'.'"
    noindex>
    <x-site.error-state
        code="404"
        title="Page not found"
        message="The page you requested may have moved or no longer exists. Try the home page or browse our latest updates." />
</x-layouts.site>
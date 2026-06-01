@props(['faqs'])

@include('components.structured-data', ['schema' => $structuredData->generateFaqSchema($faqs)])

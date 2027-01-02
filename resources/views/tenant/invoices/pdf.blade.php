<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <title>{{ $invoice->title() }}</title>
    <style>
        @page { margin: 36pt 40pt; }
        body { margin: 0; }
    </style>
    @include('tenant.invoices.partials.document-styles')
</head>
<body>
    @include('tenant.invoices.partials.document')
</body>
</html>

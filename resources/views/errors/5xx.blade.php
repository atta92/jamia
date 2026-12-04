@include('errors.standalone', [
    'code' => isset($exception) && method_exists($exception, 'getStatusCode') ? $exception->getStatusCode() : 500,
    'heading' => 'سرور میں خرابی',
    'message' => 'ہماری طرف سے کوئی تکنیکی خرابی پیش آ گئی ہے۔ براہِ کرم کچھ دیر بعد دوبارہ کوشش کریں۔',
])

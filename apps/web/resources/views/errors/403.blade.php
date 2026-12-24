@include('errors.layout', [
    'code' => '403',
    'title' => 'İcazə rədd edildi (Forbidden)',
    'message' => isset($exception) && $exception->getMessage() ? $exception->getMessage() : 'Bu səhifəyə və ya resursa giriş icazəniz yoxdur.',
])

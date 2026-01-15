public function register(): void
{
    $this->renderable(function (\Throwable $e, $request) {
        if ($request->is('api/*')) {
            return response()->json([
                'error' => $e->getMessage(),
            ], 500);
        }
    });
}

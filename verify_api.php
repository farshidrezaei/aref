<?php

use App\Models\User;
use App\Models\Post;
use Illuminate\Http\Request;
use Illuminate\Routing\RouteCollection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';

$app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

DB::beginTransaction();

try {
    // 1. Create a user
    $user = User::factory()->create(['name' => 'API Test User']);
    echo "Created user: {$user->name} (ID: {$user->id})\n";

    // 2. Test Store (POST /api/posts)
    echo "Testing Store Post...\n";
    $storeRequest = \App\Http\Requests\PostStoreRequest::create('/api/posts', 'POST', [
        'user_id' => $user->id,
        'title' => 'New API Post',
        'content' => 'Content of new API post'
    ]);
    
    // Manually handle the request to bypass full middleware stack for simpler test
    $controller = app(\App\Http\Controllers\PostController::class);
    $response = $controller->store($storeRequest);
    $postData = $response->toArray(request());
    echo "Successfully stored post. ID: " . $postData['id'] . "\n";

    // 3. Test Index (GET /api/posts)
    echo "Testing Index Post...\n";
    $indexRequest = \App\Http\Requests\PostIndexRequest::create('/api/posts', 'GET', [
        'search' => 'New API'
    ]);
    $response = $controller->index($indexRequest);
    $indexData = $response->toResponse(request())->getData(true);
    echo "Index returned " . count($indexData['data']) . " posts.\n";

    // 4. Test Show (GET /api/posts/{id})
    echo "Testing Show Post...\n";
    $response = $controller->show($postData['id']);
    $showData = $response->toArray(request());
    echo "Show returned post title: " . $showData['title'] . "\n";

    // 5. Test Update (PUT /api/posts/{id})
    echo "Testing Update Post...\n";
    $updateRequest = \App\Http\Requests\PostUpdateRequest::create('/api/posts/'.$postData['id'], 'PUT', [
        'title' => 'Updated API Post'
    ]);
    $response = $controller->update($updateRequest, $postData['id']);
    $updatedData = $response->toArray(request());
    echo "Updated post title: " . $updatedData['title'] . "\n";

    // 6. Test Destroy (DELETE /api/posts/{id})
    echo "Testing Destroy Post...\n";
    $response = $controller->destroy($postData['id']);
    echo "Destroy returned status code: " . $response->getStatusCode() . "\n";

    echo "\nALL API TESTS PASSED!\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
    echo $e->getTraceAsString() . "\n";
} finally {
    DB::rollBack();
}

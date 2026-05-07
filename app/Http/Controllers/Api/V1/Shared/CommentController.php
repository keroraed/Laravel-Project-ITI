<?php

namespace App\Http\Controllers\Api\V1\Shared;

use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\Services\CommentService;
use App\Http\Controllers\Controller;
use App\Http\Requests\Comment\CreateCommentRequest;
use App\Http\Resources\Comment\CommentResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    use ApiResponse;

    public function index(int $id, CommentService $comments): JsonResponse
    {
        $paginator = $comments->forJob($id);

        return $this->success(CommentResource::collection($paginator), 'Comments retrieved.', meta: [
            'pagination' => [
                'current_page' => $paginator->currentPage(),
                'last_page' => $paginator->lastPage(),
                'per_page' => $paginator->perPage(),
                'total' => $paginator->total(),
            ],
        ]);
    }

    public function store(CreateCommentRequest $request, int $id, CommentService $comments): JsonResponse
    {
        $comment = $comments->create($request->user(), $id, $request->validated('body'));

        return $this->success(CommentResource::make($comment), 'Comment created.', 201);
    }

    public function destroy(Request $request, Comment $comment, CommentService $comments): JsonResponse
    {
        $this->authorize('delete', $comment);
        $comments->delete($comment);

        return $this->success(null, 'Comment deleted.');
    }
}

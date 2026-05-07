<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Domain\Comment\Models\Comment;
use App\Domain\Comment\Services\CommentService;
use App\Http\Controllers\Controller;
use App\Http\Resources\Comment\CommentResource;
use App\Support\Http\ApiResponse;
use Illuminate\Http\JsonResponse;

class AdminCommentController extends Controller
{
    use ApiResponse;

    public function index(CommentService $comments): JsonResponse
    {
        return $this->success(CommentResource::collection($comments->all()), 'Comments retrieved.');
    }

    public function destroy(Comment $comment, CommentService $comments): JsonResponse
    {
        $comments->delete($comment);

        return $this->success(null, 'Comment deleted.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Comment;
use Illuminate\Http\Request;
use App\Http\Requests\CommentStoreRequest;

class CommentController extends Controller
{
public function store( CommentStoreRequest $requet) {

    $validated_date= $requet->validated();

    Comment::create($validated_date);


    return back()->with('CreateCommentResponse','Comment Created Successfully.');








}


}

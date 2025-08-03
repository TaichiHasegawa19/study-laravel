<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    public function index2()
    {
        $posts = Post::all();
        // return view('posts.index2', ['posts' => $posts]);
        return Inertia::render('Welcome', [
          'posts' => $posts
        ]);}

    public function create()
    {
        return view('posts.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $post = new Post();
        $result = $post->createPost($request->all());
        return redirect()->route('posts.index2');
    }

    public function show(Post $post)
    {
        // return view('posts.show',['post' => $post]);
        return Inertia::render('Show', [
          'post' => $post
    ]);}

    public function edit(int $id)
    {
        $post = Post::findOrFail($id);
        return view('posts.edit',['post' => $post]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'id' => 'required|integer',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $postId = $request->input('id');
        $post = new Post;
        $result = $post->updatePost($request->all(), $postId);
        return redirect()->route('posts.index2');
    }

    public function destroy(int $id)
    {
        $post = new Post;
        $result = $post->deletePost($id);
        return redirect()->route('posts.index2');
    }

    // public function indexNormalSql()
    // {
    //     $post = new Post();
    //     $posts = $post->GetPostsWithNormalSql();
    //     return $posts;
    // }

    // /**
    //  * Show the form for creating a new resource.
    //  */
    // public function createPostWithNormalSql()
    // {
    //     $dummyData = (object)[
    //         'user_id' => 1,
    //         'title' => '素のSQLでの新しい投稿',
    //         'body' => '素のSQLでの新しい投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $post->createPostWithNormalSql($dummyData);
    // }

    // public function updatePostWithNormalSql()
    // {
    //     $dummyData = (object)[
    //         'id' => 12,
    //         'title' => '更新された投稿',
    //         'body' => '更新された投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $post->updatePostWithNormalSql($dummyData);
    // }

    // public function deletePostWithNormalSql()
    // {
    //     $dummyData = (object)[
    //         'id' => 13,
    //     ];
    //     $post = new Post();
    //     $post->deletePostWithNormalSql($dummyData);
    // }

    // public function createBulkPostWithNormalSql()
    // {
    //     $post = new Post();
    //     $post->createBulkPostWithNormalSql();
    // }

    // public function createPostWithQueryBuilder()
    // {
    //     $dummyData = (object)[
    //         'user_id' => 1,
    //         'title' => 'クエリビルダーで新しい投稿',
    //         'body' => 'クエリビルダーでの新しい投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $post->createPostWithQueryBuilder($dummyData);
    // }

    // public function getPostWithQueryBuilder()
    // {
    //     $post = new Post();
    //     $posts = $post->getPostWithQueryBuilder();
    //     return $posts;
    // }

    // public function updatePostWithQueryBuilder()
    // {
    //     $dummyData = (object)[
    //         'id' => 11,
    //         'title' => 'クエリビルダーで更新された投稿',
    //         'body' => 'クエリビルダーで更新された投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $post->updatePostWithQueryBuilder($dummyData);
    // }

    // public function deletePostWithQueryBuilder()
    // {
    //     $dummyData = (object)[
    //         'id' => 11,
    //     ];
    //     $post = new Post();
    //     $post->deletePostWithQueryBuilder($dummyData);
    // }

    // public function getPostWithEloquent()
    // {
    //     $post = new Post();
    //     $posts = $post->getPostWithEloquent();
    //     return $posts;
    // }

    // public function getPostWithEloquentById($id)
    // {
    //     $post = new Post();
    //     $posts = $post->getPostWithEloquentById($id);
    //     return $posts;
    // }

    // public function createPostWithEloquent()
    // {
    //     $dummyData = (object)[
    //         'user_id' => 1,
    //         'title' => 'Eloquentで新しい投稿',
    //         'body' => 'Eloquentの新しい投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $posts = $post->createPostWithEloquent($dummyData);
    //     return $posts;
    // }

    // public function updatePostWithEloquent()
    // {
    //     $dummyData = (object)[
    //         'id' => 26,
    //         'title' => 'Eloquentで更新された投稿',
    //         'body' => 'Eloquentで更新された投稿内容です。'
    //     ];
    //     $post = new Post();
    //     $posts = $post->updatePostWithEloquent($dummyData);
    //     return $posts;
    // }

    // public function deletePostWithEloquent($id)
    // {
    //     $post = new Post();
    //     $post->deletePostWithEloquent($id);
    // }

    // /**
    //  * Store a newly created resource in storage.
    //  */
    // public function store(Request $request)
    // {
    //     //
    // }

    // /**
    //  * Display the specified resource.
    //  */
    // public function show(Post $post)
    // {
    //     //
    // }

    // /**
    //  * Show the form for editing the specified resource.
    //  */
    // public function edit(Post $post)
    // {
    //     //
    // }

    // /**
    //  * Update the specified resource in storage.
    //  */
    // public function update(Request $request, Post $post)
    // {
    //     //
    // }

    // /**
    //  * Remove the specified resource from storage.
    //  */
    // public function destroy(Post $post)
    // {
    //     //
    // }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\DB;

class Post extends Model
{
    use HasFactory;
    use SoftDeletes;

    public function createPost($data):Post
    {
        $user_id = 1;

        $post = new Post;
        $post->user_id = $user_id;
        $post->title = $data['title'];
        $post->body = $data['body'];
        $post->save();
        return $post;
    }

    public function updatePost($data, $id):Post
    {
        $post = Post::find($id);
        $post->title = $data['title'];
        $post->body = $data['body'];
        $post->save();
        return $post;
    }

    public function deletePost($id):Post
    {
        $post = Post::findOrFail($id);
        $post->delete();
        return $post;
    }

    // public function GetPostsWithNormalSql()
    // {
    //     $posts = DB::select('SELECT * FROM posts');
    //     dd($posts);
    //     return $posts;
    // }

    // public function createPostWithNormalSql($data)
    // {
    //     $post = DB::insert('INSERT INTO posts (user_id, title, body) VALUES (?, ?, ?)', [$data->user_id, $data->title, $data->body]);
    //     return $post;
    // }

    // public function updatePostWithNormalSql($data)
    // {
    //     $post = DB::update('UPDATE posts SET title = ?, body = ?, updated_at = ? WHERE id = ?', [$data->title, $data->body, now(), $data->id,]);
    //     return $post;
    // }

    // public function deletePostWithNormalSql($data)
    // {
    //     $post = DB::delete('DELETE FROM posts WHERE id = ?', [$data->id]);
    //     return $post;
    // }

    //     public function createBulkPostWithNormalSql()
    // {
    //     DB::transaction(function() {
    //         $user_id = "1";
    //         $title = "1番目のトランザクションテスト";
    //         $body = "これは1番目のトランザクションのテストです。";

    //         DB::insert('INSERT INTO posts (user_id, title, body) VALUES (?, ?, ?)', [$user_id, $title, $body]);

    //         $title = "2番目のトランザクションテスト";
    //         $body = "これは2番目のトランザクションのテストです。";

    //         DB::insert('INSERT INTO posts (title, body) VALUES (?, ?)', [$title, $body]);

    //     });
    // }

    // public function createPostWithQueryBuilder($data)
    // {
    //     $post = DB::table('posts')->insert([
    //         'user_id' => $data->user_id,
    //         'title' => $data->title,
    //         'body' => $data->body,
    //         'created_at' => now(),
    //         'updated_at' => now(),
    //     ]);
    //     return $post;
    // }

    // public function getPostWithQueryBuilder()
    // {
    //     $posts = DB::table('posts')->get();
    //     dd($posts);
    //     return $posts;
    // }

    // public function updatePostWithQueryBuilder($data)
    // {
    //     $post = DB::table('posts')->where('id', $data->id)->update([
    //         'title' => $data->title,
    //         'body' => $data->body,
    //         'updated_at' => now(),
    //     ]);
    //     return $post;
    // }

    // public function deletePostWithQueryBuilder($data)
    // {
    //     $post = DB::table('posts')->where('id', $data->id)->delete();
    //     return $post;
    // }

    // public function getPostWithEloquent()
    // {
    //     $posts = Post::all();
    //     return $posts;
    // }

    // public function getPostWithEloquentById($id)
    // {
    //     $post = Post::find($id);
    //     return $post;
    // }

    // public function createPostWithEloquent($data)
    // {
    //     $post = new Post;
    //     $post->user_id = $data->user_id;
    //     $post->title = $data->title;
    //     $post->body = $data->body;
    //     $post->save();
    //     return $post;
    // }

    // public function updatePostWithEloquent($data)
    // {
    //     $post = Post::find($data->id);
    //     $post->title = $data->title;
    //     $post->body = $data->body;
    //     $post->save();
    //     return $post;
    // }

    // public function deletePostWithEloquent($id)
    // {
    //     $post = Post::find($id);
    //     $post->delete();
    //     return $post;
    // }

}

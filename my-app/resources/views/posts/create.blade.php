@extends('layouts.app')

@section('title', '新規投稿')

@section('content')
<div class="grid grid-cols-1 gap-4 my-2">
    <h1 class="text-center font-bold">新規投稿</h1>
    <form action="{{route('posts.store')}}" method="POST" class="bg-white shadow-md rounded px-6 pb-8 mb-4">
        @csrf
        <div class="mb-4">
            <label for="title" class="block text-gray-700 text-sm font-bold mb-2">タイトル</label>
            <input type="text" name="title" id="title" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline">
        </dix>
        <div class="mb-6">
            <label for="body" class="block text-gray-700 text-sm font-bold mb-2">内容</label>
            <textarea name="body" id="body" class="shadow appearance-none border rounded w-full py-2 px-3 text-gray-700 leading-tight focus:outline-none focus:shadow-outline"></textarea>
        </div>
        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded-full cursor-pointer">投稿</button>
    </form>
</div>
@endsection;

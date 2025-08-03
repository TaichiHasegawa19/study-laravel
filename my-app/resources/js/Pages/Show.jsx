import React from "react";

export default function Show({ post }) {
    return (
        <div>
            <div className="grid grid-cols-1 gap-4 my-4">
                <div className="overflow-hidden shadow-lg rounded-lg h-90 w-60 md:w-80 cursor-pointer m-auto shadow-mg">
                    <img
                        alt="blog photo"
                        src="https://picsum.photos/200"
                        className="max-h-40 w-full object-cover"
                    />
                    <div className="bg-white dark:bg-gray-800 w-full p-4">
                        <p className="text-gray-800 dark:text-white text-xl font-medium mb-2">
                            {post.title}
                        </p>
                        <p className="text-gray-600 dark:text-gray-300 font-light">
                            {post.body}
                        </p>
                    </div>
                </div>
                <div className="grid grid-cols-1">
                    <div className="justify-self-center mb-12">
                        <a
                            className="text-green-700 hover:text-white border border-green-700 dark:bg-green-800 dark:text-green-400 dark:border-gray-600 dark:hover:text-green-800 dark:hover:bg-green-700 w-36"
                            href="{{route('post.edit',['post'=> $post])}}"
                        >
                            編集する
                        </a>
                    </div>
                    <div className="justify-self-center mb-6">
                        <form
                            action="{{route('post.delete',['post'=>$post])}}"
                            method="POST"
                        >
                            @csrf
                            <button type="submit" href="">
                                投稿を削除
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    );
}

import { Head, Link } from '@inertiajs/react';
import { News } from '@/lib/types/news';

interface Post extends News {
    featured_image_url?: string;
    category?: {
        name: string;
    };
}

export default function Show({ post }: { post: Post }) {
    return (
        <>
            <Head title={post.title} />
            <div className="min-h-screen bg-gray-100">
                <nav className="bg-white shadow-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between h-16">
                            <div className="flex">
                                <div className="shrink-0 flex items-center">
                                    <Link href="/" className="font-bold text-xl text-gray-800">My App</Link>
                                </div>
                                <div className="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                                    <Link href="/" className="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                        Home
                                    </Link>
                                    <Link href="/posts" className="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                        Posts
                                    </Link>
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>

                <main className="py-10">
                    <div className="max-w-4xl mx-auto sm:px-6 lg:px-8">
                        <article className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                            {post.featured_image_url && (
                                <img src={post.featured_image_url} alt={post.title} className="w-full h-96 object-cover" />
                            )}
                            <div className="p-8">
                                <div className="flex items-center mb-4">
                                    <span className="text-sm font-semibold bg-indigo-100 text-indigo-800 px-3 py-1 rounded-full">{post.category?.name}</span>
                                    <span className="text-sm text-gray-500 ml-auto">{post.published_at ? new Date(post.published_at).toLocaleDateString() : ''}</span>
                                </div>
                                <h1 className="text-4xl font-bold text-gray-900 mb-6">{post.title}</h1>
                                
                                <div className="prose max-w-none" dangerouslySetInnerHTML={{ __html: post.content || '' }} />
                                
                                <div className="mt-8 pt-8 border-t border-gray-200">
                                    <Link href="/posts" className="text-indigo-600 hover:text-indigo-900 font-medium">
                                        &larr; Back to Posts
                                    </Link>
                                </div>
                            </div>
                        </article>
                    </div>
                </main>
            </div>
        </>
    );
}

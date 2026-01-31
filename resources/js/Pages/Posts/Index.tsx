import { Head, Link } from '@inertiajs/react';
import { News } from '@/lib/types/news';

interface Post extends News {
    featured_image_url?: string;
    category?: {
        name: string;
    };
}

interface PaginatedPosts {
    data: Post[];
    links: {
        url: string | null;
        label: string;
        active: boolean;
    }[];
}

export default function Index({ posts }: { posts: PaginatedPosts }) {
    return (
        <>
            <Head title="Posts" />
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
                    <div className="max-w-7xl mx-auto sm:px-6 lg:px-8">
                        <div className="px-4 sm:px-0">
                            <h1 className="text-3xl font-bold text-gray-900 mb-8">All Posts</h1>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                {posts.data.map((post) => (
                                    <div key={post.id} className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                        {post.featured_image_url && (
                                            <img src={post.featured_image_url} alt={post.title} className="w-full h-48 object-cover" />
                                        )}
                                        <div className="p-6">
                                            <div className="flex items-center mb-2">
                                                <span className="text-xs font-semibold bg-indigo-100 text-indigo-800 px-2 py-1 rounded">{post.category?.name}</span>
                                                <span className="text-xs text-gray-500 ml-auto">{post.published_at ? new Date(post.published_at).toLocaleDateString() : ''}</span>
                                            </div>
                                            <h3 className="text-lg font-bold text-gray-900 mb-2">
                                                <Link href={`/posts/${post.slug}`} className="hover:text-indigo-600">
                                                    {post.title}
                                                </Link>
                                            </h3>
                                            <p className="text-gray-600 text-sm mb-4 line-clamp-3">{post.excerpt}</p>
                                            <Link href={`/posts/${post.slug}`} className="text-indigo-600 hover:text-indigo-900 text-sm font-medium">
                                                Read more &rarr;
                                            </Link>
                                        </div>
                                    </div>
                                ))}
                            </div>
                            
                            {/* Pagination */}
                            <div className="mt-6">
                                {posts.links.map((link, key) => (
                                    link.url ? (
                                        <Link
                                            key={key}
                                            href={link.url}
                                            className={`px-3 py-1 mr-1 mb-1 border rounded text-sm ${link.active ? 'bg-indigo-600 text-white border-indigo-600' : 'bg-white text-gray-700 hover:bg-gray-100'}`}
                                            dangerouslySetInnerHTML={{ __html: link.label }}
                                        />
                                    ) : (
                                        <span
                                            key={key}
                                            className="px-3 py-1 mr-1 mb-1 border rounded text-sm text-gray-400"
                                            dangerouslySetInnerHTML={{ __html: link.label }}
                                        />
                                    )
                                ))}
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </>
    );
}

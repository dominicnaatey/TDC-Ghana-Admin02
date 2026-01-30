import { Head, Link } from '@inertiajs/react';

export default function Home({ posts, projects }) {
    return (
        <>
            <Head title="Home" />
            <div className="min-h-screen bg-gray-100">
                <nav className="bg-white shadow-sm">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between h-16">
                            <div className="flex">
                                <div className="flex-shrink-0 flex items-center">
                                    <Link href="/">
                                        <img src="/tdc_logo_2.png" alt="TDC Ghana Ltd" className="h-12 w-auto" />
                                    </Link>
                                </div>
                                <div className="hidden sm:-my-px sm:ml-6 sm:flex sm:space-x-8">
                                    <Link href="/" className="border-indigo-500 text-gray-900 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
                                        Home
                                    </Link>
                                    <Link href="/posts" className="border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300 inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium">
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
                            <h2 className="text-2xl font-bold text-gray-900 mb-6">Latest Posts</h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                {posts.map((post) => (
                                    <div key={post.id} className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                        {post.featured_image_url && (
                                            <img src={post.featured_image_url} alt={post.title} className="w-full h-48 object-cover" />
                                        )}
                                        <div className="p-6">
                                            <div className="flex items-center mb-2">
                                                <span className="text-xs font-semibold bg-indigo-100 text-indigo-800 px-2 py-1 rounded">{post.category?.name}</span>
                                                <span className="text-xs text-gray-500 ml-auto">{new Date(post.published_at).toLocaleDateString()}</span>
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
                            {posts.length === 0 && (
                                <p className="text-gray-500 text-center py-10">No posts found.</p>
                            )}
                        </div>

                        <div className="mt-12 px-4 sm:px-0">
                            <h2 className="text-2xl font-bold text-gray-900 mb-6">Recent Projects</h2>
                            <div className="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                                {projects.map((project) => (
                                    <div key={project.id} className="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                                        {project.cover_image_url && (
                                            <img src={project.cover_image_url} alt={project.name} className="w-full h-48 object-cover" />
                                        )}
                                        <div className="p-6">
                                            <h3 className="text-lg font-bold text-gray-900 mb-2">{project.name}</h3>
                                            <p className="text-gray-600 text-sm mb-4 line-clamp-3">{project.description?.replace(/<[^>]*>?/gm, '')}</p>
                                        </div>
                                    </div>
                                ))}
                            </div>
                        </div>
                    </div>
                </main>
            </div>
        </>
    );
}

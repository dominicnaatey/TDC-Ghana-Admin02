import { Head } from '@inertiajs/react';

export default function Welcome() {
    return (
        <>
            <Head title="Welcome" />
            <div className="min-h-screen flex flex-col sm:justify-center items-center pt-6 sm:pt-0 bg-gray-100">
                <div className="w-full sm:max-w-md mt-6 px-6 py-4 bg-white shadow-md overflow-hidden sm:rounded-lg">
                    <h1 className="text-2xl font-bold text-center">Welcome to Inertia + React</h1>
                    <p className="mt-4 text-center text-gray-600">
                        This is a React component rendered by Inertia.js.
                    </p>
                </div>
            </div>
        </>
    );
}

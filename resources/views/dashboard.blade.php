<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                
                {{-- Success Message --}}
                @if(session('success'))
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-4">
                        {{ session('success') }}
                    </div>
                @endif

                {{-- URL Create Form (SuperAdmin ko nahi dikhega) --}}
                @if(Auth::user()->role != 1)
                    <h3 class="text-lg font-bold mb-4">Create New Short URL</h3>
                    <form action="{{ route('url.store') }}" method="POST" class="mb-8 flex gap-4">
                        @csrf
                        <input type="url" name="original_url" placeholder="Enter long URL here (e.g., https://google.com)" 
                               class="border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm w-full" required>
                        
                        <button type="submit" class="inline-flex items-center px-4 py-2 bg-gray-800 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-gray-700">
                            Shorten
                        </button>
                    </form>
                    <hr class="mb-8">
                @endif

                {{-- URLs List Table --}}
                <h3 class="text-lg font-bold mb-4">Short URLs List</h3>
                <div class="overflow-x-auto">
                    <table class="min-w-full border-collapse border border-gray-200">
                        <thead>
                            <tr class="bg-gray-100">
                                <th class="border border-gray-300 px-4 py-2 text-left">Original URL</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Short Link</th>
                                <th class="border border-gray-300 px-4 py-2 text-left">Clicks</th>
                                @if(Auth::user()->role == 1)
                                    <th class="border border-gray-300 px-4 py-2 text-left">Created By</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($urls as $url)
                            <tr>
                                <td class="border border-gray-300 px-4 py-2 text-sm text-gray-600 truncate max-w-xs">
                                    {{ $url->original_url }}
                                </td>
                                <td class="border border-gray-300 px-4 py-2">
                                    <a href="{{ route('short.url', $url->short_code) }}" target="_blank" class="text-blue-600 hover:underline font-bold">
                                        {{ url('/s/' . $url->short_code) }}
                                    </a>
                                </td>
                                <td class="border border-gray-300 px-4 py-2 text-center">
                                    {{ $url->clicks }}
                                </td>
                                @if(Auth::user()->role == 1)
                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-500">
                                        {{ $url->user->name ?? 'Unknown' }}
                                    </td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    
                    @if($urls->isEmpty())
                        <p class="text-center text-gray-500 mt-4">No URLs found yet.</p>
                    @endif
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
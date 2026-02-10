<x-app-layout>
    <div class="bg-gray-50 min-h-screen py-10">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-10">

            <!-- Header Section -->
            <div class="flex flex-col md:flex-row md:items-center justify-between pb-6 border-b border-gray-200">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900 tracking-tight">Accountant Dashboard</h1>
                    <p class="mt-2 text-sm text-gray-500">Manage clients, review bills, and process journal entries.</p>
                </div>
                <div class="mt-4 md:mt-0 flex flex-col items-end">
                    <span class="text-sm font-medium text-gray-900">Welcome, {{ Auth::user()->name }}</span>
                    <a href="{{ route('accountant.profile.edit') }}"
                        class="text-sm text-indigo-600 hover:text-indigo-800 hover:underline">Edit Profile</a>
                </div>
            </div>

            <!-- Profile Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <!-- Cert Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 p-3 bg-indigo-50 rounded-lg">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Certification</p>
                        <p class="text-lg font-bold text-gray-900">
                            {{ Auth::user()->accountantProfile->certification_number ?? 'N/A' }}</p>
                    </div>
                </div>

                <!-- Exp Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 p-3 bg-blue-50 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Experience</p>
                        <p class="text-lg font-bold text-gray-900">
                            {{ Auth::user()->accountantProfile->years_of_experience ?? '0' }} Years</p>
                    </div>
                </div>

                <!-- Clients Count Card -->
                <div class="bg-white rounded-xl shadow-sm border border-gray-100 p-6 flex items-start space-x-4">
                    <div class="flex-shrink-0 p-3 bg-purple-50 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z">
                            </path>
                        </svg>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-500">Active Clients</p>
                        <p class="text-lg font-bold text-gray-900">{{ $clients->count() }}</p>
                    </div>
                </div>
            </div>

            <!-- Content Area -->
            <div class="grid grid-cols-1 xl:grid-cols-3 gap-8">

                <!-- Main Column: Bill Processing (2/3 width on large screens) -->
                <div class="xl:col-span-2 space-y-6">
                    <div class="flex items-center justify-between">
                        <h2 class="text-xl font-bold text-gray-900">Pending Bills & Journal Entries</h2>

                        <!-- Filter placeholder (visual only for now) -->
                        <div class="flex space-x-2">
                            <span
                                class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-medium text-gray-600 cursor-pointer shadow-sm hover:bg-gray-50">All</span>
                            <span
                                class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-medium text-gray-600 cursor-pointer shadow-sm hover:bg-gray-50">Pending</span>
                            <span
                                class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-medium text-gray-600 cursor-pointer shadow-sm hover:bg-gray-50">Processed</span>
                        </div>
                    </div>

                    @if (session('status') === 'ocr-processed')
                        <div class="p-4 bg-green-50 border-l-4 border-green-400 rounded-r-md">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <svg class="h-5 w-5 text-green-400" viewBox="0 0 20 20" fill="currentColor">
                                        <path fill-rule="evenodd"
                                            d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                            clip-rule="evenodd" />
                                    </svg>
                                </div>
                                <div class="ml-3">
                                    <p class="text-sm text-green-700">OCR processing complete. Journal Entry created
                                        successfully.</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Bills Table Card -->
                    <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                        @if ($bills->isEmpty())
                            <div class="p-12 text-center">
                                <p class="text-gray-500">No bills uploaded by your clients yet.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gray-50/50">
                                        <tr>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                Client & Date</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                Bill Details</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                Attachment</th>
                                            <th
                                                class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">
                                                Status & Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 bg-white">
                                        @foreach ($bills as $bill)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex flex-col">
                                                        <span
                                                            class="text-sm font-medium text-gray-900">{{ $bill->user->name ?? 'Unknown' }}</span>
                                                        <span
                                                            class="text-xs text-gray-500">{{ $bill->created_at->format('M d, Y') }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4">
                                                    <div class="flex flex-col">
                                                        <span
                                                            class="text-sm font-medium text-gray-900">{{ $bill->title }}</span>
                                                        <span
                                                            class="text-xs font-mono text-gray-500">{{ $bill->reference }}</span>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <a href="{{ asset('storage/' . $bill->picture_path) }}" target="_blank"
                                                        class="group flex items-center text-sm text-gray-600 hover:text-indigo-600 transition-colors">
                                                        <svg class="mr-1.5 h-5 w-5 text-gray-400 group-hover:text-indigo-500"
                                                            fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                                stroke-width="2"
                                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z">
                                                            </path>
                                                        </svg>
                                                        View Receipt
                                                    </a>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    @if ($bill->journalEntry)
                                                        <div class="flex flex-col space-y-2">
                                                            <div class="flex items-center">
                                                                <span
                                                                    class="px-2 py-1 inline-flex text-xs leading-5 font-semibold rounded-full bg-green-100 text-green-800 border border-green-200">
                                                                    Processed
                                                                </span>
                                                            </div>
                                                            <div class="flex items-center space-x-3 text-xs font-medium">
                                                                <a href="{{ route('accountant.pdf.download', $bill->journalEntry->id) }}"
                                                                    class="text-gray-600 hover:text-indigo-600 transition-colors flex items-center">
                                                                    <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor"
                                                                        viewBox="0 0 24 24">
                                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                                            stroke-width="2"
                                                                            d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4">
                                                                        </path>
                                                                    </svg>
                                                                    PDF
                                                                </a>
                                                                <span class="text-gray-300">|</span>
                                                                <a href="{{ route('accountant.journal.edit', $bill->journalEntry->id) }}"
                                                                    class="text-indigo-600 hover:text-indigo-800 transition-colors">Edit</a>
                                                                <span class="text-gray-300">|</span>
                                                                <form method="POST"
                                                                    action="{{ route('accountant.journal.destroy', $bill->journalEntry->id) }}"
                                                                    onsubmit="return confirm('Delete this journal entry?');"
                                                                    class="inline">
                                                                    @csrf
                                                                    @method('DELETE')
                                                                    <button type="submit"
                                                                        class="text-red-600 hover:text-red-900 focus:outline-none transition-colors">
                                                                        Delete
                                                                    </button>
                                                                </form>
                                                            </div>
                                                        </div>
                                                    @else
                                                        <form method="POST" action="{{ route('accountant.bill.ocr', $bill->id) }}">
                                                            @csrf
                                                            <button type="submit"
                                                                class="inline-flex items-center px-3 py-1.5 border border-transparent text-xs font-medium rounded shadow-sm text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all transform hover:scale-105">
                                                                <svg class="mr-1.5 -ml-0.5 h-4 w-4" fill="none"
                                                                    stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round"
                                                                        stroke-width="2"
                                                                        d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z">
                                                                    </path>
                                                                </svg>
                                                                Process with OCR
                                                            </button>
                                                        </form>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Right Sidebar: Client List (1/3 width) -->
                <div class="xl:col-span-1">
                    <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                        <div class="p-6 border-b border-gray-100">
                            <h3 class="text-lg font-bold text-gray-900">Your Clients</h3>
                        </div>
                        <ul class="divide-y divide-gray-100">
                            @forelse ($clients as $client)
                                <li class="p-6 hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center space-x-4">
                                        <div class="flex-shrink-0">
                                            <span
                                                class="inline-block h-10 w-10 rounded-full bg-gray-100 flex items-center justify-center text-gray-500 font-bold">
                                                {{ substr($client->company_name, 0, 1) }}
                                            </span>
                                        </div>
                                        <div class="flex-1 min-w-0">
                                            <p class="text-sm font-medium text-gray-900 truncate">
                                                {{ $client->company_name }}
                                            </p>
                                            <p class="text-sm text-gray-500 truncate">
                                                {{ $client->user->name ?? 'User #' . $client->user_id }}
                                            </p>
                                        </div>
                                        <div>
                                            <a href="mailto:{{ $client->user->email ?? '#' }}"
                                                class="inline-flex items-center p-1.5 border border-transparent rounded-full shadow-sm text-white bg-gray-400 hover:bg-gray-500 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-400">
                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                        d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="mt-2 pl-14">
                                        <p class="text-xs text-gray-400 flex items-center">
                                            <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z">
                                                </path>
                                            </svg>
                                            {{ $client->phone_number }}
                                        </p>
                                    </div>
                                </li>
                            @empty
                                <li class="p-6 text-center text-gray-500 text-sm">
                                    No clients have assigned you yet.
                                </li>
                            @endforelse
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
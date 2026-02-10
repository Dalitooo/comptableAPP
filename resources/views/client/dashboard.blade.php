<x-app-layout>
    <div class="py-12 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-8">
            
            <!-- Welcome Section -->
            <div class="flex flex-col md:flex-row md:items-center md:justify-between">
                <div>
                    <h2 class="text-3xl font-bold text-gray-900 tracking-tight">
                        Dashboard
                    </h2>
                    <p class="mt-1 text-sm text-gray-500">Welcome back, {{ Auth::user()->name }}</p>
                </div>
                <!-- Optional: Quick Action or Date -->
                <div class="mt-4 md:mt-0">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium bg-indigo-50 text-indigo-700">
                        {{ now()->format('F d, Y') }}
                    </span>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                
                <!-- Left Column: Profile & Accountant (Stack) -->
                <div class="space-y-8 lg:col-span-1">
                    
                    <!-- Profile Card -->
                    <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100 transition-shadow hover:shadow-2xl">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-4">
                                <h3 class="text-lg font-bold text-gray-900 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path></svg>
                                    My Profile
                                </h3>
                                <a href="{{ route('client.profile.edit') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-500 transition-colors">
                                    Edit
                                </a>
                            </div>

                            @if (Auth::user()->clientProfile)
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between border-b border-gray-100 pb-2">
                                        <span class="text-gray-500">Company</span>
                                        <span class="font-medium text-gray-900">{{ Auth::user()->clientProfile->company_name }}</span>
                                    </div>
                                    <div class="flex justify-between border-b border-gray-100 pb-2">
                                        <span class="text-gray-500">Phone</span>
                                        <span class="font-medium text-gray-900">{{ Auth::user()->clientProfile->phone_number }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-500">Address</span>
                                        <span class="font-medium text-gray-900 text-right">{{ Auth::user()->clientProfile->address }}</span>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-6 bg-gray-50 rounded-lg border-2 border-dashed border-gray-200">
                                    <p class="text-gray-500 mb-3">Profile incomplete</p>
                                    <a href="{{ route('client.profile.create') }}" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-indigo-600 hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-all">
                                        Create Profile
                                    </a>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Accountant Card -->
                    @if (Auth::user()->clientProfile)
                        <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100 transition-shadow hover:shadow-2xl">
                            <div class="p-6">
                                <h3 class="text-lg font-bold text-gray-900 mb-4 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                                    My Accountant
                                </h3>

                                @if (Auth::user()->clientProfile->accountant)
                                    <div class="flex items-center gap-4 bg-green-50 p-4 rounded-xl border border-green-100">
                                        <div class="h-10 w-10 rounded-full bg-green-200 flex items-center justify-center text-green-700 font-bold">
                                            {{ substr(Auth::user()->clientProfile->accountant->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-900">{{ Auth::user()->clientProfile->accountant->name }}</p>
                                            <p class="text-xs text-green-700">Assigned</p>
                                        </div>
                                    </div>
                                @endif

                                <div class="mt-4">
                                    <form method="POST" action="{{ route('client.assign.accountant') }}">
                                        @csrf
                                        <label for="accountant_id" class="block text-sm font-medium text-gray-700 mb-1">
                                            {{ Auth::user()->clientProfile->accountant ? 'Change Accountant' : 'Assign Accountant' }}
                                        </label>
                                        <div class="flex gap-2">
                                            <select id="accountant_id" name="accountant_id" class="block w-full pl-3 pr-10 py-2 text-base border-gray-300 focus:outline-none focus:ring-indigo-500 focus:border-indigo-500 sm:text-sm rounded-lg transition-shadow">
                                                <option value="">Choose...</option>
                                                @foreach($accountants as $accountant)
                                                    <option value="{{ $accountant->id }}" {{ (Auth::user()->clientProfile->accountant_id == $accountant->id) ? 'selected' : '' }}>
                                                        {{ $accountant->name }}
                                                    </option>
                                                @endforeach
                                            </select>
                                            <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-gray-900 hover:bg-gray-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-900 transition-all">
                                                Save
                                            </button>
                                        </div>
                                        <x-input-error :messages="$errors->get('accountant_id')" class="mt-2" />
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>

                <!-- Right Column: Actions & Bills (Spans 2 columns) -->
                <div class="space-y-8 lg:col-span-2">

                    <!-- Upload Bill Card -->
                     <div class="bg-indigo-600 rounded-2xl shadow-xl overflow-hidden relative">
                        <!-- Decorative background pattern -->
                        <div class="absolute inset-0 opacity-10">
                            <svg class="h-full w-full" viewBox="0 0 100 100" preserveAspectRatio="none">
                                <path d="M0 100 C 20 0 50 0 100 100 Z" fill="white"/>
                            </svg>
                        </div>
                        
                        <div class="relative p-8">
                            <div class="flex items-center justify-between mb-6">
                                <div>
                                    <h3 class="text-2xl font-bold text-white">Upload New Bill</h3>
                                    <p class="text-indigo-100 mt-1">Submit your expenses for processing.</p>
                                </div>
                                <div class="h-12 w-12 bg-white/20 backdrop-blur-sm rounded-full flex items-center justify-center">
                                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12"></path></svg>
                                </div>
                            </div>

                            @if (session('status') === 'bill-uploaded')
                                <div class="mb-6 p-4 bg-white/10 backdrop-blur-md rounded-xl border border-white/20 flex items-center gap-3">
                                    <svg class="w-5 h-5 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                    <p class="text-white font-medium">{{ __('Bill uploaded successfully!') }}</p>
                                </div>
                            @endif

                            <form method="POST" action="{{ route('client.bill.store') }}" enctype="multipart/form-data" class="space-y-4">
                                @csrf
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="title" class="block text-sm font-medium text-indigo-100 mb-1">Bill Title</label>
                                        <input id="title" class="block w-full text-indigo-900 bg-white/95 border-0 rounded-lg shadow-sm focus:ring-2 focus:ring-white placeholder-indigo-300" type="text" name="title" placeholder="e.g. Office Supplies" value="{{ old('title') }}" required />
                                        <x-input-error :messages="$errors->get('title')" class="mt-2 text-white" />
                                    </div>
                                    <div>
                                        <label for="picture" class="block text-sm font-medium text-indigo-100 mb-1">Receipt Image</label>
                                        <input id="picture" class="block w-full text-sm text-indigo-900 bg-white/95 border-0 rounded-lg cursor-pointer focus:outline-none file:mr-4 file:py-2 file:px-4 file:rounded-md file:border-0 file:text-sm file:font-semibold file:bg-indigo-50 file:text-indigo-700 hover:file:bg-indigo-100" type="file" name="picture" required>
                                        <x-input-error :messages="$errors->get('picture')" class="mt-2 text-white" />
                                    </div>
                                </div>
                                <div class="flex justify-end pt-2">
                                    <button type="submit" class="px-6 py-2 bg-white text-indigo-600 font-bold rounded-lg shadow-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-offset-indigo-600 focus:ring-white transition-all transform hover:scale-105">
                                        {{ __('Upload Bill') }}
                                    </button>
                                </div>
                            </form>
                        </div>
                     </div>

                    <!-- Bills Table -->
                    <div class="bg-white overflow-hidden shadow-xl rounded-2xl border border-gray-100">
                        <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                            <h3 class="text-xl font-bold text-gray-900">My Uploaded Bills</h3>
                            <span class="px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-semibold">{{ $bills->count() }} Total</span>
                        </div>
                        
                        @if ($bills->isEmpty())
                            <div class="p-12 text-center">
                                <div class="mx-auto h-12 w-12 text-gray-300">
                                    <svg fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 13h6m-3-3v6m5 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                </div>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No bills yet</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by uploading your first bill above.</p>
                            </div>
                        @else
                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-100">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Date</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Reference</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Title</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Status</th>
                                            <th class="px-6 py-3 text-left text-xs font-semibold text-gray-500 uppercase tracking-wider">Action</th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-100">
                                        @foreach ($bills as $bill)
                                            <tr class="hover:bg-gray-50 transition-colors">
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-600">{{ $bill->created_at->format('M d, Y') }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-mono text-gray-500">{{ $bill->reference }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $bill->title }}</td>
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    @if ($bill->journalEntry)
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800 border border-green-200">
                                                            Processed
                                                        </span>
                                                    @else
                                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800 border border-yellow-200">
                                                            Pending
                                                        </span>
                                                    @endif
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                                    @if ($bill->journalEntry)
                                                        <a href="{{ route('client.pdf.download', $bill->journalEntry->id) }}" class="inline-flex items-center gap-1 text-indigo-600 hover:text-indigo-900 font-medium transition-colors">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                                            PDF
                                                        </a>
                                                    @else
                                                        <span class="text-gray-400 italic text-xs">Processing...</span>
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
            </div>
        </div>
    </div>
</x-app-layout>
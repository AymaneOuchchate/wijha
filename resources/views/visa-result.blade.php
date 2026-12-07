@extends('layouts.app')

@section('content')
<!-- AlpineJS Modal Wrapper -->
<div 
    x-data="{
        open: true,
        showHotelForm: false,
        city: '',
        destination: '{{ $result['destination'] ?? '' }}',
        searchHotels() {
            if (this.city.trim()) {
                window.location.href = '/hotels?city=' + 
                    encodeURIComponent(this.city) + 
                    '&destination=' + 
                    encodeURIComponent(this.destination);
            }
        }
    }"
    x-show="open"
    x-transition.opacity.duration.300ms
    class="fixed inset-0 z-50 flex items-center justify-center bg-gradient-to-br from-indigo-900/80 via-purple-900/70 to-pink-900/80 backdrop-blur-md"
>
    <div 
        @click.away="open = false"
        x-show="open"
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95 translate-y-4"
        x-transition:enter-end="opacity-100 scale-100 translate-y-0"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100 translate-y-0"
        x-transition:leave-end="opacity-0 scale-95 translate-y-4"
        class="relative bg-gradient-to-br from-white to-gray-50 max-w-4xl w-full mx-4 rounded-3xl shadow-2xl overflow-hidden border border-white/20"
    >
        <!-- Decorative Background Elements -->
        <div class="absolute top-0 right-0 w-40 h-40 bg-gradient-to-br from-blue-400/20 to-purple-500/20 rounded-full blur-2xl"></div>
        <div class="absolute bottom-0 left-0 w-32 h-32 bg-gradient-to-tr from-pink-400/20 to-yellow-500/20 rounded-full blur-2xl"></div>
        
        <!-- Close Button -->
        <button 
            @click="open = false"
            class="absolute top-4 right-4 z-10 p-2 bg-white/80 hover:bg-red-50 backdrop-blur-sm rounded-full text-gray-600 hover:text-red-600 transition-all duration-200 shadow-lg hover:shadow-xl group"
        >
            <svg class="w-6 h-6 group-hover:rotate-90 transition-transform duration-200" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>

        <div class="relative p-8">
            <!-- Header Section -->
            <div class="flex items-center gap-4 mb-8 pb-6 border-b border-gray-200">
                <div class="p-3 bg-gradient-to-br from-blue-500 to-purple-600 rounded-2xl shadow-lg">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path d="M3.75 5.25h16.5M4.5 9.75h15M6 14.25h12M7.5 18.75h9" />
                    </svg>
                </div>
                <div>
                    <h1 class="text-4xl font-bold bg-gradient-to-r from-blue-600 to-purple-600 bg-clip-text text-transparent">
                        Informations Visa
                    </h1>
                    <p class="text-gray-600 mt-1">Détails complets pour votre voyage</p>
                </div>
            </div>

            <!-- Alert if error -->
            @if(isset($result['error']) && $result['error'])
                <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-400 text-red-800 px-6 py-4 rounded-xl mb-8 shadow-sm">
                    <div class="flex items-center gap-3">
                        <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                        </svg>
                        <div>
                            <strong class="font-semibold">Erreur:</strong> 
                            <span class="ml-1">{{ $result['message'] ?? 'Impossible de récupérer les informations visa.' }}</span>
                        </div>
                    </div>
                </div>
            @else
                <!-- Main Content -->
                <div class="space-y-8">
                    <!-- Country Header -->
                    <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
                        <h2 class="text-3xl font-bold text-gray-900 mb-2">
                            Passeport de: {{ $result['passport_of'] }} 
                            <span class="text-lg text-blue-600 font-medium">({{ $result['passport_code'] }})</span>
                        </h2>
                        <div class="flex items-center gap-2 text-gray-600">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z"/>
                            </svg>
                            <span>Destination: {{ $result['destination'] }}</span>
                        </div>
                    </div>

                    <!-- Information Grid -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Visa Status Card -->
                        <div class="col-span-full bg-gradient-to-r {{ strtolower($result['visa']) === 'visa not required' ? 'from-green-50 to-emerald-50 border-green-200' : 'from-red-50 to-pink-50 border-red-200' }} border rounded-2xl p-6 shadow-sm">
                            <div class="flex items-center gap-3">
                                <div class="p-2 {{ strtolower($result['visa']) === 'visa not required' ? 'bg-green-100' : 'bg-red-100' }} rounded-xl">
                                    @if(strtolower($result['visa']) === 'visa not required')
                                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    @else
                                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m9-.75a9 9 0 11-18 0 9 9 0 0118 0zm-9 3.75h.008v.008H12v-.008z"/>
                                        </svg>
                                    @endif
                                </div>
                                <div>
                                    <h3 class="font-semibold text-gray-800">Statut Visa</h3>
                                    <p class="text-xl font-bold {{ strtolower($result['visa']) === 'visa not required' ? 'text-green-700' : 'text-red-700' }}">
                                        {{ $result['visa'] }}
                                    </p>
                                </div>
                            </div>
                        </div>

                        <!-- Info Cards -->
                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18h2.25m-2.25 0h-2.25m-13.5 18H2.25m0 0h2.25"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Capitale</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['capital'] }}</p>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818l.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12s-1.536-.219-2.121-.659c-1.172-.879-1.172-2.303 0-3.182C10.464 7.219 11.232 7 12 7s1.536.219 2.121.659"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Devise</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['currency'] }}</p>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-purple-100 rounded-lg">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Durée de séjour</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['stay_of'] }}</p>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-orange-100 rounded-lg">
                                    <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 002.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 00-1.123-.08m-5.801 0c-.065.21-.1.433-.1.664 0 .414.336.75.75.75h4.5a.75.75 0 00.75-.75 2.25 2.25 0 00-.1-.664m-5.8 0A2.251 2.251 0 0113.5 2.25H15c1.012 0 1.867.668 2.15 1.586m-5.8 0c-.376.023-.75.05-1.124.08C9.095 4.01 8.25 4.973 8.25 6.108V8.25m0 0H4.875c-.621 0-1.125.504-1.125 1.125v11.25c0 .621.504 1.125 1.125 1.125h9.75c.621 0 1.125-.504 1.125-1.125V9.375c0-.621-.504-1.125-1.125-1.125H8.25zM6.75 12h.008v.008H6.75V12zm0 3h.008v.008H6.75V15zm0 3h.008v.008H6.75V18z"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Validité passeport</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['pass_valid'] }}</p>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-teal-100 rounded-lg">
                                    <svg class="w-5 h-5 text-teal-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Code téléphone</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['phone_code'] }}</p>
                        </div>

                        <div class="bg-white rounded-xl p-6 shadow-sm border border-gray-100 hover:shadow-md transition-shadow">
                            <div class="flex items-center gap-3 mb-3">
                                <div class="p-2 bg-indigo-100 rounded-lg">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3s-4.5 4.03-4.5 9 2.015 9 4.5 9z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v1.5m0 0V12m0-1.5h1.5M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                    </svg>
                                </div>
                                <h4 class="font-semibold text-gray-800">Fuseau horaire</h4>
                            </div>
                            <p class="text-lg text-gray-700">{{ $result['timezone'] }}</p>
                        </div>
                    </div>

                    <!-- Exceptions Section -->
                    @if(!empty($result['except_text']))
                        <div class="bg-amber-50 border border-amber-200 rounded-2xl p-6">
                            <div class="flex items-start gap-3">
                                <div class="p-2 bg-amber-100 rounded-lg mt-1">
                                    <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-semibold text-amber-800 mb-2">Exceptions importantes</h4>
                                    <p class="text-amber-700 leading-relaxed">{{ $result['except_text'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endif

                    <!-- Action Buttons -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <!-- Hotels Button -->
                        <button 
                            @click="showHotelForm = true" 
                            class="group relative overflow-hidden bg-gradient-to-r from-blue-500 to-blue-600 hover:from-blue-600 hover:to-blue-700 text-white font-semibold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200"
                        >
                            <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                            <div class="relative flex items-center justify-center gap-3">
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 21h16.5M4.5 3h15M5.25 3v18M18.75 3v18M9 6.75h1.5m-1.5 3h1.5m-1.5 3h1.5M21 9.75H12M21 14.25H12"/>
                                </svg>
                                <span>Vérifier les Hôtels</span>
                            </div>
                        </button>

                        @if(!empty($result['embassy']))
                            <a href="{{ $result['embassy'] }}" target="_blank" class="group relative overflow-hidden bg-gradient-to-r from-emerald-500 to-emerald-600 hover:from-emerald-600 hover:to-emerald-700 text-white font-semibold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                                <div class="relative flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 21h19.5m-18-18v18m2.25-18v18m13.5-18v18m2.25-18h2.25m-2.25 0h-2.25m-13.5 18H2.25m0 0h2.25"/>
                                    </svg>
                                    <span>Site Ambassade</span>
                                </div>
                            </a>
                        @endif

                        @if(!empty($result['link']))
                            <a href="{{ $result['link'] }}" target="_blank" class="group relative overflow-hidden bg-gradient-to-r from-purple-500 to-purple-600 hover:from-purple-600 hover:to-purple-700 text-white font-semibold py-4 px-6 rounded-2xl shadow-lg hover:shadow-xl transform hover:-translate-y-1 transition-all duration-200">
                                <div class="absolute inset-0 bg-gradient-to-r from-white/0 via-white/10 to-white/0 -translate-x-full group-hover:translate-x-full transition-transform duration-700"></div>
                                <div class="relative flex items-center justify-center gap-3">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25"/>
                                    </svg>
                                    <span>Plus d'infos</span>
                                </div>
                            </a>
                        @endif
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Hotel Search Form Modal -->
    <div 
        x-show="showHotelForm" 
        x-transition:enter="transition ease-out duration-300"
        x-transition:enter-start="opacity-0 scale-95"
        x-transition:enter-end="opacity-100 scale-100"
        x-transition:leave="transition ease-in duration-200"
        x-transition:leave-start="opacity-100 scale-100"
        x-transition:leave-end="opacity-0 scale-95"
        class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50"
    >
        <div class="bg-white rounded-2xl shadow-xl max-w-md w-full p-6" @click.stop>
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-xl font-bold text-gray-800">Rechercher des hôtels à <span x-text="destination" class="text-blue-600"></span></h3>
                <button @click="showHotelForm = false" class="text-gray-500 hover:text-gray-700">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
            
            <form action="{{ route('hotel.check') }}" method="POST">
                @csrf 
                
                <div class="mb-6">
                    <label for="city" class="block text-sm font-medium text-gray-700 mb-2">Ville spécifique</label>
                    <input 
                        type="text" 
                        id="city" 
                        name="ville"
                        x-model="city"
                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-200"
                        placeholder="Entrez le nom de la ville (ex: Paris)"
                        required
                        autofocus
                    >
                    <p class="mt-2 text-sm text-gray-500">Nous chercherons les hôtels disponibles dans cette ville</p>
                </div>
            
                <!-- Boutons -->
                <div class="flex justify-end gap-3 pt-4 border-t border-gray-200">
                    <button 
                        type="button" 
                        @click="showHotelForm = false"
                        class="px-5 py-2.5 text-sm font-medium text-gray-700 bg-gray-100 rounded-lg hover:bg-gray-200 transition-colors duration-200"
                    >
                        Annuler
                    </button>
                    <button 
                        type="submit" 
                        class="px-5 py-2.5 text-sm font-medium text-white bg-blue-600 rounded-lg hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors duration-200"
                    >
                        <span class="flex items-center gap-2">
                            <svg x-show="!loading" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            <svg x-show="loading" class="animate-spin w-5 h-5" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                            </svg>
                            Rechercher
                        </span>
                    </button>
                </div>
            </form>            
        </div>
    </div>
</div>

<!-- Same information displayed on the page (hidden when modal is open) -->
<div x-show="!open" class="min-h-screen bg-gradient-to-br from-gray-50 to-blue-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="bg-white rounded-3xl shadow-xl overflow-hidden border border-gray-100">
            <!-- Same content structure as modal, but with different styling -->
            <div class="bg-gradient-to-r from-blue-600 to-purple-600 px-8 py-12 text-white">
                <div class="flex items-center gap-4">
                    <div class="p-4 bg-white/20 rounded-2xl backdrop-blur-sm">
                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path d="M3.75 5.25h16.5M4.5 9.75h15M6 14.25h12M7.5 18.75h9" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="text-5xl font-bold mb-2">Informations Visa</h1>
                        <p class="text-blue-100 text-xl">Guide complet pour votre voyage</p>
                    </div>
                </div>
            </div>

            <div class="p-8">
                <!-- Same content structure as modal -->
                @if(isset($result['error']) && $result['error'])
                    <div class="bg-gradient-to-r from-red-50 to-pink-50 border-l-4 border-red-400 text-red-800 px-6 py-4 rounded-xl mb-8 shadow-sm">
                        <div class="flex items-center gap-3">
                            <svg class="w-6 h-6 text-red-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
                            </svg>
                            <div>
                                <strong class="font-semibold">Erreur:</strong> 
                                <span class="ml-1">{{ $result['message'] ?? 'Impossible de récupérer les informations visa.' }}</span>
                            </div>
                        </div>
                    </div>
                @else
                    <!-- Content repeated from modal with same styling -->
                    <div class="space-y-8">
                        <!-- Country Header -->
                        <div class="bg-gradient-to-r from-blue-50 to-indigo-50 rounded-2xl p-6 border border-blue-100">
                            <h2 class="text-3xl font-bold text-gray-900 mb-2">
                                Passeport de: {{ $result['passport_of'] }} 
                                <span class="text-lg text-blue-600 font-medium">({{ $result['passport_code'] }})</span>
                            </h2>
                            <div class="flex items-center gap-2 text-gray-600">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a7.5 7.5 0 1115 0z"/>
                                </svg>
                                <span>Destination: {{ $result['destination'] }}</span>
                            </div>
                        </div>

                        <!-- Rest of the content... -->
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
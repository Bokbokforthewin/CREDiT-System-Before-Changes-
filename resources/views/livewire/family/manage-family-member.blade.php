<div class="min-h-screen bg-overlay py-4 sm:py-6 lg:py-8 px-3 sm:px-4 lg:px-8 relative" 
     x-data="familyMemberManager()" 
     x-init="init()">

     <div class="relative z-10">

     <div class="max-w-7xl mx-auto mb-6 sm:mb-8">
        <div class="glass-card rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 hover-lift slide-in">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6">
                <div class="flex items-center space-x-3 sm:space-x-6 w-full sm:w-auto">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-yellow-400 to-orange-500 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-xl flex-shrink-0">
                        <svg class="w-8 h-8 sm:w-10 sm:h-10 text-blue-900" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 leading-tight">
                            <span class="text-yellow-400">{{ $currentFamilyName }}</span> Members
                        </h1>
                        <p class="text-blue-200 text-base sm:text-lg">Manage your family members and their access</p>
                    </div>
                </div>
                <div class="text-left sm:text-right w-full sm:w-auto">
                    <div class="text-2xl sm:text-3xl font-bold text-yellow-400" x-text="currentTime"></div>
                    <div class="text-blue-200 text-sm sm:text-base" x-text="currentDate"></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Action Buttons -->
    <div class="max-w-7xl mx-auto mb-6 sm:mb-8">
        <div class="flex flex-col sm:flex-row gap-4 justify-between">
            <div class="flex flex-col sm:flex-row gap-3 flex-wrap">
                <a href="{{ route('family.family-dashboard') }}" 
                   class="glass-card hover-lift rounded-xl px-4 sm:px-6 py-3 sm:py-4 text-white flex items-center justify space-x-3 transition-all duration-300 group w-full sm:w-auto">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                        </svg>
                    </div>
                    <span class="font-semibold text-base sm:text-lg">Back to Dashboard</span>
                </a>
                
                <button wire:click="openEditModal"
                        class="glass-card hover-lift rounded-xl px-4 sm:px-6 py-3 sm:py-4 text-white flex items-center justify space-x-3 transition-all duration-300 group w-full sm:w-auto">
                    <div class="w-8 h-8 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                    </div>
                    <span class="font-semibold text-base sm:text-lg">Add New Member</span>
                </button>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto mb-6">
            <div x-show="showToast" 
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 transform translate-x-full"
                x-transition:enter-end="opacity-100 transform translate-x-0"
                x-transition:leave="transition ease-in duration-200"
                x-transition:leave-start="opacity-100 transform translate-x-0"
                x-transition:leave-end="opacity-0 transform translate-x-full"
                class="glass-card rounded-xl p-4 border-l-4 mb-4"
                :class="toastType === 'success' ? 'border-green-400' : 'border-red-400'">
                <div class="flex items-center">
                    <svg x-show="toastType === 'success'" class="w-6 h-6 text-green-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    <svg x-show="toastType === 'error'" class="w-6 h-6 text-red-400 mr-3 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    <span class="text-white font-semibold" x-text="toastMessage"></span>
                </div>
            </div>
        </div>

    <!-- Current Family Members -->
    <div class="max-w-7xl mx-auto">
        <div class="glass-card rounded-2xl sm:rounded-3xl overflow-hidden hover-lift">
            <div class="p-4 sm:p-6 lg:p-8 border-b border-white/20">
                <h3 class="text-xl sm:text-2xl font-bold text-white flex items-center">
                    <div class="w-10 h-10 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-lg flex items-center justify-center mr-4">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    Current Family Members
                </h3>
            </div>

            <div class="p-4 sm:p-6 lg:p-8">
                @if($family->members->isEmpty())
                    <div class="text-center py-12">
                        <svg class="w-16 h-16 text-blue-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                        <p class="text-blue-200 text-lg font-medium mb-2">No family members found</p>
                        <p class="text-blue-300 text-sm">Add your first family member to get started</p>
                    </div>
                @else
                    <!-- Mobile Card View -->
                    <div class="block sm:hidden space-y-4">
                        @foreach($family->members as $member)
                            <div class="glass-card rounded-xl p-4 hover-lift">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center space-x-3">
                                        <div class="w-10 h-10 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center">
                                            <span class="text-white font-bold text-sm">{{ substr($member->name, 0, 2) }}</span>
                                        </div>
                                        <div>
                                            <h4 class="text-white font-semibold text-base">{{ $member->name }}</h4>
                                            <p class="text-blue-200 text-xs">{{ $member->email ?? 'No email' }}</p>
                                        </div>
                                    </div>
                                    <div class="{{ $member->role === 'head' ? 'bg-yellow-400 text-blue-900' : 'bg-green-400 text-white' }} px-2 py-1 rounded-lg text-xs font-bold">
                                        {{ $member->role === 'head' ? 'Head' : 'Member' }}
                                    </div>
                                </div>
                                <div class="text-sm text-blue-200 space-y-1 mb-3">
                                    <div><span class="font-medium">RFID:</span> {{ $member->rfid_code ?? 'Not set' }}</div>
                                </div>
                                <div class="flex flex-wrap gap-2">
                                    <button wire:click="openEditMemberModal({{ $member->id }})"
                                            class="px-3 py-1 bg-indigo-600/20 text-indigo-400 rounded-lg hover:bg-indigo-600/30 transition text-sm font-medium">
                                        Edit
                                    </button>
                                    @if($member->role !== 'head')
                                        <button wire:click="confirmDeleteMember({{ $member->id }})"
                                                class="px-3 py-1 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 transition text-sm font-medium">
                                            Delete
                                        </button>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <!-- Desktop Table View -->
                    <div class="hidden sm:block overflow-x-auto">
                        <table class="w-full text-sm text-left">
                            <thead class="bg-white/5">
                                <tr>
                                    <th class="px-6 py-4 text-blue-200 uppercase text-xs font-semibold tracking-wider">Member Name</th>
                                    <th class="px-6 py-4 text-blue-200 uppercase text-xs font-semibold tracking-wider">Email</th>
                                    <th class="px-6 py-4 text-blue-200 uppercase text-xs font-semibold tracking-wider">RFID Code</th>
                                    <th class="px-6 py-4 text-blue-200 uppercase text-xs font-semibold tracking-wider">Role</th>
                                    <th class="px-6 py-4 text-blue-200 uppercase text-xs font-semibold tracking-wider text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/10">
                                @foreach($family->members as $member)
                                    <tr class="hover:bg-white/5 transition-colors duration-200">
                                        <td class="px-6 py-4">
                                            <div class="flex items-center">
                                                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                                                    <span class="text-white font-bold text-sm">{{ substr($member->name, 0, 1) }}</span>
                                                </div>
                                                <span class="text-white font-medium text-base">{{ $member->name }}</span>
                                            </div>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-blue-200 font-medium">{{ $member->email ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="text-blue-200 font-medium">{{ $member->rfid_code ?? '-' }}</span>
                                        </td>
                                        <td class="px-6 py-4">
                                            <span class="{{ $member->role === 'head' ? 'bg-yellow-400 text-blue-900' : 'bg-green-400 text-white' }} px-3 py-1 rounded-lg text-xs font-bold">
                                                {{ $member->role === 'head' ? 'Head of Family' : 'Family Member' }}
                                            </span>
                                        </td>
                                        <td class="px-6 py-4 text-right">
                                            <div class="flex items-center justify-end space-x-2">
                                                <button wire:click="openEditMemberModal({{ $member->id }})"
                                                        class="px-4 py-2 bg-indigo-600/20 text-indigo-400 rounded-lg hover:bg-indigo-600/30 transition font-medium">
                                                    Edit
                                                </button>
                                                @if($member->role !== 'head')
                                                    <button wire:click="confirmDeleteMember({{ $member->id }})"
                                                            class="px-4 py-2 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 transition font-medium">
                                                        Delete
                                                    </button>
                                                @endif
                                            </div>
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

    <!-- Add New Member Modal -->
@if ($editModal)
<div x-show="showEditModal" 
     x-cloak
     x-transition:enter="transition ease-out duration-300"
     x-transition:enter-start="opacity-0 scale-90"
     x-transition:enter-end="opacity-100 scale-100"
     x-transition:leave="transition ease-in duration-200"
     x-transition:leave-start="opacity-100 scale-100"
     x-transition:leave-end="opacity-0 scale-90"
     class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-sm z-50 p-4">
    <div class="glass-card rounded-2xl sm:rounded-3xl p-6 sm:p-8 w-full max-w-md mx-auto hover-lift max-h-[80vh] overflow-y-auto">
        <div class="flex items-center justify-between mb-6">
            <div class="flex items-center">
                <div class="w-12 h-12 bg-gradient-to-br from-green-500 to-green-600 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <h2 class="text-xl sm:text-2xl font-bold text-white">Add New Member</h2>
            </div>
            <button wire:click="$set('editModal', false)" class="text-blue-200 hover:text-white">
                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        @error('familyMembers')
            <div class="mb-4 glass-card bg-red-500/10 border border-red-400/30 rounded-xl p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-red-400 font-medium">{{ $message }}</span>
                </div>
            </div>
        @enderror

        <div class="space-y-4 mb-6">
            @foreach ($familyMembers as $index => $member)
                <div class="glass-card bg-white/5 rounded-xl p-4">
                    <div class="grid grid-cols-1 gap-4">
                        <div>
                            <label class="block text-sm font-semibold text-blue-200 mb-3">Name *</label>
                            <input type="text" 
                                   wire:model="familyMembers.{{ $index }}.name"
                                   class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                                   placeholder="Enter member name...">
                            @error("familyMembers.$index.name")
                                <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                            @if($this->hasDuplicateName($index))
                                <span class="text-red-400 text-sm mt-1">This name already exists in the family</span>
                            @endif
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-blue-200 mb-3">Email (Optional)</label>
                            <input type="email" 
                                   wire:model="familyMembers.{{ $index }}.email"
                                   class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                                   placeholder="Enter email address...">
                            @error("familyMembers.$index.email")
                                <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                            @if($this->hasDuplicateEmail($index))
                                <span class="text-red-400 text-sm mt-1">This email already exists in the family</span>
                            @enderror
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-blue-200 mb-3">RFID Code (Optional)</label>
                            <input type="text" 
                                   wire:model="familyMembers.{{ $index }}.rfid"
                                   class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                                   placeholder="Enter RFID code...">
                            @error("familyMembers.$index.rfid")
                                <span class="text-red-400 text-sm mt-1">{{ $message }}</span>
                            @enderror
                            @if($this->hasDuplicateRfid($index))
                                <span class="text-red-400 text-sm mt-1">This RFID code already exists in the family</span>
                            @enderror
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($deleteError)
            <div class="mb-4 glass-card bg-red-500/10 border border-red-400/30 rounded-xl p-4">
                <div class="flex items-center">
                    <svg class="w-5 h-5 text-red-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-red-400 font-medium">{{ $deleteError }}</span>
                </div>
            </div>
        @endif

        <!-- Add Another Member Button -->
        <div class="mb-6">
            <button wire:click="addMemberField"
                    class="glass-card hover-lift rounded-xl px-4 py-3 text-white flex items-center space-x-3 transition-all duration-300 group w-full">
                <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-200">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                </div>
                <span class="font-semibold">Add Another Member</span>
            </button>
        </div>

        <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-white/20">
            <button wire:click="$set('editModal', false)" 
                    class="w-full sm:w-auto px-6 py-3 glass-card bg-white/10 text-blue-200 rounded-xl hover:bg-white/20 transition font-semibold">
                Cancel
            </button>
            <button wire:click="saveNewMembers"
                    class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 transition font-semibold shadow-lg">
                Save Member{{ count($familyMembers) > 1 ? 's' : '' }}
            </button>
        </div>
    </div>
</div>
@endif

    <!-- Edit Single Member Modal -->
    @if ($editMemberModal)
        <div x-show="showEditMemberModal" 
             x-cloak
             x-transition:enter="transition ease-out duration-300"
             x-transition:enter-start="opacity-0 scale-90"
             x-transition:enter-end="opacity-100 scale-100"
             x-transition:leave="transition ease-in duration-200"
             x-transition:leave-start="opacity-100 scale-100"
             x-transition:leave-end="opacity-0 scale-90"
             class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-sm z-50 p-4">
            <div class="glass-card rounded-2xl sm:rounded-3xl p-6 sm:p-8 w-full max-w-md mx-auto hover-lift">
                <div class="flex items-center justify-between mb-6">
                    <div class="flex items-center">
                        <div class="w-12 h-12 bg-gradient-to-br from-indigo-500 to-indigo-600 rounded-xl flex items-center justify-center mr-4">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <h2 class="text-xl font-bold text-white">Edit Member</h2>
                    </div>
                    <button wire:click="$set('editMemberModal', false)" class="text-blue-200 hover:text-white">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="space-y-4 mb-6">
                    <div>
                        <label class="block text-sm font-semibold text-blue-200 mb-3">Name</label>
                        <input type="text"
                               wire:model="editingMember.name"
                               class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                               placeholder="Enter name..."
                               @if($editingMember['is_head'] ?? false) readonly @endif>
                        @error('editingMember.name')
                            <div class="flex items-center mt-2">
                                <svg class="w-4 h-4 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-red-400 text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-blue-200 mb-3">Email (Optional)</label>
                        <input type="email"
                               wire:model="editingMember.email"
                               class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                               placeholder="Enter email...">
                        @error('editingMember.email')
                            <div class="flex items-center mt-2">
                                <svg class="w-4 h-4 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-red-400 text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-blue-200 mb-3">RFID Code (Optional)</label>
                        <input type="text"
                               wire:model="editingMember.rfid"
                               class="w-full glass-input rounded-xl px-4 py-3 text-white placeholder-blue-200 focus:outline-none text-base"
                               placeholder="Enter RFID...">
                        @error('editingMember.rfid')
                            <div class="flex items-center mt-2">
                                <svg class="w-4 h-4 text-red-400 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <span class="text-red-400 text-sm">{{ $message }}</span>
                            </div>
                        @enderror
                    </div>
                    
                    @if($editingMember['is_head'] ?? false)
                        <div class="glass-card bg-yellow-400/20 border border-yellow-400/30 rounded-xl p-4">
                            <div class="flex items-center">
                                <svg class="w-5 h-5 text-yellow-400 mr-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                </svg>
                                <span class="text-yellow-400 font-medium">Head of Family - This member cannot be deleted</span>
                            </div>
                        </div>
                    @endif
                </div>

                <div class="flex flex-col-reverse sm:flex-row justify-end gap-3 pt-4 border-t border-white/20">
                    <button wire:click="$set('editMemberModal', false)" 
                            class="w-full sm:w-auto px-6 py-3 glass-card bg-white/10 text-blue-200 rounded-xl hover:bg-white/20 transition font-semibold">
                        Cancel
                    </button>
                    <button wire:click="updateMember"
                            class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-green-600 to-green-700 text-white rounded-xl hover:from-green-700 hover:to-green-800 transition font-semibold shadow-lg">
                        Update Member
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Replace the entire Member Delete Confirmation Modal section with this: -->
    @if ($showDeleteMemberModal)
    <div class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-sm z-50 p-4">
        <div class="glass-card rounded-2xl sm:rounded-3xl p-6 sm:p-8 w-full max-w-sm mx-auto hover-lift">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-white">Confirm Member Deletion</h2>
            </div>
            
            <p class="text-blue-200 mb-6 text-base leading-relaxed">
                Are you sure you want to delete <strong>{{ $memberToDeleteName }}</strong> from your family? This action cannot be undone.
            </p>
            
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                <button wire:click="$set('showDeleteMemberModal', false)"
                        class="w-full sm:w-auto px-6 py-3 glass-card bg-white/10 text-blue-200 rounded-xl hover:bg-white/20 transition font-semibold">
                    Cancel
                </button>
                <button wire:click="deleteMember"
                        class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition font-semibold shadow-lg">
                    Delete Member
                </button>
            </div>
        </div>
    </div>
    @endif

    <!-- Bulk Edit Member Delete Confirmation Modal -->
    <div x-show="showMemberDeleteModal" 
         x-cloak
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0 scale-90"
         x-transition:enter-end="opacity-100 scale-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100 scale-100"
         x-transition:leave-end="opacity-0 scale-90"
         class="fixed inset-0 flex items-center justify-center bg-black/60 backdrop-blur-sm z-50 p-4">
        <div class="glass-card rounded-2xl sm:rounded-3xl p-6 sm:p-8 w-full max-w-sm mx-auto hover-lift">
            <div class="flex items-center mb-6">
                <div class="w-12 h-12 bg-gradient-to-br from-red-500 to-red-600 rounded-xl flex items-center justify-center mr-4">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.728-.833-2.498 0L3.316 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                </div>
                <h2 class="text-lg sm:text-xl font-bold text-white">Confirm Member Removal</h2>
            </div>
            
            <p class="text-blue-200 mb-6 text-base leading-relaxed">
                Are you sure you want to remove <strong x-text="memberToDeleteName"></strong> from your family?
            </p>
            
            <div class="flex flex-col-reverse sm:flex-row justify-end gap-3">
                <button @click="showMemberDeleteModal = false; memberDeleteIndex = null; memberToDeleteName = ''"
                        class="w-full sm:w-auto px-6 py-3 glass-card bg-white/10 text-blue-200 rounded-xl hover:bg-white/20 transition font-semibold">
                    Cancel
                </button>
                <button @click="removeMemberConfirmed"
                        class="w-full sm:w-auto px-6 py-3 bg-gradient-to-r from-red-600 to-red-700 text-white rounded-xl hover:from-red-700 hover:to-red-800 transition font-semibold shadow-lg">
                    Remove Member
                </button>
            </div>
        </div>
    </div>

    </div>

    <style>
        .bg-overlay {
            background-image: url("{{ asset('images/bg_cpac.png') }}");
            background-attachment: fixed;
            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }
        .image-overlay {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(1, 1, 1, 0.2);
            pointer-events: none;
            backdrop-filter: blur(8px);
            z-index: auto;
        }
        
        .glass-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .glass-input {
            background: rgba(255, 255, 255, 0.15);
            backdrop-filter: blur(8px);
            border: 1px solid rgba(255, 255, 255, 0.3);
        }
        
        .glass-input:focus {
            background: rgba(255, 255, 255, 0.2);
            border-color: rgba(251, 191, 36, 0.8);
            box-shadow: 0 0 0 3px rgba(251, 191, 36, 0.2);
        }
        
        .hover-lift {
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }
        
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
        }
        
        @keyframes slideInUp {
            from {
                opacity: 0;
                transform: translateY(20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
        
        .slide-in {
            animation: slideInUp 0.6s ease-out;
        }

        /* Mobile optimizations */
        @media (max-width: 640px) {
            .hover-lift:hover {
                transform: none;
                box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            }
            
            button, a, select, input {
                min-height: 44px;
            }
        }

        [x-cloak] { 
            display: none !important; 
        }
    </style>

    <script>
        function familyMemberManager() {
            return {
                // Time and date
                currentTime: '',
                currentDate: '',
                
                // Modal states
                showEditModal: @entangle('editModal'),
                showEditMemberModal: @entangle('editMemberModal'),
                showDeleteMemberModal: false,
                showMemberDeleteModal: false,
                
                // Toast notifications
                showToast: false,
                toastMessage: '',
                toastType: 'success',
                
                // Member deletion tracking
                memberDeleteIndex: null,
                memberToDeleteName: '',

                init() {
                    this.updateTime();
                    setInterval(() => {
                        this.updateTime();
                    }, 1000);

                    // Listen for Livewire toast events
                    Livewire.on('show-toast', (data) => {
                        this.showToastNotification(data.message, data.type);
                    });

                    // Listen for Livewire events
                    this.$wire.on('membersUpdated', () => {
                        this.showToastNotification('Family members updated successfully!', 'success');
                    });

                    this.$wire.on('memberUpdated', () => {
                        this.showToastNotification('Member updated successfully!', 'success');
                    });

                    this.$wire.on('memberDeleted', () => {
                        this.showToastNotification('Member deleted successfully!', 'success');
                    });

                    this.$wire.on('error', (message) => {
                        this.showToastNotification(message, 'error');
                    });
                },

                updateTime() {
                    const now = new Date();
                    this.currentTime = now.toLocaleTimeString('en-US', {
                        hour: '2-digit',
                        minute: '2-digit',
                    });
                    this.currentDate = now.toLocaleDateString('en-US', {
                        weekday: 'long',
                        year: 'numeric',
                        month: 'long',
                        day: 'numeric'
                    });
                },

                showToastNotification(message, type = 'success') {
                    this.toastMessage = message;
                    this.toastType = type;
                    this.showToast = true;
                    
                    setTimeout(() => {
                        this.showToast = false;
                    }, 5000);
                },

                confirmRemoveMember(index, memberName) {
                    this.memberDeleteIndex = index;
                    this.memberToDeleteName = memberName;
                    this.showMemberDeleteModal = true;
                },

                removeMemberConfirmed() {
                    if (this.memberDeleteIndex !== null) {
                        this.$wire.call('removeMemberConfirmed', this.memberDeleteIndex);
                        this.showMemberDeleteModal = false;
                        this.memberDeleteIndex = null;
                        this.memberToDeleteName = '';
                    }
                }
            }
        }
    </script>
    <div class="image-overlay"></div>
</div>
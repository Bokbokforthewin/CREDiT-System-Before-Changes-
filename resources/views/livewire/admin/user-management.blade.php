<div class="min-h-screen bg-overlay py-4 sm:py-6 lg:py-8 px-3 sm:px-4 lg:px-8 relative" 
     x-data="userManagementManager()" 
     x-init="init()">
     
     <div class="relative z-10">
    <!-- Header Section -->
    <div class="max-w-7xl mx-auto mb-6 sm:mb-8">
        <div class="glass-card rounded-2xl sm:rounded-3xl p-4 sm:p-6 lg:p-8 hover-lift slide-in">
            <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4 sm:gap-6">
                <div class="flex items-center space-x-3 sm:space-x-6 w-full sm:w-auto">
                    <div class="w-16 h-16 sm:w-20 sm:h-20 bg-gradient-to-br from-purple-400 to-purple-500 rounded-xl sm:rounded-2xl flex items-center justify-center shadow-xl flex-shrink-0">
                        <svg xmlns="http://www.w3.org/2000/svg" class="w-8 h-8 sm:w-10 sm:h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                          </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-1 sm:mb-2 leading-tight">
                            <span class="text-white">User <span class="text-yellow-400">Management</span>
                        </h1>
                        <p class="text-blue-200 text-base sm:text-lg">Manage system users and permissions</p>
                    </div>
                </div>
                <div class="text-left sm:text-right w-full sm:w-auto">
                    <div class="text-2xl sm:text-3xl font-bold text-yellow-400" x-text="currentTime"></div>
                    <div class="text-blue-200 text-sm sm:text-base" x-text="currentDate"></div>
                </div>
            </div>
        </div>
    </div>

    <div class="max-w-7xl mx-auto mb-6">
        <div class="flex flex-col sm:flex-row gap-4"></div>
    <a href="{{ route('admin.dashboard') }}" 
        class="glass-card hover-lift rounded-xl p-4 py-5 transition-all duration-300 group inline-flex items-center space-x-3">
         <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center group-hover:scale-110 transition-transform duration-200 flex-shrink-0">
             <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                 <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
             </svg>
         </div>
         <span class="text-white font-semibold text-lg">Back to Dashboard</span>
     </a>
     </div>

    <!-- Filter and Search Section -->
    <div class="max-w-7xl mx-auto mb-6">
        <div class="glass-card rounded-2xl p-4 sm:p-6 hover-lift">
            <h3 class="text-lg font-bold text-white mb-4 flex items-center">
                <div class="w-8 h-8 bg-gradient-to-br from-orange-500 to-orange-600 rounded-lg flex items-center justify-center mr-3">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.207A1 1 0 013 6.5V4z"></path>
                    </svg>
                </div>
                Filter & Search Users
            </h3>
            
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <!-- Search Input -->
                <div class="md:col-span-2">
                    <label for="search" class="block text-sm font-medium text-blue-200 mb-2">Search</label>
                    <div class="relative">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <svg class="h-5 w-5 text-blue-300" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M8 4a4 4 0 100 8 4 4 0 000-8zM2 8a6 6 0 1110.89 3.476l4.817 4.817a1 1 0 01-1.414 1.414l-4.816-4.816A6 6 0 012 8z" clip-rule="evenodd" />
                            </svg>
                        </div>
                        <input type="text" wire:model.live.debounce.300ms="search" id="search"
                               class="glass-input rounded-xl pl-10 pr-3 py-2 w-full text-white placeholder-blue-300 focus:outline-none"
                               placeholder="Name or email...">
                    </div>
                </div>

                <!-- User Type Filter -->
                <div>
                    <label for="filterUserType" class="block text-sm font-medium text-blue-200 mb-2">User Type</label>
                    <select wire:model.live="filterUserType" id="filterUserType"
                            class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                        <option value="" class="text-gray-800">All User Types</option>
                        <option value="admin" class="text-gray-800">Admin</option>
                        <option value="faculty" class="text-gray-800">Faculty</option>
                        <option value="frontdesk" class="text-gray-800">Frontdesk</option>
                        <option value="business_office" class="text-gray-800">Business Office</option>
                    </select>
                </div>

                <!-- Department Filter -->
                <div>
                    <label for="filterDepartment" class="block text-sm font-medium text-blue-200 mb-2">Department</label>
                    <select wire:model.live="filterDepartment" id="filterDepartment"
                            class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                        <option value="" class="text-gray-800">All Departments</option>
                        @foreach($departments as $department)
                            <option value="{{ $department->id }}" class="text-gray-800">{{ $department->name }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Results per Page -->
                {{-- <div>
                    <label for="perPage" class="block text-sm font-medium text-blue-200 mb-2">Results</label>
                    <select wire:model.live="perPage" id="perPage"
                            class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                        <option value="10" class="text-gray-800">10 per page</option>
                        <option value="25" class="text-gray-800">25 per page</option>
                        <option value="50" class="text-gray-800">50 per page</option>
                        <option value="100" class="text-gray-800">100 per page</option>
                    </select>
                </div> --}}
            </div>

            <!-- Active Filters Indicator -->
            <div x-show="hasActiveFilters()" x-transition class="mt-4 flex flex-wrap gap-2">
                <template x-for="filter in activeFilters()">
                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-white/20 text-blue-200">
                        <span x-text="filter"></span>
                        <button @click="removeFilter(filter)" class="ml-2 text-blue-300 hover:text-white">
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </span>
                </template>
                
                @if($filterUserType || $filterDepartment || $search)
                    <button wire:click="resetFilters"
                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-500/20 text-red-300 hover:bg-red-500/30 transition-colors">
                        Clear All Filters
                    </button>
                @endif
            </div>
        </div>
    </div>

    <!-- Users Table -->
    <div class="max-w-7xl mx-auto">
        <div class="glass-card rounded-2xl overflow-hidden hover-lift">
            <div class="p-4 sm:p-6 border-b border-white/20">
                <div class="flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
                    <h2 class="text-xl sm:text-2xl font-bold text-white flex items-center">
                        <div class="w-10 h-10 bg-gradient-to-br from-green-500 to-green-600 rounded-lg flex items-center justify-center mr-4">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19.128a9.38 9.38 0 0 0 2.625.372 9.337 9.337 0 0 0 4.121-.952 4.125 4.125 0 0 0-7.533-2.493M15 19.128v-.003c0-1.113-.285-2.16-.786-3.07M15 19.128v.106A12.318 12.318 0 0 1 8.624 21c-2.331 0-4.512-.645-6.374-1.766l-.001-.109a6.375 6.375 0 0 1 11.964-3.07M12 6.375a3.375 3.375 0 1 1-6.75 0 3.375 3.375 0 0 1 6.75 0Zm8.25 2.25a2.625 2.625 0 1 1-5.25 0 2.625 2.625 0 0 1 5.25 0Z" />
                              </svg>
                        </div>
                        System Users
                    </h2>
                    <div class="text-blue-200 text-sm">
                        {{ $users->total() }} users found
                    </div>
                </div>
            </div>

            @if ($users->isEmpty())
                <div class="p-8 text-center text-blue-200">
                    <svg class="w-16 h-16 text-blue-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z"></path>
                    </svg>
                    @if ($search || $filterUserType || $filterDepartment)
                        <p class="text-lg mb-2">No users found for the current filter criteria</p>
                        <p class="text-sm">Try adjusting your search or filter parameters</p>
                    @else
                        <p class="text-lg mb-2">No users found in the system</p>
                        <p class="text-sm">Users will appear here once they are registered</p>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-white/10">
                            <tr>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-200 uppercase tracking-wider">User</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-200 uppercase tracking-wider">Department</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-200 uppercase tracking-wider">User Type</th>
                                <th class="px-4 py-3 text-left text-xs font-medium text-blue-200 uppercase tracking-wider">Business Role</th>
                                <th class="px-4 py-3 text-right text-xs font-medium text-blue-200 uppercase tracking-wider">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-white/10">
                            @foreach ($users as $user)
                                <tr class="hover:bg-white/5 transition-colors">
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-white">{{ $user->name }}</div>
                                                <div class="text-sm text-blue-200">{{ $user->email }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-sm text-white">
                                        {{ $user->department->name ?? ' ' }}
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full 
                                            {{ ($user->usertype === 'admin' ?  'bg-red-400/20 text-red-400 border border-red-400/30' : 
                                               ($user->usertype === 'faculty' ? 'bg-blue-400/20 text-blue-400 border border-blue-400/30' : 
                                               ($user->usertype === 'frontdesk' ? 'bg-yellow-400/20 text-yellow-400 border border-yellow-400/30' :
                                               ($user->usertype === 'business_office' ? 'bg-purple-400/20 text-purple-400 border border-purple-400/30' :
                                               'bg-gray-400/20 text-gray-400 border border-gray-400/30')))) }}">
                                            {{ ucfirst($user->usertype) }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap">
                                        @if($user->business_role)
                                            <span class="inline-flex px-2 py-1 text-xs font-semibold rounded-full
                                            {{   ($user->business_role === 'limits' ? 'bg-green-400/20 text-green-400 border border-green-400/30' :
                                                ($user->business_role === 'reports' ? 'bg-cyan-400/20 text-cyan-400 border border-cyan-400/30' :
                                                'bg-gray-400/20 text-gray-400 border border-gray-400/30')) }}">
                                                {{ ucfirst($user->business_role) }}
                                            </span>
                                        @else
                                            <span class="text-sm text-blue-200"> </span>
                                        @endif
                                    </td>
                                    <td class="px-4 py-3 whitespace-nowrap text-right text-sm font-medium">
                                        <div class="flex justify-end space-x-2">
                                            <!-- Edit Button -->
                                            <button wire:click="editUser({{ $user->id }})"
                                                    class="px-4 py-2 bg-indigo-800/40 text-indigo-400 rounded-lg hover:bg-indigo-600 transition font-medium cursor-pointer">
                                                Edit
                                            </button>
                                    
                                            <!-- Delete Button -->
                                            @if($user->id !== auth()->id())
                                                <button wire:click="deleteUser({{ $user->id }})"
                                                        wire:confirm="Are you sure you want to delete {{ $user->name }}?"
                                                        class="px-4 py-2 bg-red-600/20 text-red-400 rounded-lg hover:bg-red-600/30 transition font-medium cursor-pointer">
                                                    Delete
                                                </button>
                                            @else
                                                <span class="px-4 py-2 bg-gray-600/20 text-gray-400 rounded-lg font-medium opacity-50">
                                                    Current User
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="p-6 border-t border-white/20 bg-white/5">{{ $users->links() }}</div>
            @endif
        </div>
    </div>

    <!-- Edit User Modal -->
    @if($showEditModal)
        <div class="fixed inset-0 flex items-center justify-center bg-black/50 z-50 p-4" x-data="{ show: true }" x-show="show" x-transition>
            <div class="glass-card rounded-2xl w-full max-w-md p-6 border border-white/20">
                <h2 class="text-2xl font-bold text-white mb-6 flex items-center">
                    <div class="w-8 h-8 bg-gradient-to-br from-blue-500 to-blue-600 rounded-lg flex items-center justify-center mr-3">
                        <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                        </svg>
                    </div>
                    Edit User
                </h2>

                <div class="space-y-4">
                    <!-- Name -->
                    <div>
                        <label for="state.name" class="block text-sm font-medium text-blue-200 mb-2">Name</label>
                        <input type="text" id="state.name" wire:model="state.name"
                               class="glass-input rounded-xl px-3 py-2 w-full text-white placeholder-blue-300 focus:outline-none">
                        @error('state.name') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    <!-- Email -->
                    <div>
                        <label for="state.email" class="block text-sm font-medium text-blue-200 mb-2">Email</label>
                        <input type="email" id="state.email" wire:model="state.email"
                               class="glass-input rounded-xl px-3 py-2 w-full text-white placeholder-blue-300 focus:outline-none">
                        @error('state.email') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div>

                    {{-- <!-- User Type -->
                    <div>
                        <label for="state.usertype" class="block text-sm font-medium text-blue-200 mb-2">User Type</label>
                        <select id="state.usertype" wire:model="state.usertype" wire:change="updatedStateUsertype"
                                class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                            <option value="" class="text-gray-800">Select User Type</option>
                            <option value="admin" class="text-gray-800">Admin</option>
                            <option value="faculty" class="text-gray-800">Faculty</option>
                            <option value="frontdesk" class="text-gray-800">Frontdesk</option>
                            <option value="business_office" class="text-gray-800">Business Office</option>
                        </select>
                        @error('state.usertype') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                    </div> --}}

                    <!-- Department - Only for frontdesk -->
                    @if($state['usertype'] === 'frontdesk')
                        <div>
                            <label for="state.department_id" class="block text-sm font-medium text-blue-200 mb-2">Department</label>
                            <select id="state.department_id" wire:model="state.department_id"
                                    class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                                <option value="" class="text-gray-800">Select Department</option>
                                @foreach($departments as $department)
                                    <option value="{{ $department->id }}" class="text-gray-800">{{ $department->name }}</option>
                                @endforeach
                            </select>
                            @error('state.department_id') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <!-- Business Role - Only for business_office -->
                    @if($state['usertype'] === 'business_office')
                        <div>
                            <label for="state.business_role" class="block text-sm font-medium text-blue-200 mb-2">Business Role</label>
                            <select id="state.business_role" wire:model="state.business_role"
                                    class="glass-input rounded-xl py-2 px-3 w-full text-white focus:outline-none">
                                <option value="" class="text-gray-800">Select Business Role</option>
                                <option value="limits" class="text-gray-800">Limits</option>
                                <option value="reports" class="text-gray-800">Reports</option>
                            </select>
                            @error('state.business_role') <span class="text-red-400 text-sm mt-1">{{ $message }}</span> @enderror
                        </div>
                    @endif

                    <!-- Info message for faculty -->
                    @if($state['usertype'] === 'faculty')
                        <div class="bg-blue-500/20 border border-blue-400/30 rounded-xl p-3">
                            <p class="text-sm text-blue-300">
                                For faculty users, only name and email can be modified. Other fields are managed through family members.
                            </p>
                        </div>
                    @endif
                </div>

                <div class="flex justify-end space-x-3 mt-6">
                    <button wire:click="closeEditModal"
                            class="px-5 py-2 bg-white/20 text-white rounded-xl hover:bg-white/30 transition-colors">
                        Cancel
                    </button>
                    <button wire:click="updateUser"
                            class="px-5 py-2 bg-gradient-to-r from-blue-600 to-blue-700 text-white rounded-xl hover:from-blue-700 hover:to-blue-800 transition-colors">
                        Update User
                    </button>
                </div>
            </div>
        </div>
    @endif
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
            height: 100%; /* Change from 144% to 100% */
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
            border-color: rgba(251, 146, 60, 0.8);
            box-shadow: 0 0 0 3px rgba(251, 146, 60, 0.2);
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

            .glass-card {
                border-width: 1px;
                background: rgba(255, 255, 255, 0.12);
            }

            table {
                font-size: 0.875rem;
            }
            
            th, td {
                padding: 0.5rem 0.75rem;
            }
        }

        [x-cloak] { 
            display: none !important; 
        }
    </style>

    <script>
        function userManagementManager() {
            return {
                // Time and date
                currentTime: '',
                currentDate: '',

                init() {
                    this.updateTime();
                    setInterval(() => {
                        this.updateTime();
                    }, 1000);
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

                hasActiveFilters() {
                    return this.activeFilters().length > 0;
                },

                activeFilters() {
                    const filters = [];
                    
                    // Search filter
                    if (this.$wire.search) {
                        filters.push(`Search: "${this.$wire.search}"`);
                    }
                    
                    // User Type filter
                    if (this.$wire.filterUserType) {
                        filters.push(`User Type: ${this.$wire.filterUserType}`);
                    }
                    
                    // Department filter
                    if (this.$wire.filterDepartment) {
                        const deptName = this.getDepartmentName(this.$wire.filterDepartment);
                        filters.push(`Department: ${deptName}`);
                    }
                    
                    return filters;
                },

                getDepartmentName(departmentId) {
                    const departments = @json($departments);
                    const department = departments.find(dept => dept.id == departmentId);
                    return department ? department.name : 'Unknown';
                },

                removeFilter(filterText) {
                    const filterType = filterText.split(':')[0].trim();
                    
                    switch(filterType) {
                        case 'Search':
                            this.$wire.set('search', '');
                            break;
                        case 'User Type':
                            this.$wire.set('filterUserType', '');
                            break;
                        case 'Department':
                            this.$wire.set('filterDepartment', '');
                            break;
                    }
                }
            }
        }
    </script>
    <div class="image-overlay"></div>
</div>

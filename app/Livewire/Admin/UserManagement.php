<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\User;
use App\Models\Department;
use App\Traits\Auditable;
use Livewire\WithPagination;

class UserManagement extends Component
{
    use WithPagination, Auditable;

    public $search = '';
    public $perPage = 10;
    
    // Filter properties
    public $filterUserType = '';
    public $filterDepartment = '';
    
    public $showEditModal = false;
    public $editingUser = null;
    
    public $state = [
        'name' => '',
        'email' => '',
        'department_id' => '',
        'usertype' => '',
        'business_role' => '',
    ];

    public function mount()
    {
        if (auth()->user()->usertype !== 'admin') {
            abort(403, 'Unauthorized access.');
        }
    }

    // Use computed property like in ChargeManagement
    public function getUsersProperty()
    {
        $query = User::with('department')
            ->when($this->search, function ($query) {
                $query->where(function ($q) {
                    $q->where('name', 'like', '%' . $this->search . '%')
                      ->orWhere('email', 'like', '%' . $this->search . '%');
                });
            })
            ->when($this->filterUserType, function ($query) {
                $query->where('usertype', $this->filterUserType);
            })
            ->when($this->filterDepartment, function ($query) {
                $query->where('department_id', $this->filterDepartment);
            })
            ->orderBy('name');

        return $query->paginate($this->perPage);
    }

    public function editUser($userId)
    {
        $this->editingUser = User::findOrFail($userId);
        
        $this->state = [
            'name' => $this->editingUser->name,
            'email' => $this->editingUser->email,
            'department_id' => $this->editingUser->department_id,
            'usertype' => $this->editingUser->usertype,
            'business_role' => $this->editingUser->business_role,
        ];
        
        $this->showEditModal = true;
    }

    public function updatedStateUsertype()
    {
        if ($this->state['usertype'] !== 'business_office') {
            $this->state['business_role'] = '';
        }
        
        if ($this->state['usertype'] !== 'frontdesk') {
            $this->state['department_id'] = '';
        }
    }

    public function updateUser()
    {
        $validationRules = [
            'state.name' => 'required|string|max:255',
            'state.email' => 'required|email|unique:users,email,' . $this->editingUser->id,
            'state.usertype' => 'required|in:admin,faculty,frontdesk,business_office',
        ];

        if ($this->state['usertype'] === 'frontdesk') {
            $validationRules['state.department_id'] = 'required|exists:departments,id';
        }

        if ($this->state['usertype'] === 'business_office') {
            $validationRules['state.business_role'] = 'required|in:limits,reports';
        }

        $this->validate($validationRules);

        $updateData = [
            'name' => $this->state['name'],
            'email' => $this->state['email'],
            'usertype' => $this->state['usertype'],
        ];

        if ($this->state['usertype'] === 'frontdesk') {
            $updateData['department_id'] = $this->state['department_id'];
        } else {
            $updateData['department_id'] = null;
        }

        if ($this->state['usertype'] === 'business_office') {
            $updateData['business_role'] = $this->state['business_role'];
        } else {
            $updateData['business_role'] = null;
        }

        $oldValues = $this->editingUser->getOriginal();
        $this->editingUser->update($updateData);
        $this->logUpdate($this->editingUser, $oldValues);

        $this->showEditModal = false;
        $this->dispatch('notify', type: 'success', message: 'User updated successfully!');
    }

    public function closeEditModal()
    {
        $this->showEditModal = false;
        $this->editingUser = null;
        $this->reset('state');
    }

    public function deleteUser($userId)
    {
        $user = User::findOrFail($userId);
        
        if ($user->id === auth()->id()) {
            $this->dispatch('notify', type: 'error', message: 'You cannot delete your own account!');
            return;
        }
        
        $this->logDeletion($user);
        $user->delete();
        
        $this->dispatch('notify', type: 'success', message: 'User deleted successfully!');
    }

    // Reset filters
    public function resetFilters()
    {
        $this->reset(['filterUserType', 'filterDepartment', 'search']);
        $this->resetPage();
    }

    // Reset pagination when filters change
    public function updatedFilterUserType()
    {
        $this->resetPage();
    }

    public function updatedFilterDepartment()
    {
        $this->resetPage();
    }

    public function updatedSearch()
    {
        $this->resetPage();
    }

    public function updatedPerPage()
    {
        $this->resetPage();
    }

    public function render()
    {
        $departments = Department::orderBy('name')->get();

        return view('livewire.admin.user-management', [
            'users' => $this->users, // Use the computed property here
            'departments' => $departments,
            ])->layout('layouts.app');
    }
}
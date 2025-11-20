<?php

namespace App\Livewire\Family;

use Livewire\Component;
use App\Models\Family;
use App\Models\FamilyMember;
use App\Traits\Auditable;
use Illuminate\Support\Facades\Auth;

class ManageFamilyMember extends Component
{
    use Auditable;

    public $currentFamilyId;
    public $currentFamilyName;
    
    // Modal states
    public $editModal = false;
    public $editMemberModal = false;
    
    // Member management properties
    public $familyMembers = [];
    public $editingMember = [];
    
    // Delete confirmation properties
    public $memberDeleteIndex = null;
    public $memberToDelete = null;
    public $memberToDeleteId = null;
    public $memberToDeleteName = '';
    
    // Error handling
    public $headValidationError = null;
    public $deleteError = null;
    public $showDeleteMemberModal = false;

    public function mount()
    {
        $userId = Auth::id();

        $familyMember = FamilyMember::where('user_id', $userId)->first();

        if ($familyMember && $familyMember->family_id) {
            $this->currentFamilyId = $familyMember->family_id;
            $family = Family::find($this->currentFamilyId);
            $this->currentFamilyName = $family->family_name ?? 'Your Family';
        } else {
            abort(403, 'Access Denied: Your account is not configured as a Family Head or linked to a Family Account.');
        }
    }

    public function openEditModal()
    {
        $family = Family::with('members')->findOrFail($this->currentFamilyId);
        $headMember = $family->members->where('role', 'head')->first();

        $this->familyMembers = [[
            'id' => null,
            'name' => '',
            'email' => '',
            'rfid' => '',
            'role' => 'member',
            'is_head' => false
        ]];

        $this->editModal = true;
        $this->headValidationError = null;
        $this->deleteError = null;
    }
    // Add duplicate checking methods
public function hasDuplicateName($index)
{
    $name = trim($this->familyMembers[$index]['name'] ?? '');
    if (empty($name)) return false;

    // Check against existing family members in database
    return FamilyMember::where('family_id', $this->currentFamilyId)
        ->where('name', $name)
        ->exists();
}

// Fix the hasDuplicateEmail method
public function hasDuplicateEmail($index)
{
    $email = trim($this->familyMembers[$index]['email'] ?? '');
    if (empty($email)) return false;

    // Check against existing family members in database
    return FamilyMember::where('family_id', $this->currentFamilyId)
        ->where('email', $email)
        ->whereNotNull('email') // Make sure we only check non-null emails
        ->exists();
}

public function hasDuplicateRfid($index)
{
    $rfid = trim($this->familyMembers[$index]['rfid'] ?? '');
    if (empty($rfid)) return false;

    // Check against existing family members in database
    return FamilyMember::where('family_id', $this->currentFamilyId)
        ->where('rfid_code', $rfid)
        ->exists();
}

// New method to save only new members (not existing ones)
public function saveNewMembers()
{
    // Filter out empty entries and validate
    $newMembers = collect($this->familyMembers)->filter(function ($member) {
        return !empty(trim($member['name'] ?? ''));
    });

    if ($newMembers->isEmpty()) {
        $this->addError('familyMembers', 'Please add at least one member with a name.');
        return;
    }

    // Validate each new member
    $validationRules = [];
    foreach ($newMembers as $index => $member) {
        $validationRules["familyMembers.$index.name"] = 'required|string';
        $validationRules["familyMembers.$index.email"] = 'nullable|email';
        $validationRules["familyMembers.$index.rfid"] = [
            'nullable',
            'string',
            function ($attribute, $value, $fail) {
                if (!empty($value)) {
                    $exists = FamilyMember::where('rfid_code', $value)->exists();
                    if ($exists) {
                        $fail('This RFID is already assigned to another member.');
                    }
                }
            }
        ];
    }

    $this->validate($validationRules);

    // Check for duplicates in the family
    foreach ($newMembers as $index => $member) {
        $name = trim($member['name']);
        $email = trim($member['email'] ?? '');
        $rfid = trim($member['rfid'] ?? '');

        // Check name duplicate
        if (FamilyMember::where('family_id', $this->currentFamilyId)->where('name', $name)->exists()) {
            $this->addError("familyMembers.$index.name", "The name '$name' already exists in your family.");
            return;
        }

        // Check email duplicate (only if email is provided)
        if (!empty($email)) {
            $emailExists = FamilyMember::where('family_id', $this->currentFamilyId)
                ->where('email', $email)
                ->whereNotNull('email') // Important: only check non-null emails
                ->exists();
                
            if ($emailExists) {
                $this->addError("familyMembers.$index.email", "The email '$email' already exists in your family.");
                return;
            }
        }

        // Check RFID duplicate (only if RFID is provided)
        if (!empty($rfid)) {
            $rfidExists = FamilyMember::where('family_id', $this->currentFamilyId)
                ->where('rfid_code', $rfid)
                ->whereNotNull('rfid_code') // Important: only check non-null RFID codes
                ->exists();
                
            if ($rfidExists) {
                $this->addError("familyMembers.$index.rfid", "The RFID code '$rfid' already exists in your family.");
                return;
            }
        }
    }

    // Create new members
    $family = Family::findOrFail($this->currentFamilyId);
    $createdCount = 0;

    foreach ($newMembers as $memberData) {
        $family->members()->create([
            'name' => trim($memberData['name']),
            'email' => !empty(trim($memberData['email'])) ? trim($memberData['email']) : null,
            'rfid_code' => !empty(trim($memberData['rfid'])) ? trim($memberData['rfid']) : null,
            'role' => 'member',
        ]);
        $createdCount++;
    }

    $this->editModal = false;
    $this->familyMembers = [];
    
    $message = $createdCount === 1 ? 'Member added successfully!' : "$createdCount members added successfully!";
    $this->dispatch('show-toast', message: $message, type: 'success');
}

    public function openEditMemberModal($memberId)
    {
        $member = FamilyMember::find($memberId);
        if ($member && $member->family_id === $this->currentFamilyId) {
            $this->editingMember = [
                'id' => $member->id,
                'name' => $member->name,
                'email' => $member->email,
                'rfid' => $member->rfid_code,
                'is_head' => $member->role === 'head',
            ];
            $this->editMemberModal = true;
        }
    }

    public function updateMember()
    {
        $this->validate([
            'editingMember.name' => 'required|string',
            'editingMember.email' => 'nullable|email',
            'editingMember.rfid' => [
                'nullable',
                'string',
                function ($attribute, $value, $fail) {
                    if (!empty($value)) {
                        $exists = FamilyMember::where('rfid_code', $value)
                            ->where('id', '!=', $this->editingMember['id'])
                            ->exists();
                        if ($exists) {
                            $fail('This RFID is already assigned to another member.');
                        }
                    }
                }
            ],
        ]);

        $member = FamilyMember::find($this->editingMember['id']);
        if ($member && $member->family_id === $this->currentFamilyId) {
            $oldMemberValues = $member->getOriginal();
            
            $member->update([
                'name' => $this->editingMember['name'],
                'email' => !empty(trim($this->editingMember['email'])) ? trim($this->editingMember['email']) : null,
                'rfid_code' => !empty(trim($this->editingMember['rfid'])) ? trim($this->editingMember['rfid']) : null,
            ]);

            $this->logUpdate($member, $oldMemberValues);
            $this->editMemberModal = false;
            $this->editingMember = [];
            $this->dispatch('show-toast', message: 'Member updated successfully.', type: 'success');
        }
    }

    public function confirmDeleteMember($memberId)
    {
        $member = FamilyMember::find($memberId);
        if ($member && $member->family_id === $this->currentFamilyId) {
            if ($member->role === 'head') {
                $this->deleteError = "You cannot delete the Head of Family.";
                return;
            }
            
            $this->memberToDeleteId = $memberId;
            $this->memberToDeleteName = $member->name;
            $this->showDeleteMemberModal = true; // Add this line
        }
    }

    public function deleteMember()
    {
        if ($this->memberToDeleteId) {
            $member = FamilyMember::find($this->memberToDeleteId);
            if ($member && $member->family_id === $this->currentFamilyId && $member->role !== 'head') {
                $this->logDeletion($member);
                $member->delete();
                
                $this->memberToDeleteId = null;
                $this->memberToDeleteName = '';
                $this->deleteError = null;
                $this->showDeleteMemberModal = false; // Add this line
                
                $this->dispatch('show-toast', message: 'Member deleted successfully.', type: 'success');
            }
        }
    }

    public function addMemberField()
    {
        $this->familyMembers[] = [
            'id' => null,
            'name' => '',
            'email' => '',
            'rfid' => '',
            'role' => 'member',
            'is_head' => false
        ];
    }

    public function confirmRemoveMember($index)
    {
        if (!isset($this->familyMembers[$index])) {
            return;
        }

        $member = $this->familyMembers[$index];
        
        if ($member['is_head']) {
            $this->deleteError = "You cannot delete the Head of Family.";
            return;
        }

        $this->memberToDelete = $member['name'];
        $this->memberDeleteIndex = $index;
    }

    public function removeMemberConfirmed($index)
    {
        if (isset($this->familyMembers[$index])) {
            if ($this->familyMembers[$index]['is_head']) {
                $this->deleteError = "You cannot delete the Head of Family.";
                $this->resetDeleteState();
                return;
            }

            unset($this->familyMembers[$index]);
            $this->familyMembers = array_values($this->familyMembers);
        }

        $this->resetDeleteState();
    }

    public function saveFamilyChanges()
    {
        if (!empty($this->familyMembers)) {
            // Duplicate RFID check
            $rfids = collect($this->familyMembers)->pluck('rfid')->filter();
            if ($rfids->count() !== $rfids->unique()->count()) {
                $this->addError('familyMembers', 'Oops! There are duplicate RFID codes in your current input.');
                return;
            }

            $currentMemberIds = collect($this->familyMembers)
                ->pluck('id')
                ->filter()
                ->toArray();

            $validationRules = [
                'familyMembers.*.name' => 'required|string',
                'familyMembers.*.email' => 'nullable|email',
                'familyMembers.*.rfid' => [
                    'nullable',
                    'string',
                    function ($attribute, $value, $fail) use ($currentMemberIds) {
                        if (!empty($value)) {
                            $exists = FamilyMember::where('rfid_code', $value)
                                ->when(!empty($currentMemberIds), function ($query) use ($currentMemberIds) {
                                    return $query->whereNotIn('id', $currentMemberIds);
                                })
                                ->exists();

                            if ($exists) {
                                $fail('This RFID is already assigned to another member.');
                            }
                        }
                    }
                ],
            ];

            // Head validation
            $headCount = collect($this->familyMembers)->where('is_head', true)->count();
            if ($headCount === 0) {
                $this->addError('familyMembers', 'There must be one head of the family.');
                return;
            }

            if ($headCount > 1) {
                $this->addError('familyMembers', 'There can only be one head of the family.');
                return;
            }

            $this->validate($validationRules);
        }

        $family = Family::findOrFail($this->currentFamilyId);
        $existingIds = [];

        foreach ($this->familyMembers as $memberData) {
            if (isset($memberData['id'])) {
                // Update existing member
                $member = FamilyMember::find($memberData['id']);
                if ($member && $member->family_id === $this->currentFamilyId) {
                    $oldMemberValues = $member->getOriginal();
                    $role = $memberData['is_head'] ? 'head' : 'member';

                    $member->update([
                        'name' => $memberData['name'],
                        'email' => !empty(trim($memberData['email'])) ? trim($memberData['email']) : null,
                        'rfid_code' => !empty(trim($memberData['rfid'])) ? trim($memberData['rfid']) : null,
                        'role' => $role,
                    ]);

                    $existingIds[] = $member->id;
                    $this->logUpdate($member, $oldMemberValues);
                }
            } else {
                // Create new member
                $new = $family->members()->create([
                    'name' => $memberData['name'],
                    'email' => !empty(trim($memberData['email'])) ? trim($memberData['email']) : null,
                    'rfid_code' => !empty(trim($memberData['rfid'])) ? trim($memberData['rfid']) : null,
                    'role' => 'member',
                ]);
                $existingIds[] = $new->id;
                $this->logCreation($new);
            }
        }

        // Handle deletions
        $toDelete = $family->members()->whereNotIn('id', $existingIds)->get();
        foreach ($toDelete as $deletedMember) {
            if ($deletedMember->role !== 'head') {
                $this->logDeletion($deletedMember);
                $deletedMember->delete();
            }
        }

        $this->editModal = false;
        $this->familyMembers = [];
        $this->headValidationError = null;
        $this->dispatch('show-toast', message: 'Family members updated successfully.', type: 'success');
    }

    private function resetDeleteState()
    {
        $this->memberDeleteIndex = null;
        $this->memberToDelete = null;
        $this->memberToDeleteId = null;
        $this->memberToDeleteName = '';
        $this->deleteError = null;
    }

    public function render()
    {
        $family = Family::with('members')->find($this->currentFamilyId);
        
        return view('livewire.family.manage-family-member', [
            'family' => $family,
        ])->layout('layouts.app');
    }
}